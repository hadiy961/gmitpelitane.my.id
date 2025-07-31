@extends('emails.layouts.base', [
    'title' => 'Kode Verifikasi Email - ' . $appName,
    'siteName' => $appName,
    'headerGradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
    'headerIcon' => '🔐',
    'headerTitle' => 'Kode Verifikasi Email',
    'headerSubtitle' => $appName,
    'logoPath' => $logoPath ?? null,

    'greeting' => 'Shalom, ' . $user->name . '! 🙏',

    'mainMessage' => '
        <p>Terima kasih telah bergabung dengan komunitas <strong>' . $appName . '</strong>!</p>
        <p>Untuk melengkapi proses pendaftaran dan mengakses semua layanan kami, silakan masukkan kode verifikasi 6 digit berikut di halaman verifikasi:</p>
    ',

    'otpLabel' => 'Kode Verifikasi Anda',
    'otp' => $otp,
    'otpNote' => '⏰ Kode ini berlaku selama 15 menit',
    'otpColor' => '#667eea',
    'otpBackground' => 'linear-gradient(135deg, #e6f3ff 0%, #f0f9ff 100%)',
    'otpBorder' => '2px dashed #667eea',
    'otpCodeBorder' => '3px solid #bfdbfe',
    'otpShadow' => '0 4px 6px rgba(102, 126, 234, 0.1)',
    'otpNoteColor' => '#667eea',

    'showSteps' => true,
    'stepsTitle' => '📋 Cara Menggunakan Kode Verifikasi:',
    'steps' => [
        'Buka halaman verifikasi email di website kami',
        'Masukkan kode 6 digit: <strong>' . $otp . '</strong>',
        'Klik tombol "Verifikasi"',
        'Akun Anda akan aktif dan siap digunakan!'
    ],

    'infoBoxes' => [
        '<strong>⏰ Penting:</strong> Kode verifikasi ini akan berakhir dalam <strong>15 menit</strong> untuk keamanan akun Anda.',
        '<strong>🛡️ Keamanan:</strong> Jangan bagikan kode ini kepada siapa pun. Jika Anda tidak mendaftar di website kami, silakan abaikan email ini.'
    ],

    'additionalContent' => '
        <p>Setelah verifikasi berhasil, Anda dapat:</p>
        <ul>
            <li>✅ Mendaftar untuk Baptisan Kudus</li>
            <li>✅ Mendaftar untuk Peneguhan Sidi</li>
            <li>✅ Mendaftar untuk Pernikahan</li>
            <li>✅ Mengakses semua informasi gereja</li>
        </ul>
    ',

    'showChurchInfo' => true,
    'tagline' => $tagline ?? '',

    'footerMessage' => 'Tuhan memberkati!',
    'showDetailedFooter' => false
])
