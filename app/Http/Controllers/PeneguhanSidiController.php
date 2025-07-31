<?php

namespace App\Http\Controllers;

use App\Models\PeneguhanSidi;
use App\Models\SyaratAdministratif;
use App\Models\WebSetting;
use App\Models\User;
use App\Notifications\SidiNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class PeneguhanSidiController extends Controller
{
    public function publikIndex()
    {
        $data = PeneguhanSidi::where('status_approval', 'selesai')->latest()->get();
        $syaratPendaftaran = SyaratAdministratif::where('tipe', 'peneguhan_sidi')
                                                ->where('aktif', true)
                                                ->orderBy('urutan')
                                                ->get();
        $webSetting = WebSetting::where('is_active', true)->first();
        return view('publik.informasi.sidi', compact('data', 'syaratPendaftaran', 'webSetting'));
    }

    public function index(Request $request)
    {
        $query = PeneguhanSidi::with(['user', 'approvedBy']);

        // Filter berdasarkan status jika ada
        if ($request->status && $request->status !== 'all') {
            $query->where('status_approval', $request->status);
        }

        $data = $query->latest()->get();
        return view('dashboard.peneguhan_sidi.index', compact('data'));
    }

    public function publikPendaftaran()
    {
        $user = Auth::user();
        return view('publik.pendaftaran.sidi', compact('user'));
    }

    public function mySidi()
    {
        $user = Auth::user();
        $data = PeneguhanSidi::where('user_id', $user->id)
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('publik.my-sidi', compact('data'));
    }

    public function create()
    {
        // Untuk admin, sediakan list users
        $users = null;
        if (auth()->user()->hasRole('admin')) {
            $users = User::where('id', '!=', auth()->id())
                        ->orderBy('name')
                        ->get();
        }

        return view('dashboard.peneguhan_sidi.create', compact('users'));
    }

    public function store(Request $request)
    {
        // Validation rules berdasarkan role
        $rules = [
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'nama_ayah' => 'nullable|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'tempat_baptis' => 'required|string|max:255',
            'tanggal_baptis' => 'required|date',
            'no_hp' => 'nullable|string|max:20',
            'dokumen_pdf' => 'nullable|mimes:pdf|max:2048',
        ];

        // Admin bisa memilih user lain
        if (auth()->user()->hasRole('admin')) {
            $rules['user_id'] = 'required|exists:users,id';
        }

        $validated = $request->validate($rules);

        // Tentukan user_id yang akan digunakan
        $targetUserId = null;
        if (auth()->user()->hasRole('admin') && $request->user_id) {
            $targetUserId = $request->user_id;
        } else {
            $targetUserId = Auth::id();
        }

        // Cek apakah user sudah memiliki pendaftaran aktif
        $existingRegistration = PeneguhanSidi::where('user_id', $targetUserId)
                                           ->whereIn('status_approval', ['menunggu', 'disetujui'])
                                           ->first();

        if ($existingRegistration) {
            $user = User::find($targetUserId);
            $statusText = $existingRegistration->status_approval === 'menunggu' ? 'menunggu persetujuan' : 'disetujui';
            return redirect()->back()
                           ->with('error', 'User "' . $user->name . '" sudah memiliki pendaftaran peneguhan sidi yang sedang ' . $statusText . '. Silakan pilih user lain atau tunggu proses selesai.')
                           ->withInput();
        }

        // Tambahan: Cek juga apakah ada pendaftaran yang baru selesai dalam 30 hari terakhir
        $recentCompletedRegistration = PeneguhanSidi::where('user_id', $targetUserId)
                                                  ->where('status_approval', 'selesai')
                                                  ->where('updated_at', '>', now()->subDays(30))
                                                  ->first();

        if ($recentCompletedRegistration) {
            $user = User::find($targetUserId);
            return redirect()->back()
                           ->with('error', 'User "' . $user->name . '" baru saja menyelesaikan peneguhan sidi pada ' . $recentCompletedRegistration->updated_at->format('d F Y') . '. Silakan tunggu minimal 30 hari sebelum mendaftar kembali.')
                           ->withInput();
        }

        if ($request->hasFile('dokumen_pdf')) {
            $validated['dokumen_pdf_path'] = $request->file('dokumen_pdf')->store('dokumen_sidi', 'public');
        }

        // Set user_id berdasarkan role
        $validated['user_id'] = $targetUserId;

        $validated['status_approval'] = 'menunggu';
        $validated['nama'] = $validated['nama_lengkap'];

        $sidi = PeneguhanSidi::create($validated);

        // Kirim notifikasi
        $this->sendNotifications($sidi, 'pendaftaran');

        return redirect()->route('dashboard.peneguhan-sidi.index')->with('success', 'Pendaftaran berhasil disimpan.');
    }

    public function publikPendaftaranStore(Request $request)
    {
        $rules = [
            'jenis_pendaftaran' => 'required|in:diri_sendiri,orang_lain',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'nama_ayah' => 'nullable|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'tempat_baptis' => 'required|string|max:255',
            'tanggal_baptis' => 'required|date',
            'no_hp' => 'nullable|string|max:20',
            'dokumen_pdf' => 'nullable|mimes:pdf|max:2048',
        ];

        // Tambahkan validasi untuk pendaftaran orang lain
        if ($request->jenis_pendaftaran === 'orang_lain') {
            $rules['nama_pendaftar'] = 'required|string|max:255';
            $rules['hubungan_dengan_calon'] = 'required|string|max:100';
        }

        $validated = $request->validate($rules);

        // Cek duplikasi berdasarkan jenis pendaftaran
        if ($request->jenis_pendaftaran === 'diri_sendiri') {
            // Untuk diri sendiri: cek berdasarkan user_id, SEMUA status kecuali ditolak dan selesai
            $existingRegistration = PeneguhanSidi::where('user_id', Auth::id())
                                               ->whereIn('status_approval', ['menunggu', 'disetujui'])
                                               ->first();

            if ($existingRegistration) {
                $statusText = $existingRegistration->status_approval === 'menunggu' ? 'menunggu persetujuan' : 'disetujui';
                return redirect()->back()
                               ->with('error', 'Anda sudah memiliki pendaftaran peneguhan sidi yang sedang ' . $statusText . '. Silakan tunggu proses selesai sebelum mendaftar kembali.')
                               ->withInput();
            }

            // Tambahan: Cek juga apakah ada pendaftaran yang baru selesai dalam 30 hari terakhir
            $recentCompletedRegistration = PeneguhanSidi::where('user_id', Auth::id())
                                                      ->where('status_approval', 'selesai')
                                                      ->where('updated_at', '>', now()->subDays(30))
                                                      ->first();

            if ($recentCompletedRegistration) {
                return redirect()->back()
                               ->with('error', 'Anda baru saja menyelesaikan peneguhan sidi pada ' . $recentCompletedRegistration->updated_at->format('d F Y') . '. Silakan tunggu minimal 30 hari sebelum mendaftar kembali.')
                               ->withInput();
            }
        } else {
            // Untuk orang lain: cek berdasarkan nama lengkap dan tanggal lahir
            $duplicateQuery = PeneguhanSidi::where('nama_lengkap', $request->nama_lengkap)
                                         ->whereIn('status_approval', ['menunggu', 'disetujui']);

            if ($request->tanggal_lahir) {
                $duplicateQuery->where('tanggal_lahir', $request->tanggal_lahir);
            }

            $existingRegistration = $duplicateQuery->first();

            if ($existingRegistration) {
                $statusText = $existingRegistration->status_approval === 'menunggu' ? 'menunggu persetujuan' : 'disetujui';
                return redirect()->back()
                               ->with('error', 'Pendaftaran untuk "' . $request->nama_lengkap . '" sudah ada dan sedang ' . $statusText . '. Silakan tunggu proses selesai sebelum mendaftar kembali.')
                               ->withInput();
            }
        }

        if ($request->hasFile('dokumen_pdf')) {
            $validated['dokumen_pdf_path'] = $request->file('dokumen_pdf')->store('dokumen_sidi', 'public');
        }

        // Set default values untuk public registration
        $validated['user_id'] = Auth::id();
        $validated['status_approval'] = 'menunggu';
        $validated['nama'] = $validated['nama_lengkap'];

        PeneguhanSidi::create($validated);

        // Pesan sukses berdasarkan jenis pendaftaran
        $message = $request->jenis_pendaftaran === 'diri_sendiri'
                  ? 'Pendaftaran peneguhan sidi Anda berhasil disimpan.'
                  : 'Pendaftaran peneguhan sidi untuk ' . $request->nama_lengkap . ' berhasil disimpan.';

        return redirect()->route('publik.my-sidi')->with('success', $message);
    }

    public function show($id)
    {
        $item = PeneguhanSidi::with(['user', 'approvedBy'])->findOrFail($id);
        return view('dashboard.peneguhan_sidi.show', compact('item'));
    }

    public function edit($id)
    {
        $item = PeneguhanSidi::findOrFail($id);

        // Untuk admin, sediakan list users
        $users = null;
        if (auth()->user()->hasRole('admin')) {
            $users = User::where('id', '!=', auth()->id())
                        ->orderBy('name')
                        ->get();
        }

        return view('dashboard.peneguhan_sidi.edit', compact('item', 'users'));
    }

    public function update(Request $request, $id)
    {
        $item = PeneguhanSidi::findOrFail($id);

        // Validation rules berdasarkan role
        $rules = [
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'nama_ayah' => 'nullable|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'tempat_baptis' => 'required|string|max:255',
            'tanggal_baptis' => 'required|date',
            'no_hp' => 'nullable|string|max:20',
            'dokumen_pdf' => 'nullable|mimes:pdf|max:2048',
        ];

        // Admin bisa mengubah user
        if (auth()->user()->hasRole('admin')) {
            $rules['user_id'] = 'required|exists:users,id';
        }

        $validated = $request->validate($rules);

        // Cek duplikasi hanya jika user_id berubah
        if (auth()->user()->hasRole('admin') && $request->user_id && $request->user_id != $item->user_id) {
            $existingRegistration = PeneguhanSidi::where('user_id', $request->user_id)
                                               ->where('id', '!=', $id) // Exclude current record
                                               ->whereIn('status_approval', ['menunggu', 'disetujui'])
                                               ->first();

            if ($existingRegistration) {
                $user = User::find($request->user_id);
                $statusText = $existingRegistration->status_approval === 'menunggu' ? 'menunggu persetujuan' : 'disetujui';
                return redirect()->back()
                               ->with('error', 'User "' . $user->name . '" sudah memiliki pendaftaran peneguhan sidi yang sedang ' . $statusText . '. Silakan pilih user lain.')
                               ->withInput();
            }
        }

        if ($request->hasFile('dokumen_pdf')) {
            if ($item->dokumen_pdf_path && Storage::disk('public')->exists($item->dokumen_pdf_path)) {
                Storage::disk('public')->delete($item->dokumen_pdf_path);
            }

            $validated['dokumen_pdf_path'] = $request->file('dokumen_pdf')->store('dokumen_sidi', 'public');
        }

        // Update user_id jika admin yang mengubah
        if (auth()->user()->hasRole('admin') && $request->user_id) {
            $validated['user_id'] = $request->user_id;
        }

        // Update nama if nama_lengkap changed
        if (isset($validated['nama_lengkap'])) {
            $validated['nama'] = $validated['nama_lengkap'];
        }

        $item->update($validated);

        return redirect()->route('dashboard.peneguhan-sidi.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = PeneguhanSidi::findOrFail($id);

        if ($item->dokumen_pdf_path && Storage::disk('public')->exists($item->dokumen_pdf_path)) {
            Storage::disk('public')->delete($item->dokumen_pdf_path);
        }

        $item->delete();

        return redirect()->route('dashboard.peneguhan-sidi.index')->with('success', 'Data berhasil dihapus.');
    }

    /**
     * Update status peneguhan sidi
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,disetujui,ditolak,selesai',
            'tanggal_sidi' => 'nullable|date|after_or_equal:today',
            'catatan_admin' => 'nullable|string|max:1000'
        ], [
            'tanggal_sidi.after_or_equal' => 'Tanggal peneguhan sidi tidak boleh kurang dari hari ini.',
        ]);

        $sidi = PeneguhanSidi::findOrFail($id);

        // Cek jika status sudah selesai, tidak bisa diubah
        if ($sidi->status_approval === 'selesai') {
            return redirect()->back()->with('error', 'Status peneguhan sidi yang sudah selesai tidak dapat diubah.');
        }

        // Simpan status dan jadwal lama untuk perbandingan
        $oldStatus = $sidi->status_approval;
        $oldTanggalSidi = $sidi->tanggal_sidi;

        $sidi->update([
            'status_approval' => $request->status,
            'tanggal_sidi' => $request->tanggal_sidi,
            'catatan_admin' => $request->catatan_admin,
            'approved_by' => Auth::id(),
            'approved_at' => now()
        ]);

        // Tentukan jenis notifikasi berdasarkan flow yang diinginkan
        $notificationType = null;
        $statusChanged = $oldStatus !== $request->status;
        $scheduleChanged = $oldTanggalSidi != $request->tanggal_sidi;

        // Flow 1: Status menunggu -> disetujui (termasuk tanggal) = kirim notifikasi disetujui
        if ($oldStatus === 'menunggu' && $request->status === 'disetujui') {
            $notificationType = 'disetujui';
        }
        // Flow 2: Status disetujui -> selesai = kirim notifikasi selesai
        elseif ($oldStatus === 'disetujui' && $request->status === 'selesai') {
            $notificationType = 'selesai';
        }
        // Flow 3: Status disetujui tetap, hanya jadwal berubah = kirim jadwal_diubah
        elseif ($oldStatus === 'disetujui' && $request->status === 'disetujui' && $scheduleChanged) {
            $notificationType = 'jadwal_diubah';
        }
        // Flow 4: Perubahan status lainnya (ditolak, kembali ke menunggu, dll)
        elseif ($statusChanged) {
            $notificationType = $request->status;
        }

        // Kirim notifikasi hanya jika ada perubahan yang memerlukan notifikasi
        if ($notificationType) {
            $this->sendNotifications($sidi, $notificationType);
        }

        $statusText = [
            'menunggu' => 'menunggu persetujuan',
            'disetujui' => 'disetujui',
            'ditolak' => 'ditolak',
            'selesai' => 'selesai'
        ];

        // Pesan yang lebih spesifik
        $message = 'Data peneguhan sidi berhasil diperbarui';
        if ($oldStatus === 'menunggu' && $request->status === 'disetujui') {
            $message = 'Pendaftaran peneguhan sidi berhasil disetujui dan jadwal ditetapkan';
        } elseif ($oldStatus === 'disetujui' && $request->status === 'selesai') {
            $message = 'Peneguhan sidi berhasil ditandai sebagai selesai';
        } elseif ($oldStatus === 'disetujui' && $request->status === 'disetujui' && $scheduleChanged) {
            $message = 'Jadwal peneguhan sidi berhasil diperbarui';
        } elseif ($statusChanged) {
            $message = 'Status peneguhan sidi berhasil diubah menjadi ' . $statusText[$request->status];
        }

        if ($notificationType) {
            $message .= ' dan notifikasi email telah dikirim.';
        } else {
            $message .= '.';
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Send notifications based on status and user role
     */
    private function sendNotifications($sidi, $type)
    {
        try {
            // Get users to notify
            $user = $sidi->user;
            $admins = User::role('admin')->get();

            // Send notification to the registered user
            if ($user) {
                $user->notify(new SidiNotification($sidi, $type));
            }

            // Send notification to admins (different content)
            foreach ($admins as $admin) {
                $admin->notify(new SidiNotification($sidi, $type));
            }

        } catch (\Exception $e) {
            \Log::error('Failed to send sidi notification: ' . $e->getMessage());
        }
    }
}
