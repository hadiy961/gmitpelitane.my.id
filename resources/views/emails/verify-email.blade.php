<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - {{ $appName }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            background-color: #f8f9fa;
        }
        .email-container {
            background: white;
            margin: 20px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .logo {
            max-width: 80px;
            max-height: 80px;
            margin-bottom: 20px;
            border-radius: 50%;
            background: white;
            padding: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 20px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
        }
        .message {
            font-size: 16px;
            line-height: 1.7;
            color: #4a5568;
            margin-bottom: 30px;
        }
        .verification-button {
            text-align: center;
            margin: 40px 0;
        }
        .btn {
            display: inline-block;
            padding: 16px 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .info-box {
            background: #e2e8f0;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 30px 0;
            border-radius: 0 8px 8px 0;
        }
        .info-box p {
            margin: 0;
            font-size: 14px;
            color: #4a5568;
        }
        .footer {
            background: #f7fafc;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }
        .footer p {
            margin: 5px 0;
            font-size: 14px;
            color: #718096;
        }
        .church-info {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 14px;
        }
        .church-info strong {
            display: block;
            font-size: 16px;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            @if($logoPath && file_exists(public_path('storage/' . $logoPath)))
                <img src="{{ asset('storage/' . $logoPath) }}" alt="{{ $appName }} Logo" class="logo">
            @else
                <div style="font-size: 48px; margin-bottom: 20px;">⛪</div>
            @endif
            <h1>✉️ Verifikasi Email</h1>
            <p>{{ $appName }}</p>
        </div>

        <div class="content">
            <div class="greeting">
                Shalom, {{ $user->name }}! 🙏
            </div>

            <div class="message">
                <p>Terima kasih telah bergabung dengan komunitas <strong>{{ $appName }}</strong>!</p>

                <p>Untuk melengkapi proses pendaftaran dan mengakses semua layanan kami, silakan verifikasi alamat email Anda dengan mengklik tombol di bawah ini:</p>
            </div>

            <div class="verification-button">
                <a href="{{ $verificationUrl }}" class="btn">
                    🔐 Verifikasi Email Saya
                </a>
            </div>

            <div class="info-box">
                <p><strong>⏰ Penting:</strong> Link verifikasi ini akan berakhir dalam <strong>60 menit</strong> untuk keamanan akun Anda.</p>
            </div>

            <div class="message">
                <p>Setelah verifikasi berhasil, Anda dapat:</p>
                <ul>
                    <li>✅ Mendaftar untuk Baptisan Kudus</li>
                    <li>✅ Mendaftar untuk Peneguhan Sidi</li>
                    <li>✅ Mendaftar untuk Pernikahan</li>
                    <li>✅ Mengakses semua informasi gereja</li>
                </ul>
            </div>

            <div class="info-box">
                <p><strong>🛡️ Keamanan:</strong> Jika Anda tidak mendaftar di website kami, silakan abaikan email ini. Tidak ada tindakan lebih lanjut yang diperlukan.</p>
            </div>
        </div>

        <div class="church-info">
            <strong>{{ $appName }}</strong>
            {{ $tagline }}
        </div>

        <div class="footer">
            <p><strong>Tuhan memberkati!</strong></p>
            <p>Tim {{ $appName }}</p>
            <p style="margin-top: 20px; font-size: 12px; opacity: 0.7;">
                Email ini dikirim secara otomatis, mohon tidak membalas email ini.
            </p>
        </div>
    </div>
</body>
</html>
