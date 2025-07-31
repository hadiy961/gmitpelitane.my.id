@extends('emails.layouts.main')

@section('title')
    @php
        $titles = [
            'pendaftaran' => 'Pendaftaran Pernikahan Berhasil',
            'menunggu' => 'Status Pendaftaran Pernikahan - Menunggu',
            'disetujui' => 'Pendaftaran Pernikahan Disetujui',
            'ditolak' => 'Pendaftaran Pernikahan Ditolak',
            'jadwal_ulang' => 'Perubahan Jadwal Pernikahan',
            'jadwal_diubah' => 'Perubahan Jadwal Pernikahan',
            'selesai' => 'Pernikahan Selesai',
            'reminder' => 'Pengingat Pernikahan'
        ];
    @endphp
    {{ $titles[$type] ?? 'Notifikasi Pernikahan' }} - GMIT Pelita Ne'e
@endsection

@section('content')
    @php
        // Tentukan nama yang akan ditampilkan berdasarkan recipient type
        $nama_tampil = '';
        if (isset($recipientType)) {
            if ($recipientType === 'mempelai_pria') {
                $nama_tampil = $pernikahan->nama_laki_laki;
            } elseif ($recipientType === 'mempelai_wanita') {
                $nama_tampil = $pernikahan->nama_perempuan;
            } else {
                $nama_tampil = $pernikahan->nama_laki_laki . ' & ' . $pernikahan->nama_perempuan;
            }
        } else {
            $nama_tampil = $pernikahan->nama_laki_laki . ' & ' . $pernikahan->nama_perempuan;
        }

        $messages = [
            'pendaftaran' => [
                'greeting' => 'Halo ' . $nama_tampil . ',',
                'main_message' => 'Pendaftaran pernikahan Anda telah berhasil diajukan dan sedang menunggu persetujuan dari admin.',
                'additional_info' => 'Kami akan menghubungi Anda segera setelah pendaftaran diproses.',
                'status' => 'pending'
            ],
            'menunggu' => [
                'greeting' => 'Halo ' . $nama_tampil . ',',
                'main_message' => 'Status pendaftaran pernikahan Anda telah diubah menjadi menunggu persetujuan.',
                'additional_info' => 'Silakan tunggu konfirmasi lebih lanjut dari admin gereja.',
                'status' => 'pending'
            ],
            'disetujui' => [
                'greeting' => 'Selamat ' . $nama_tampil . '!',
                'main_message' => 'Pendaftaran pernikahan Anda telah disetujui.',
                'additional_info' => 'Silakan persiapkan diri Anda untuk mengikuti upacara pernikahan kudus.',
                'status' => 'disetujui'
            ],
            'ditolak' => [
                'greeting' => 'Halo ' . $nama_tampil . ',',
                'main_message' => 'Mohon maaf, pendaftaran pernikahan Anda tidak dapat disetujui.',
                'additional_info' => 'Silakan hubungi admin gereja untuk informasi lebih lanjut.',
                'status' => 'ditolak'
            ],
            'jadwal_ulang' => [
                'greeting' => 'Halo ' . $nama_tampil . ',',
                'main_message' => 'Jadwal pernikahan Anda telah diubah.',
                'additional_info' => 'Mohon catat jadwal baru dan persiapkan diri Anda.',
                'status' => 'jadwal_diubah'
            ],
            'jadwal_diubah' => [
                'greeting' => 'Halo ' . $nama_tampil . ',',
                'main_message' => 'Jadwal pernikahan Anda telah diubah.',
                'additional_info' => 'Mohon catat jadwal baru dan persiapkan diri Anda.',
                'status' => 'jadwal_diubah'
            ],
            'selesai' => [
                'greeting' => 'Selamat ' . $nama_tampil . '!',
                'main_message' => 'Pernikahan Anda telah selesai dilaksanakan.',
                'additional_info' => 'Selamat menempuh hidup baru sebagai pasangan suami istri. Tuhan memberkati rumah tangga Anda!',
                'status' => 'selesai'
            ],
            'reminder' => [
                'greeting' => 'Halo ' . $nama_tampil . ',',
                'main_message' => 'Ini adalah pengingat bahwa pernikahan Anda akan dilaksanakan dalam 3 hari.',
                'additional_info' => 'Pastikan Anda sudah mempersiapkan segala sesuatunya.',
                'status' => 'reminder'
            ]
        ];

        $currentMessage = $messages[$type] ?? $messages['pendaftaran'];
    @endphp

    <!-- Greeting -->
    <h2 class="email-greeting">{{ $currentMessage['greeting'] }}</h2>

    <!-- Status Badge -->
    @include('emails.partials.status-badge', ['status' => $currentMessage['status']])

    <!-- Main Message -->
    <p class="email-message">{{ $currentMessage['main_message'] }}</p>

    @if($currentMessage['additional_info'])
        <p class="email-message">{{ $currentMessage['additional_info'] }}</p>
    @endif

    <!-- Info Box dengan Detail Pernikahan -->
    @include('emails.partials.info-box', [
        'title' => 'Detail Pendaftaran Anda',
        'data' => [
            'Mempelai Pria' => $pernikahan->nama_laki_laki,
            'Mempelai Wanita' => $pernikahan->nama_perempuan,
            'Penanggung Jawab' => $pernikahan->nama_penanggung_jawab,
            'No. HP Koordinator' => $pernikahan->no_hp ?: '-',
            'Tanggal Daftar' => \Carbon\Carbon::parse($pernikahan->created_at)->format('d F Y')
        ]
    ])

    <!-- Informasi Kontak (hanya untuk mempelai yang relevan) -->
    @if(isset($recipientType) && ($recipientType === 'mempelai_pria' || $recipientType === 'mempelai_wanita'))
        @php
            $contactData = [];
            if ($recipientType === 'mempelai_pria') {
                $contactData = [
                    'Email Anda' => $pernikahan->email_laki_laki ?: '-',
                    'HP Anda' => $pernikahan->no_hp_laki_laki ?: '-',
                    'Email Pasangan' => $pernikahan->email_perempuan ?: '-',
                    'HP Pasangan' => $pernikahan->no_hp_perempuan ?: '-'
                ];
            } elseif ($recipientType === 'mempelai_wanita') {
                $contactData = [
                    'Email Anda' => $pernikahan->email_perempuan ?: '-',
                    'HP Anda' => $pernikahan->no_hp_perempuan ?: '-',
                    'Email Pasangan' => $pernikahan->email_laki_laki ?: '-',
                    'HP Pasangan' => $pernikahan->no_hp_laki_laki ?: '-'
                ];
            }
        @endphp

        @if(array_filter($contactData))
            @include('emails.partials.info-box', [
                'title' => 'Informasi Kontak',
                'data' => array_filter($contactData)
            ])
        @endif
    @endif

    <!-- Informasi Jadwal jika ada -->
    @if($pernikahan->tanggal_pernikahan)
        @include('emails.partials.info-box', [
            'title' => 'Jadwal Pernikahan',
            'data' => [
                'Tanggal Pernikahan' => \Carbon\Carbon::parse($pernikahan->tanggal_pernikahan)->format('d F Y'),
                'Hari' => \Carbon\Carbon::parse($pernikahan->tanggal_pernikahan)->locale('id')->translatedFormat('l'),
                'Tempat' => $pernikahan->tempat_pernikahan ?: '-'
            ]
        ])
    @endif

    <!-- Informasi Sidi (hanya untuk mempelai yang relevan) -->
    @if(isset($recipientType) && ($recipientType === 'mempelai_pria' || $recipientType === 'mempelai_wanita'))
        @php
            $sidiData = [];
            if ($recipientType === 'mempelai_pria') {
                $sidiData = [
                    'Tempat Sidi Anda' => $pernikahan->tempat_sidi_laki_laki,
                    'Tanggal Sidi Anda' => \Carbon\Carbon::parse($pernikahan->tanggal_sidi_laki_laki)->format('d F Y')
                ];
            } elseif ($recipientType === 'mempelai_wanita') {
                $sidiData = [
                    'Tempat Sidi Anda' => $pernikahan->tempat_sidi_perempuan,
                    'Tanggal Sidi Anda' => \Carbon\Carbon::parse($pernikahan->tanggal_sidi_perempuan)->format('d F Y')
                ];
            }
        @endphp

        @include('emails.partials.info-box', [
            'title' => 'Riwayat Sidi Anda',
            'data' => $sidiData
        ])
    @else
        <!-- Untuk non-spesifik mempelai, tampilkan keduanya -->
        @include('emails.partials.info-box', [
            'title' => 'Riwayat Sidi',
            'data' => [
                'Tempat Sidi (Pria)' => $pernikahan->tempat_sidi_laki_laki,
                'Tanggal Sidi (Pria)' => \Carbon\Carbon::parse($pernikahan->tanggal_sidi_laki_laki)->format('d F Y'),
                'Tempat Sidi (Wanita)' => $pernikahan->tempat_sidi_perempuan,
                'Tanggal Sidi (Wanita)' => \Carbon\Carbon::parse($pernikahan->tanggal_sidi_perempuan)->format('d F Y')
            ]
        ])
    @endif

    <!-- Catatan Admin jika ada -->
    @if($pernikahan->catatan_admin && in_array($type, ['disetujui', 'ditolak', 'jadwal_ulang', 'jadwal_diubah']))
        <div class="alert alert-info">
            <strong>Catatan dari Admin:</strong><br>
            {{ $pernikahan->catatan_admin }}
        </div>
    @endif

    <!-- Action Button -->
    @include('emails.partials.button', [
        'url' => route('publik.my-pernikahan'),
        'text' => $type == 'pendaftaran' ? 'Lihat Status Pendaftaran' : 'Lihat Detail Pernikahan'
    ])

    <!-- Tips berdasarkan status -->
    @if($type == 'disetujui')
        <div class="alert alert-success">
            <strong>💡 Tips Persiapan Pernikahan:</strong><br>
            • Berpuasa dan berdoa bersama sebelum hari pernikahan<br>
            • Siapkan pakaian yang sopan dan sesuai untuk upacara gereja<br>
            • Datang 30 menit sebelum acara dimulai<br>
            • Siapkan cincin dan dokumen yang diperlukan<br>
            • Pastikan kedua keluarga sudah koordinasi dengan baik
        </div>
    @elseif($type == 'reminder')
        <div class="alert alert-warning">
            <strong>⏰ Pengingat Penting:</strong><br>
            • Jangan lupa hadir tepat waktu<br>
            • Bawa semua dokumen yang diperlukan<br>
            • Hubungi admin jika ada kendala<br>
            • Pastikan kondisi kesehatan prima<br>
            • Koordinasi final dengan keluarga dan tamu
        </div>
    @elseif($type == 'selesai')
        <div class="alert alert-success">
            <strong>🎉 Selamat!</strong><br>
            Anda telah resmi menjadi pasangan suami istri yang diberkati di hadapan Tuhan. Semoga rumah tangga Anda selalu harmonis dan diberkati berlimpah.
        </div>
    @endif

@endsection
