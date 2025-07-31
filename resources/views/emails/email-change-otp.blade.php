<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kode OTP Perubahan Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .otp-code {
            background: #f8f9fa;
            border: 2px dashed #2563eb;
            padding: 20px;
            text-align: center;
            margin: 30px 0;
            border-radius: 8px;
        }
        .otp-number {
            font-size: 36px;
            font-weight: bold;
            color: #2563eb;
            letter-spacing: 5px;
            margin: 10px 0;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">GMIT PELITA NE'E</div>
            <h2>Kode OTP Perubahan Email</h2>
        </div>

        <p>Halo,</p>

        <p>Anda telah meminta untuk mengubah email akun Anda ke: <strong>{{ $newEmail }}</strong></p>

        <p>Gunakan kode OTP berikut untuk memverifikasi perubahan email Anda:</p>

        <div class="otp-code">
            <div>Kode OTP Anda:</div>
            <div class="otp-number">{{ $otp }}</div>
            <div>Berlaku selama 15 menit</div>
        </div>

        <div class="warning">
            <strong>Peringatan:</strong>
            <ul>
                <li>Jangan bagikan kode OTP ini kepada siapa pun</li>
                <li>Kode ini hanya berlaku selama 15 menit</li>
                <li>Jika Anda tidak meminta perubahan email ini, abaikan email ini atau hubungi administrator</li>
            </ul>
        </div>

        <p>Jika Anda memiliki pertanyaan, silakan hubungi tim support kami.</p>

        <div class="footer">
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
            <p>&copy; {{ date('Y') }} GMIT Pelita Ne'e. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
