@extends('emails.layouts.base', [
    'title' => 'Kode OTP Reset Password - ' . $appName,
    'siteName' => $appName,
    'headerGradient' => 'linear-gradient(135deg, #dc2626 0%, #b91c1c 100%)',
    'headerIcon' => '🔒',
    'headerTitle' => 'Reset Password',
    'headerSubtitle' => $appName,
    'logoPath' => $logoPath ?? null,

    'greeting' => 'Shalom, ' . $user->name . '! 🙏',

    'mainMessage' => 'Kami menerima permintaan reset password untuk akun Anda di <strong>' . $appName . '</strong>. Gunakan kode OTP di bawah ini untuk melanjutkan proses reset password.',

    'otpLabel' => 'Kode OTP Reset Password',
    'otp' => $otp,
    'otpNote' => '⏱️ Berlaku selama 15 menit',
    'otpColor' => '#dc2626',
    'otpBackground' => 'linear-gradient(135deg, #fef2f2 0%, #f8fafc 100%)',
    'otpBorder' => '2px dashed #dc2626',
    'otpCodeBorder' => '3px solid #fecaca',
    'otpShadow' => '0 4px 6px rgba(220, 38, 38, 0.1)',
    'otpNoteColor' => '#dc2626',

    'showSteps' => true,
    'stepsTitle' => '📋 Cara Menggunakan Kode OTP:',
    'steps' => [
        'Masukkan kode OTP di halaman reset password',
        'Buat password baru Anda',
        'Password akan berhasil diubah!'
    ],

    'infoBoxes' => [
        '<strong>⏰ Penting:</strong> Kode OTP ini akan berakhir dalam <strong>15 menit</strong> untuk keamanan akun Anda.',
        '<strong>🛡️ Keamanan:</strong> Jangan bagikan kode ini kepada siapa pun. Jika Anda tidak meminta reset password, silakan abaikan email ini.'
    ],

    'additionalContent' => '
        <p><strong>Tips Keamanan Password:</strong></p>
        <ul>
            <li>🔐 Gunakan kombinasi huruf besar, kecil, angka, dan simbol</li>
            <li>📏 Minimal 8 karakter panjang</li>
            <li>🚫 Jangan gunakan informasi pribadi</li>
            <li>🔄 Ganti password secara berkala</li>
        </ul>
    ',

    'showChurchInfo' => true,
    'tagline' => $tagline ?? '',

    'footerMessage' => 'Tuhan memberkati!',
    'showDetailedFooter' => false
])
