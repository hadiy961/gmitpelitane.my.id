<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PembaptisanKudus;
use App\Mail\BaptisanMail;
use App\Notifications\BaptisanNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailTestController extends Controller
{
    public function index()
    {
        $users = User::take(10)->get();
        $baptisanData = PembaptisanKudus::with('user')->take(10)->get();

        return view('dashboard.email-test.index', compact('users', 'baptisanData'));
    }

    public function sendTestEmail(Request $request)
    {
        $request->validate([
            'email_type' => 'required|in:direct_mail,notification,preview',
            'recipient_email' => 'required|email',
            'notification_type' => 'required|in:pendaftaran,disetujui,ditolak,jadwal_ulang,jadwal_diubah,selesai,reminder',
            'baptisan_id' => 'required|exists:pembaptisan_kudus,id'
        ]);

        try {
            $baptisan = PembaptisanKudus::with('user')->findOrFail($request->baptisan_id);
            $recipient = $request->recipient_email;
            $type = $request->notification_type;

            $result = [];

            switch ($request->email_type) {
                case 'direct_mail':
                    // Test BaptisanMail langsung
                    if (filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                        Mail::to($recipient)->send(new BaptisanMail($baptisan, $type));
                        $result['status'] = 'success';
                        $result['message'] = 'Email berhasil dikirim menggunakan BaptisanMail';
                        $result['details'] = [
                            'method' => 'Direct Mail',
                            'recipient' => $recipient,
                            'type' => $type,
                            'baptisan' => $baptisan->nama_lengkap
                        ];
                    } else {
                        throw new \Exception('Email tidak valid: ' . $recipient);
                    }
                    break;

                case 'notification':
                    // Test BaptisanNotification
                    $user = User::where('email', $recipient)->first();
                    if (!$user) {
                        // Buat user sementara jika tidak ada
                        $user = new User();
                        $user->email = $recipient;
                        $user->name = 'Test User';
                    }

                    // Pastikan email valid sebelum mengirim notifikasi
                    if (filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                        $user->notify(new BaptisanNotification($baptisan, $type));
                        $result['status'] = 'success';
                        $result['message'] = 'Notifikasi berhasil dikirim menggunakan BaptisanNotification';
                        $result['details'] = [
                            'method' => 'Notification System',
                            'recipient' => $recipient,
                            'type' => $type,
                            'baptisan' => $baptisan->nama_lengkap,
                            'channels' => ['database', 'mail']
                        ];
                    } else {
                        throw new \Exception('Email tidak valid: ' . $recipient);
                    }
                    break;                case 'preview':
                    // Return preview URL
                    $result['status'] = 'success';
                    $result['message'] = 'Preview URL generated';
                    $result['details'] = [
                        'method' => 'Preview',
                        'preview_url' => route('email-test.preview', [
                            'type' => $type,
                            'baptisan_id' => $baptisan->id
                        ])
                    ];
                    break;
            }

            // Log untuk debugging
            Log::info('Email test sent', [
                'type' => $request->email_type,
                'recipient' => $recipient,
                'notification_type' => $type,
                'baptisan_id' => $baptisan->id
            ]);

            return response()->json($result);

        } catch (\Exception $e) {
            Log::error('Email test failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengirim email: ' . $e->getMessage(),
                'details' => [
                    'error_type' => get_class($e),
                    'line' => $e->getLine(),
                    'file' => $e->getFile()
                ]
            ], 500);
        }
    }

    public function preview(Request $request)
    {
        $type = $request->get('type', 'pendaftaran');
        $baptisanId = $request->get('baptisan_id');

        if ($baptisanId) {
            $baptisan = PembaptisanKudus::with('user')->findOrFail($baptisanId);
        } else {
            $baptisan = PembaptisanKudus::with('user')->first();
        }

        if (!$baptisan) {
            abort(404, 'Tidak ada data baptisan untuk preview');
        }

        return view('emails.baptisan.notification', compact('baptisan', 'type'));
    }

    public function bulkTest(Request $request)
    {
        $request->validate([
            'recipient_email' => 'required|email',
            'baptisan_id' => 'required|exists:pembaptisan_kudus,id'
        ]);

        $baptisan = PembaptisanKudus::with('user')->findOrFail($request->baptisan_id);
        $recipient = $request->recipient_email;

        $notificationTypes = [
            'pendaftaran',
            'disetujui',
            'ditolak',
            'jadwal_ulang',
            'jadwal_diubah',
            'selesai',
            'reminder'
        ];

        $results = [];
        $successCount = 0;
        $failedCount = 0;

        foreach ($notificationTypes as $type) {
            try {
                // Validasi email sebelum mengirim
                if (filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                    Mail::to($recipient)->send(new BaptisanMail($baptisan, $type));
                    $results[] = [
                        'type' => $type,
                        'status' => 'success',
                        'message' => 'Berhasil dikirim'
                    ];
                    $successCount++;
                } else {
                    throw new \Exception('Email tidak valid: ' . $recipient);
                }

                // Delay 1 detik untuk menghindari rate limiting
                sleep(1);

            } catch (\Exception $e) {
                $results[] = [
                    'type' => $type,
                    'status' => 'error',
                    'message' => $e->getMessage()
                ];
                $failedCount++;
            }
        }

        return response()->json([
            'status' => 'completed',
            'summary' => [
                'total' => count($notificationTypes),
                'success' => $successCount,
                'failed' => $failedCount
            ],
            'results' => $results
        ]);
    }
}
