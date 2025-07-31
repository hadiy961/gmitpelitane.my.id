<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Email dari ' . ($siteName ?? 'GMIT Pelita Kasih') }}</title>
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
            background: {{ $headerGradient ?? 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)' }};
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .header-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 36px;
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
        .otp-container {
            text-align: center;
            margin: 40px 0;
            padding: 30px;
            background: {{ $otpBackground ?? 'linear-gradient(135deg, #e6f3ff 0%, #f0f9ff 100%)' }};
            border-radius: 15px;
            border: {{ $otpBorder ?? '3px solid #667eea' }};
        }
        .otp-label {
            font-size: 14px;
            color: #4a5568;
            margin-bottom: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .otp-code {
            font-size: 48px;
            font-weight: 900;
            color: {{ $otpColor ?? '#667eea' }};
            letter-spacing: 8px;
            font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
            margin: 20px 0;
            padding: 20px 30px;
            background: white;
            border-radius: 12px;
            border: {{ $otpCodeBorder ?? '3px solid #bfdbfe' }};
            display: inline-block;
            box-shadow: {{ $otpShadow ?? '0 4px 6px rgba(102, 126, 234, 0.1)' }};
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .otp-note {
            font-size: 14px;
            color: {{ $otpNoteColor ?? '#667eea' }};
            font-weight: 600;
            margin-top: 15px;
        }
        .info-box {
            background: {{ $infoBoxBg ?? '#e2e8f0' }};
            border-left: 4px solid {{ $infoBoxBorder ?? '#667eea' }};
            padding: 20px;
            margin: 30px 0;
            border-radius: 0 8px 8px 0;
        }
        .info-box p {
            margin: 0;
            font-size: 14px;
            color: #4a5568;
        }
        .instructions {
            background: {{ $instructionsBg ?? '#fef3c7' }};
            border-left: 4px solid {{ $instructionsBorder ?? '#f59e0b' }};
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
        }
        .instructions h3 {
            color: {{ $instructionsColor ?? '#92400e' }};
            font-size: 16px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .instructions ul, .instructions ol {
            color: {{ $instructionsTextColor ?? '#78350f' }};
            padding-left: 20px;
            margin: 0;
        }
        .instructions li {
            margin-bottom: 8px;
        }
        .security-notice {
            background: #fef2f2;
            border-left: 4px solid #ef4444;
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
        }
        .security-notice h3 {
            color: #dc2626;
            font-size: 16px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .security-notice p {
            color: #991b1b;
            font-size: 14px;
            margin: 0;
        }
        .steps {
            background: #f7fafc;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .steps h4 {
            margin: 0 0 15px 0;
            color: #2d3748;
            font-size: 16px;
            font-weight: 600;
        }
        .steps ol {
            margin: 0;
            padding-left: 20px;
        }
        .steps li {
            margin-bottom: 8px;
            color: #4a5568;
        }
        .church-info {
            background: {{ $churchInfoBg ?? 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)' }};
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 14px;
        }
        .church-info strong {
            display: block;
            font-size: 16px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .footer {
            background: #f7fafc;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }
        .footer h3 {
            color: #374151;
            font-size: 18px;
            margin: 0 0 15px 0;
            font-weight: 600;
        }
        .footer p {
            margin: 5px 0;
            font-size: 14px;
            color: #718096;
        }
        .footer .copyright {
            color: #9ca3af;
            font-size: 12px;
            margin-top: 20px;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }
        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #e2e8f0, transparent);
            margin: 25px 0;
        }
        @media (max-width: 600px) {
            .email-container {
                margin: 10px;
                border-radius: 8px;
            }
            .content {
                padding: 25px 20px;
            }
            .otp-code {
                font-size: 36px;
                letter-spacing: 4px;
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header Section -->
        <div class="header">
            @if(isset($logoPath) && $logoPath)
                <img src="{{ Str::startsWith($logoPath, ['http://', 'https://', '//']) ? $logoPath : asset('storage/' . $logoPath) }}" alt="{{ $siteName }} Logo" class="logo">
            @else
                <img src="{{ asset('assets/images/logo.png') }}" alt="{{ $siteName }} Logo" class="logo">
            @endif
            <h1>{{ $headerTitle }}</h1>
            <p>{{ $headerSubtitle ?? $siteName }}</p>
        </div>

        <!-- Content Section -->
        <div class="content">
            <!-- Greeting -->
            <div class="greeting">
                {{ $greeting }}
            </div>

            <!-- Main Message -->
            <div class="message">
                {!! $mainMessage !!}
            </div>

            <!-- OTP Section -->
            <div class="otp-container">
                <div class="otp-label">{{ $otpLabel }}</div>
                <div class="otp-code">{{ $otp }}</div>
                <div class="otp-note">{{ $otpNote }}</div>
            </div>

            <!-- Instructions/Steps -->
            @if(isset($showSteps) && $showSteps)
                <div class="steps">
                    <h4>{{ $stepsTitle }}</h4>
                    <ol>
                        @foreach($steps as $step)
                            <li>{!! $step !!}</li>
                        @endforeach
                    </ol>
                </div>
            @endif

            @if(isset($showInstructions) && $showInstructions)
                <div class="instructions">
                    <h3>{{ $instructionsTitle }}</h3>
                    <ul>
                        @foreach($instructions as $instruction)
                            <li>{!! $instruction !!}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Info Boxes -->
            @if(isset($infoBoxes))
                @foreach($infoBoxes as $infoBox)
                    <div class="info-box">
                        <p>{!! $infoBox !!}</p>
                    </div>
                @endforeach
            @endif

            <!-- Security Notice -->
            @if(isset($showSecurityNotice) && $showSecurityNotice)
                <div class="security-notice">
                    <h3>🛡️ Pemberitahuan Keamanan</h3>
                    <p>{{ $securityNotice }}</p>
                </div>
            @endif

            <!-- Additional Content -->
            @if(isset($additionalContent))
                <div class="divider"></div>
                <div class="message">
                    {!! $additionalContent !!}
                </div>
            @endif
        </div>

        <!-- Church Info Section -->
        @if(isset($showChurchInfo) && $showChurchInfo)
            <div class="church-info">
                <strong>{{ $siteName }}</strong>
                {{ $tagline ?? '' }}
            </div>
        @endif

        <!-- Footer Section -->
        <div class="footer">
            @if(isset($showDetailedFooter) && $showDetailedFooter)
                <h3>{{ $siteName }}</h3>
                @if($webSetting && $webSetting->alamat)
                    <p>{{ $webSetting->alamat }}</p>
                @endif
                @if($webSetting && $webSetting->email)
                    <p>Email: {{ $webSetting->email }}</p>
                @endif
                @if($webSetting && $webSetting->no_telepon)
                    <p>Telepon: {{ $webSetting->no_telepon }}</p>
                @endif
            @else
                <p><strong>{{ $footerMessage ?? 'Tuhan memberkati!' }}</strong></p>
                <p>Tim {{ $siteName }}</p>
            @endif

            <div class="copyright">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. Semua hak dilindungi.</p>
                <p>Email ini dikirim secara otomatis, mohon jangan membalas.</p>
            </div>
        </div>
    </div>
</body>
</html>
