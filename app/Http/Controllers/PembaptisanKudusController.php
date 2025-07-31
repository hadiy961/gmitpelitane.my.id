<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PembaptisanKudus;
use App\Models\SyaratAdministratif;
use App\Models\WebSetting;
use App\Models\User;
use App\Notifications\BaptisanNotification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PembaptisanKudusController extends Controller
{
    public function index(Request $request)
    {
        $query = PembaptisanKudus::with(['user', 'approvedBy']);

        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $data = $query->latest()->get();

        // Keep filter parameter in pagination links
        if ($request->has('status')) {
            $data->appends(['status' => $request->status]);
        }

        return view('dashboard.pembaptisan_kudus.index', compact('data'));
    }

    public function publikIndex()
    {
        $data = PembaptisanKudus::where('status', 'selesai')->latest()->get();
        $syaratPendaftaran = SyaratAdministratif::where('tipe', 'pembaptisan_kudus')
                                                ->where('aktif', true)
                                                ->orderBy('urutan')
                                                ->get();
        $webSetting = WebSetting::where('is_active', true)->first();

        return view('publik.informasi.baptisan_kudus', compact('data', 'syaratPendaftaran', 'webSetting'));
    }

   public function edit($id)
    {
        $data = PembaptisanKudus::findOrFail($id);
        $users = User::select('id', 'name', 'email', 'phone', 'birth_date', 'birth_place', 'gender')
                     ->orderBy('name')
                     ->get();
        return view('dashboard.pembaptisan_kudus.edit', compact('data', 'users'));
    }

    public function create()
    {
        $users = User::select('id', 'name', 'email', 'phone', 'birth_date', 'birth_place', 'gender')
                     ->orderBy('name')
                     ->get();
        return view('dashboard.pembaptisan_kudus.create', compact('users'));
    }

    public function publikPendaftaran()
    {
        $user = Auth::user();
        $userData = null;

        if ($user) {
            $userData = [
                'nama_lengkap' => $user->name,
                'tempat_lahir' => $user->birth_place,
                'tanggal_lahir' => $user->birth_date ? $user->birth_date->format('Y-m-d') : '',
                'jenis_kelamin' => $user->gender,
                'no_hp' => $user->phone
            ];
        }

        return view('publik.pendaftaran.baptisan-kudus', compact('user', 'userData'));
    }

    public function myBaptisan()
    {
        $user = Auth::user();
        $data = PembaptisanKudus::where('user_id', $user->id)
                               ->orderBy('created_at', 'desc')
                               ->get();

        return view('publik.my-baptisan', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id'          => 'required|exists:users,id',
            'nama_lengkap'     => 'required|string|max:255',
            'tempat_lahir'     => 'required|string|max:100',
            'tanggal_lahir'    => 'required|date',
            'jenis_kelamin'    => 'required|in:L,P',
            'nama_orang_tua'   => 'required|string|max:255',
            'nama_saksi'       => 'required|string|max:255',
            'no_hp'            => 'nullable|string|max:20',
            'dokumen_pdf'      => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = PembaptisanKudus::findOrFail($id);

        // Cek duplikasi hanya jika user_id berubah
        if ($request->user_id != $data->user_id) {
            $existingRegistration = PembaptisanKudus::where('user_id', $request->user_id)
                                                  ->where('id', '!=', $id) // Exclude current record
                                                  ->whereIn('status', ['menunggu', 'disetujui'])
                                                  ->first();

            if ($existingRegistration) {
                $user = User::find($request->user_id);
                $statusText = $existingRegistration->status === 'menunggu' ? 'menunggu persetujuan' : 'disetujui';
                return redirect()->back()
                               ->with('error', 'User "' . $user->name . '" sudah memiliki pendaftaran baptisan yang sedang ' . $statusText . '. Silakan pilih user lain.')
                               ->withInput();
            }
        }

        $data->user_id = $request->user_id;
        $data->nama_lengkap = $request->nama_lengkap;
        $data->tempat_lahir = $request->tempat_lahir;
        $data->tanggal_lahir = $request->tanggal_lahir;
        $data->jenis_kelamin = $request->jenis_kelamin;
        $data->nama_orang_tua = $request->nama_orang_tua;
        $data->nama_saksi = $request->nama_saksi;
        $data->no_hp = $request->no_hp;

        if ($request->hasFile('dokumen_pdf')) {
            // Hapus file lama jika ada
            if ($data->dokumen_pdf_path && Storage::disk('public')->exists($data->dokumen_pdf_path)) {
                Storage::disk('public')->delete($data->dokumen_pdf_path);
            }

            $data->dokumen_pdf_path = $request->file('dokumen_pdf')->store('pembaptisan', 'public');
        }

        $data->save();

        return redirect()->route('dashboard.baptisan-kudus.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'          => 'required|exists:users,id',
            'nama_lengkap'     => 'required|string|max:255',
            'tempat_lahir'     => 'required|string|max:100',
            'tanggal_lahir'    => 'required|date',
            'jenis_kelamin'    => 'required|in:L,P',
            'nama_orang_tua'   => 'required|string|max:255',
            'nama_saksi'       => 'required|string|max:255',
            'no_hp'            => 'nullable|string|max:20',
            'dokumen_pdf'      => 'nullable|file|mimes:pdf|max:2048',
        ]);

        // Cek apakah user yang dipilih sudah memiliki pendaftaran aktif
        $existingRegistration = PembaptisanKudus::where('user_id', $request->user_id)
                                              ->whereIn('status', ['menunggu', 'disetujui'])
                                              ->first();

        if ($existingRegistration) {
            $user = User::find($request->user_id);
            $statusText = $existingRegistration->status === 'menunggu' ? 'menunggu persetujuan' : 'disetujui';
            return redirect()->route('dashboard.baptisan-kudus.index')
                           ->with('error', 'User "' . $user->name . '" sudah memiliki pendaftaran baptisan yang sedang ' . $statusText . '. Silakan pilih user lain atau tunggu proses selesai.')
                           ->withInput();
        }

        $data = $request->except('dokumen_pdf');

        if ($request->hasFile('dokumen_pdf')) {
            $data['dokumen_pdf_path'] = $request->file('dokumen_pdf')->store('dokumen/pembaptisan', 'public');
        }

        $baptisan = PembaptisanKudus::create($data);

        // Kirim notifikasi
        $this->sendNotifications($baptisan, 'pendaftaran');

        return redirect()->route('dashboard.baptisan-kudus.index')->with('success', 'Pendaftaran berhasil diajukan dan notifikasi telah dikirim ke user.');
    }

    public function publikPendaftaranStore(Request $request)
    {
        // Validation rules dengan jenis_pendaftaran
        $rules = [
            'jenis_pendaftaran' => 'required|in:diri_sendiri,orang_lain',
            'nama_lengkap'      => 'required|string|max:255',
            'tempat_lahir'      => 'required|string|max:100',
            'tanggal_lahir'     => 'required|date',
            'jenis_kelamin'     => 'required|in:L,P',
            'nama_orang_tua'    => 'required|string|max:255',
            'nama_saksi'        => 'required|string|max:255',
            'no_hp'             => 'nullable|string|max:20',
            'dokumen_pdf'       => 'nullable|file|mimes:pdf|max:2048',
        ];

        // Tambahkan validasi untuk pendaftar orang lain
        if ($request->jenis_pendaftaran === 'orang_lain') {
            $rules['nama_pendaftar'] = 'required|string|max:255';
            $rules['hubungan_dengan_calon'] = 'required|string|max:100';
        }

        $request->validate($rules);

        $userId = Auth::id();

        // Cek duplikasi berdasarkan jenis pendaftaran dan cooldown period
        if ($request->jenis_pendaftaran === 'diri_sendiri') {
            // Untuk diri sendiri: cek berdasarkan user_id
            $existingRegistration = PembaptisanKudus::where('user_id', $userId)
                                                  ->whereIn('status', ['menunggu', 'disetujui'])
                                                  ->first();

            if ($existingRegistration) {
                $statusText = $existingRegistration->status === 'menunggu' ? 'menunggu persetujuan' : 'disetujui';
                return redirect()->back()
                               ->with('error', 'Anda sudah memiliki pendaftaran baptisan yang sedang ' . $statusText . '. Silakan tunggu proses selesai sebelum mendaftar kembali.')
                               ->withInput();
            }

            // Cek cooldown period untuk registrasi ulang (30 hari)
            $recentRegistration = PembaptisanKudus::where('user_id', $userId)
                                                ->where('created_at', '>=', Carbon::now()->subDays(30))
                                                ->whereIn('status', ['ditolak', 'selesai'])
                                                ->first();

            if ($recentRegistration) {
                $daysSince = Carbon::now()->diffInDays($recentRegistration->created_at);
                $remainingDays = 30 - $daysSince;
                return redirect()->back()
                               ->with('error', "Anda baru saja melakukan pendaftaran {$daysSince} hari yang lalu. Silakan tunggu {$remainingDays} hari lagi sebelum mendaftar kembali.")
                               ->withInput();
            }
        } else {
            // Untuk orang lain: cek berdasarkan kombinasi nama + tanggal lahir
            $existingRegistration = PembaptisanKudus::where('nama_lengkap', $request->nama_lengkap)
                                                  ->where('tanggal_lahir', $request->tanggal_lahir)
                                                  ->whereIn('status', ['menunggu', 'disetujui'])
                                                  ->first();

            if ($existingRegistration) {
                $statusText = $existingRegistration->status === 'menunggu' ? 'menunggu persetujuan' : 'disetujui';
                return redirect()->back()
                               ->with('error', 'Sudah ada pendaftaran baptisan untuk "' . $request->nama_lengkap . '" yang sedang ' . $statusText . '. Silakan tunggu proses selesai.')
                               ->withInput();
            }

            // Cek cooldown period untuk registrasi nama yang sama (30 hari)
            $recentRegistration = PembaptisanKudus::where('nama_lengkap', $request->nama_lengkap)
                                                ->where('tanggal_lahir', $request->tanggal_lahir)
                                                ->where('created_at', '>=', Carbon::now()->subDays(30))
                                                ->whereIn('status', ['ditolak', 'selesai'])
                                                ->first();

            if ($recentRegistration) {
                $daysSince = Carbon::now()->diffInDays($recentRegistration->created_at);
                $remainingDays = 30 - $daysSince;
                return redirect()->back()
                               ->with('error', "Pendaftaran untuk \"{$request->nama_lengkap}\" baru dilakukan {$daysSince} hari yang lalu. Silakan tunggu {$remainingDays} hari lagi sebelum mendaftar kembali.")
                               ->withInput();
            }
        }

        // Prepare data
        $data = $request->except(['dokumen_pdf']);
        $data['user_id'] = $userId;

        // Handle file upload
        if ($request->hasFile('dokumen_pdf')) {
            $data['dokumen_pdf_path'] = $request->file('dokumen_pdf')->store('dokumen/pembaptisan', 'public');
        }

        $baptisan = PembaptisanKudus::create($data);

        // Kirim notifikasi
        $this->sendNotifications($baptisan, 'pendaftaran');

        return redirect()->route('publik.my-baptisan')->with('success', 'Pendaftaran berhasil diajukan. Anda akan mendapatkan notifikasi melalui email.');
    }

    public function show($id)
    {
        $data = PembaptisanKudus::with(['user', 'approvedBy'])->findOrFail($id);
        return view('dashboard.pembaptisan_kudus.show', compact('data'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,disetujui,ditolak,selesai',
            'tanggal_baptisan' => 'nullable|date|after_or_equal:today',
            'catatan_admin' => 'nullable|string|max:1000'
        ], [
            'tanggal_baptisan.after_or_equal' => 'Tanggal baptisan tidak boleh kurang dari hari ini.',
        ]);

        $baptisan = PembaptisanKudus::findOrFail($id);

        // Cek jika status sudah selesai, tidak bisa diubah
        if ($baptisan->status === 'selesai') {
            return redirect()->back()->with('error', 'Status baptisan yang sudah selesai tidak dapat diubah.');
        }

        // Simpan status dan jadwal lama untuk perbandingan
        $oldStatus = $baptisan->status;
        $oldTanggalBaptisan = $baptisan->tanggal_baptisan;

        $baptisan->update([
            'status' => $request->status,
            'tanggal_baptisan' => $request->tanggal_baptisan,
            'catatan_admin' => $request->catatan_admin,
            'approved_by' => Auth::id(),
            'approved_at' => now()
        ]);

        // Tentukan jenis notifikasi berdasarkan flow yang diinginkan
        $notificationType = null;
        $statusChanged = $oldStatus !== $request->status;
        $scheduleChanged = $oldTanggalBaptisan != $request->tanggal_baptisan;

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
            $this->sendNotifications($baptisan, $notificationType);
        }

        $statusText = [
            'menunggu' => 'menunggu persetujuan',
            'disetujui' => 'disetujui',
            'ditolak' => 'ditolak',
            'selesai' => 'selesai'
        ];

        // Pesan yang lebih spesifik
        $message = 'Data baptisan berhasil diperbarui';
        if ($oldStatus === 'menunggu' && $request->status === 'disetujui') {
            $message = 'Pendaftaran baptisan berhasil disetujui dan jadwal ditetapkan';
        } elseif ($oldStatus === 'disetujui' && $request->status === 'selesai') {
            $message = 'Baptisan berhasil ditandai sebagai selesai';
        } elseif ($oldStatus === 'disetujui' && $request->status === 'disetujui' && $scheduleChanged) {
            $message = 'Jadwal baptisan berhasil diperbarui';
        } elseif ($statusChanged) {
            $message = 'Status baptisan berhasil diubah menjadi ' . $statusText[$request->status];
        }

        if ($notificationType) {
            $message .= ' dan notifikasi email telah dikirim.';
        } else {
            $message .= '.';
        }

        return redirect()->back()->with('success', $message);
    }

    public function destroy($id)
    {
        $item = PembaptisanKudus::findOrFail($id);
        if ($item->dokumen_pdf_path) {
            Storage::disk('public')->delete($item->dokumen_pdf_path);
        }
        $item->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }

    /**
     * Send notifications based on status and user role
     */
    private function sendNotifications($baptisan, $type)
    {
        try {
            // Get users to notify
            $user = $baptisan->user;
            $admins = User::role('admin')->get();

            // Send notification to the registered user
            if ($user && filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                \Log::info('Sending email notification for ' . $type . ' to: ' . $user->email);
                $user->notify(new BaptisanNotification($baptisan, $type));
                \Log::info('Email notification sent successfully for: ' . $type);
            } else {
                \Log::warning('Cannot send email: User not found or invalid email for baptisan ID: ' . $baptisan->id);
            }

            // Send notification to admins (different content)
            foreach ($admins as $admin) {
                if (filter_var($admin->email, FILTER_VALIDATE_EMAIL)) {
                    \Log::info('Sending admin notification to: ' . $admin->email);
                    $admin->notify(new BaptisanNotification($baptisan, $type));
                }
            }
            \Log::info('Admin notifications sent for: ' . $type);

        } catch (\Exception $e) {
            \Log::error('Failed to send baptisan notification: ' . $e->getMessage());
        }
    }
}
