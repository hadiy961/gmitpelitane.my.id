<?php

namespace App\Http\Controllers;

use App\Models\Pernikahan;
use App\Models\SyaratAdministratif;
use App\Models\WebSetting;
use App\Models\User;
use App\Notifications\PernikahanNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class PernikahanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pernikahan::with(['user', 'approvedBy']);

        // Filter berdasarkan status jika ada
        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $data = $query->latest()->get();
        return view('dashboard.pernikahan.index', compact('data'));
    }

    public function publikIndex()
    {
        $data = Pernikahan::where('status', 'selesai')
                         ->latest()
                         ->get();
        $syaratPendaftaran = SyaratAdministratif::where('tipe', 'pernikahan')
                                                ->where('aktif', true)
                                                ->orderBy('urutan')
                                                ->get();
        $webSetting = WebSetting::where('is_active', true)->first();
        return view('publik.informasi.pernikahan', compact('data', 'syaratPendaftaran', 'webSetting'));
    }

    public function myPernikahan()
    {
        $user = auth()->user();

        // Cari berdasarkan email yang terdaftar sebagai mempelai pria atau wanita
        $data = Pernikahan::where(function($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhere('email_laki_laki', $user->email)
                  ->orWhere('email_perempuan', $user->email);
        })
        ->latest()
        ->get();

        return view('publik.my-pernikahan', compact('data'));
    }    public function cancelMyPernikahan($id)
    {
        $user = auth()->user();

        $pernikahan = Pernikahan::where(function($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhere('email_laki_laki', $user->email)
                  ->orWhere('email_perempuan', $user->email);
        })
        ->where('id', $id)
        ->where('status', 'menunggu')
        ->first();

        if (!$pernikahan) {
            return redirect()->route('publik.my-pernikahan')->with('error', 'Pendaftaran tidak ditemukan atau tidak dapat dibatalkan.');
        }

        $pernikahan->status = 'dibatalkan';
        $pernikahan->catatan_admin = 'Dibatalkan oleh pengguna pada ' . now()->format('d/m/Y H:i');
        $pernikahan->save();

        return redirect()->route('publik.my-pernikahan')->with('success', 'Pendaftaran pernikahan berhasil dibatalkan.');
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

        return view('dashboard.pernikahan.create', compact('users'));
    }

    public function store(Request $request)
    {
        // Validation rules berdasarkan role
        $rules = [
            'nama_laki_laki' => 'required|string|max:255',
            'tempat_lahir_laki_laki' => 'required|string|max:255',
            'tanggal_lahir_laki_laki' => 'required|date',
            'tempat_sidi_laki_laki' => 'required|string|max:255',
            'tanggal_sidi_laki_laki' => 'required|date',
            'email_laki_laki' => 'required|email|max:255',
            'no_hp_laki_laki' => 'required|string|max:20',
            'nama_perempuan' => 'required|string|max:255',
            'tempat_lahir_perempuan' => 'required|string|max:255',
            'tanggal_lahir_perempuan' => 'required|date',
            'tempat_sidi_perempuan' => 'required|string|max:255',
            'tanggal_sidi_perempuan' => 'required|date',
            'email_perempuan' => 'required|email|max:255',
            'no_hp_perempuan' => 'required|string|max:20',
            'tanggal_pernikahan' => 'nullable|date|after:today',
            'tempat_pernikahan' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'nama_saksi' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'dokumen_pdf' => 'nullable|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',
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
        $existingRegistration = Pernikahan::where('user_id', $targetUserId)
                                        ->whereIn('status', ['menunggu', 'disetujui'])
                                        ->first();

        if ($existingRegistration) {
            $user = User::find($targetUserId);
            $statusText = $existingRegistration->status === 'menunggu' ? 'menunggu persetujuan' : 'disetujui';
            return redirect()->back()
                           ->with('error', 'User "' . $user->name . '" sudah memiliki pendaftaran pernikahan yang sedang ' . $statusText . '. Silakan pilih user lain atau tunggu proses selesai.')
                           ->withInput();
        }

        if ($request->hasFile('dokumen_pdf')) {
            $validated['dokumen_pdf_path'] = $request->file('dokumen_pdf')->store('dokumen_pernikahan', 'public');
        }

        // Set user_id berdasarkan role dan status default
        $validated['user_id'] = $targetUserId;
        $validated['status'] = 'menunggu';

        // Set default no_hp jika kosong menggunakan HP user pendaftar
        if (empty($validated['no_hp'])) {
            $user = User::find($targetUserId);
            $validated['no_hp'] = $user->phone ?? '';
        }

        $pernikahan = Pernikahan::create($validated);

        // Kirim notifikasi
        $this->sendNotifications($pernikahan, 'pendaftaran');

        return redirect()->route('dashboard.pernikahan.index')->with('success', 'Pendaftaran pernikahan berhasil disimpan dan notifikasi telah dikirim.');
    }

    public function show($id)
    {
        $item = Pernikahan::with(['user', 'approvedBy'])->findOrFail($id);
        return view('dashboard.pernikahan.show', compact('item'));
    }

    public function edit($id)
    {
        $item = Pernikahan::findOrFail($id);

        // Untuk admin, sediakan list users
        $users = null;
        if (auth()->user()->hasRole('admin')) {
            $users = User::where('id', '!=', auth()->id())
                        ->orderBy('name')
                        ->get();
        }

        return view('dashboard.pernikahan.edit', compact('item', 'users'));
    }

    public function update(Request $request, $id)
    {
        $item = Pernikahan::findOrFail($id);

        $validated = $request->validate([
            'nama_laki_laki' => 'required|string|max:255',
            'tempat_lahir_laki_laki' => 'required|string|max:255',
            'tanggal_lahir_laki_laki' => 'required|date',
            'tempat_sidi_laki_laki' => 'required|string|max:255',
            'tanggal_sidi_laki_laki' => 'required|date',
            'email_laki_laki' => 'required|email|max:255',
            'no_hp_laki_laki' => 'required|string|max:20',
            'nama_perempuan' => 'required|string|max:255',
            'tempat_lahir_perempuan' => 'required|string|max:255',
            'tanggal_lahir_perempuan' => 'required|date',
            'tempat_sidi_perempuan' => 'required|string|max:255',
            'tanggal_sidi_perempuan' => 'required|date',
            'email_perempuan' => 'required|email|max:255',
            'no_hp_perempuan' => 'required|string|max:20',
            'tanggal_pernikahan' => 'nullable|date|after:today',
            'tempat_pernikahan' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'nama_saksi' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'dokumen_pdf' => 'nullable|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',
        ]);

        if ($request->hasFile('dokumen_pdf')) {
            if ($item->dokumen_pdf_path && Storage::disk('public')->exists($item->dokumen_pdf_path)) {
                Storage::disk('public')->delete($item->dokumen_pdf_path);
            }

            $validated['dokumen_pdf_path'] = $request->file('dokumen_pdf')->store('dokumen_pernikahan', 'public');
        }

        $item->update($validated);

        return redirect()->route('dashboard.pernikahan.index')->with('success', 'Data pernikahan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = Pernikahan::findOrFail($id);

        if ($item->dokumen_pdf_path && Storage::disk('public')->exists($item->dokumen_pdf_path)) {
            Storage::disk('public')->delete($item->dokumen_pdf_path);
        }

        $item->delete();

        return redirect()->route('dashboard.pernikahan.index')->with('success', 'Data pernikahan berhasil dihapus.');
    }

    /**
     * Update status pernikahan
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,disetujui,ditolak,selesai',
            'tanggal_pernikahan' => 'nullable|date|after_or_equal:today',
            'catatan_admin' => 'nullable|string|max:1000'
        ], [
            'tanggal_pernikahan.after_or_equal' => 'Tanggal pernikahan tidak boleh kurang dari hari ini.',
        ]);

        $pernikahan = Pernikahan::findOrFail($id);

        // Cek jika status sudah selesai, tidak bisa diubah
        if ($pernikahan->status === 'selesai') {
            return redirect()->back()->with('error', 'Status pernikahan yang sudah selesai tidak dapat diubah.');
        }

        // Simpan status dan jadwal lama untuk perbandingan
        $oldStatus = $pernikahan->status;
        $oldTanggalPernikahan = $pernikahan->tanggal_pernikahan;

        $pernikahan->update([
            'status' => $request->status,
            'tanggal_pernikahan' => $request->tanggal_pernikahan,
            'catatan_admin' => $request->catatan_admin,
            'approved_by' => Auth::id(),
            'approved_at' => now()
        ]);

        // Tentukan jenis notifikasi berdasarkan flow yang diinginkan
        $notificationType = null;
        $statusChanged = $oldStatus !== $request->status;
        $scheduleChanged = $oldTanggalPernikahan != $request->tanggal_pernikahan;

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
            $this->sendNotifications($pernikahan, $notificationType);
        }

        $statusText = [
            'menunggu' => 'menunggu persetujuan',
            'disetujui' => 'disetujui',
            'ditolak' => 'ditolak',
            'selesai' => 'selesai'
        ];

        // Pesan yang lebih spesifik
        $message = 'Data pernikahan berhasil diperbarui';
        if ($oldStatus === 'menunggu' && $request->status === 'disetujui') {
            $message = 'Pendaftaran pernikahan berhasil disetujui dan jadwal ditetapkan';
        } elseif ($oldStatus === 'disetujui' && $request->status === 'selesai') {
            $message = 'Pernikahan berhasil ditandai sebagai selesai';
        } elseif ($oldStatus === 'disetujui' && $request->status === 'disetujui' && $scheduleChanged) {
            $message = 'Jadwal pernikahan berhasil diperbarui';
        } elseif ($statusChanged) {
            $message = 'Status pernikahan berhasil diubah menjadi ' . $statusText[$request->status];
        }

        if ($notificationType) {
            $message .= ' dan notifikasi email telah dikirim.';
        } else {
            $message .= '.';
        }

        return redirect()->back()->with('success', $message);
    }

    // Public methods for frontpage
    public function publikPendaftaran()
    {
        return view('publik.pendaftaran.pernikahan');
    }

    public function publikPendaftaranStore(Request $request)
    {
        $validated = $request->validate([
            'nama_laki_laki' => 'required|string|max:255',
            'tempat_lahir_laki_laki' => 'required|string|max:255',
            'tanggal_lahir_laki_laki' => 'required|date',
            'tempat_sidi_laki_laki' => 'required|string|max:255',
            'tanggal_sidi_laki_laki' => 'required|date',
            'email_laki_laki' => 'required|email|max:255',
            'no_hp_laki_laki' => 'required|string|max:20',
            'nama_perempuan' => 'required|string|max:255',
            'tempat_lahir_perempuan' => 'required|string|max:255',
            'tanggal_lahir_perempuan' => 'required|date',
            'tempat_sidi_perempuan' => 'required|string|max:255',
            'tanggal_sidi_perempuan' => 'required|date',
            'email_perempuan' => 'required|email|max:255',
            'no_hp_perempuan' => 'required|string|max:20',
            'tanggal_pernikahan' => 'required|date|after:today',
            'tempat_pernikahan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nama_penanggung_jawab' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'bukti_surat_keterangan' => 'nullable|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',
        ]);

        // Map nama_penanggung_jawab to nama_saksi for database compatibility
        $validated['nama_saksi'] = $validated['nama_penanggung_jawab'];
        unset($validated['nama_penanggung_jawab']);

        if ($request->hasFile('bukti_surat_keterangan')) {
            $validated['dokumen_pdf_path'] = $request->file('bukti_surat_keterangan')->store('dokumen_pernikahan', 'public');
        }
        unset($validated['bukti_surat_keterangan']);

        // Set default values untuk public registration
        $validated['user_id'] = Auth::id();
        $validated['status'] = 'menunggu';

        $pernikahan = Pernikahan::create($validated);

        // Kirim notifikasi
        $this->sendNotifications($pernikahan, 'pendaftaran');

        return redirect()->route('publik.informasi.pernikahan')->with('success', 'Pendaftaran pernikahan berhasil dikirim. Tim kami akan menghubungi Anda segera.');
    }

    private function sendNotifications($pernikahan, $type)
    {
        try {
            \Log::info('Starting notification process for pernikahan ID: ' . $pernikahan->id . ' with type: ' . $type);
            
            // Get users to notify
            $user = $pernikahan->user;
            $admins = User::role('admin')->get();
            
            $emailsSent = [];
            $emailsFailed = [];

            // 1. Send notification to the registered user (pendaftar)
            if ($user && filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                try {
                    \Log::info('Sending email notification for ' . $type . ' to registered user: ' . $user->email);
                    $user->notify(new PernikahanNotification($pernikahan, $type, 'user'));
                    $emailsSent[] = 'User pendaftar: ' . $user->email;
                    \Log::info('Email notification sent successfully to registered user for: ' . $type);
                } catch (\Exception $e) {
                    $emailsFailed[] = 'User pendaftar: ' . $user->email . ' - ' . $e->getMessage();
                    \Log::error('Failed to send email to registered user: ' . $e->getMessage());
                }
            } else {
                \Log::warning('Cannot send email: User not found or invalid email for pernikahan ID: ' . $pernikahan->id);
                $emailsFailed[] = 'User pendaftar: Email tidak valid atau user tidak ditemukan';
            }

            // 2. Send notification to mempelai pria (male partner) - HANYA JIKA EMAIL BERBEDA DARI PENDAFTAR
            if ($pernikahan->email_laki_laki && filter_var($pernikahan->email_laki_laki, FILTER_VALIDATE_EMAIL)) {
                // Cek apakah email mempelai pria berbeda dari email pendaftar
                if (!$user || $pernikahan->email_laki_laki !== $user->email) {
                    try {
                        \Log::info('Sending email notification for ' . $type . ' to mempelai pria: ' . $pernikahan->email_laki_laki);
                        \Notification::route('mail', $pernikahan->email_laki_laki)
                            ->notify(new PernikahanNotification($pernikahan, $type, 'mempelai_pria'));
                        $emailsSent[] = 'Mempelai Pria: ' . $pernikahan->email_laki_laki;
                        \Log::info('Email notification sent successfully to mempelai pria for: ' . $type);
                    } catch (\Exception $e) {
                        $emailsFailed[] = 'Mempelai Pria: ' . $pernikahan->email_laki_laki . ' - ' . $e->getMessage();
                        \Log::error('Failed to send email to mempelai pria: ' . $e->getMessage());
                    }
                } else {
                    \Log::info('Email mempelai pria sama dengan pendaftar, skip untuk menghindari duplikat');
                }
            } else {
                \Log::warning('Email mempelai pria tidak valid: ' . $pernikahan->email_laki_laki);
                $emailsFailed[] = 'Mempelai Pria: Email tidak valid';
            }

            // 3. Send notification to mempelai wanita (female partner) - HANYA JIKA EMAIL BERBEDA DARI PENDAFTAR DAN MEMPELAI PRIA
            if ($pernikahan->email_perempuan && filter_var($pernikahan->email_perempuan, FILTER_VALIDATE_EMAIL)) {
                // Cek apakah email mempelai wanita berbeda dari email pendaftar dan mempelai pria
                $skipEmail = false;
                if ($user && $pernikahan->email_perempuan === $user->email) {
                    $skipEmail = true;
                    \Log::info('Email mempelai wanita sama dengan pendaftar, skip untuk menghindari duplikat');
                }
                if ($pernikahan->email_perempuan === $pernikahan->email_laki_laki) {
                    $skipEmail = true;
                    \Log::info('Email mempelai wanita sama dengan mempelai pria, skip untuk menghindari duplikat');
                }
                
                if (!$skipEmail) {
                    try {
                        \Log::info('Sending email notification for ' . $type . ' to mempelai wanita: ' . $pernikahan->email_perempuan);
                        \Notification::route('mail', $pernikahan->email_perempuan)
                            ->notify(new PernikahanNotification($pernikahan, $type, 'mempelai_wanita'));
                        $emailsSent[] = 'Mempelai Wanita: ' . $pernikahan->email_perempuan;
                        \Log::info('Email notification sent successfully to mempelai wanita for: ' . $type);
                    } catch (\Exception $e) {
                        $emailsFailed[] = 'Mempelai Wanita: ' . $pernikahan->email_perempuan . ' - ' . $e->getMessage();
                        \Log::error('Failed to send email to mempelai wanita: ' . $e->getMessage());
                    }
                }
            } else {
                \Log::warning('Email mempelai wanita tidak valid: ' . $pernikahan->email_perempuan);
                $emailsFailed[] = 'Mempelai Wanita: Email tidak valid';
            }

            // 4. Send notification to admins (different content)
            foreach ($admins as $admin) {
                if (filter_var($admin->email, FILTER_VALIDATE_EMAIL)) {
                    try {
                        \Log::info('Sending admin notification to: ' . $admin->email);
                        $admin->notify(new PernikahanNotification($pernikahan, $type, 'admin'));
                        $emailsSent[] = 'Admin: ' . $admin->email;
                    } catch (\Exception $e) {
                        $emailsFailed[] = 'Admin: ' . $admin->email . ' - ' . $e->getMessage();
                        \Log::error('Failed to send email to admin ' . $admin->email . ': ' . $e->getMessage());
                    }
                } else {
                    $emailsFailed[] = 'Admin: ' . $admin->email . ' - Email tidak valid';
                }
            }
            
            // Log summary
            \Log::info('Notification summary for ' . $type . ':');
            \Log::info('Emails sent successfully: ' . implode(', ', $emailsSent));
            if (!empty($emailsFailed)) {
                \Log::warning('Emails failed: ' . implode(', ', $emailsFailed));
            }
            \Log::info('Admin notifications sent for: ' . $type);

        } catch (\Exception $e) {
            \Log::error('Failed to send pernikahan notification: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
        }
    }
}
