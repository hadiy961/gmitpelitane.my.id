@extends('emails.layouts.main')

@section('title')
    @php
        $titles = [
            'pendaftaran' => 'Pendaftaran Baptisan Kudus Berhasil',
            'menunggu' => 'Status Pendaftaran Baptisan - Menunggu',
            'disetujui' => 'Pendaftaran Baptisan Disetujui',
            'ditolak' => 'Pendaftaran Baptisan Ditolak',
            'jadwal_ulang' => 'Perubahan Jadwal Baptisan',
            'jadwal_diubah' => 'Perubahan Jadwal Baptisan',
            'selesai' => 'Baptisan Selesai',
            'reminder' => 'Pengingat Baptisan'
        ];
    @endphp
    {{ $titles[$type] ?? 'Notifikasi Baptisan Kudus' }} - GMIT Pelita Ne'e
@endsection

@section('content')
    @php
        $messages = [
            'pendaftaran' => [
                'greeting' => 'Halo ' . $baptisan->nama_lengkap . ',',
                'main_message' => 'Pendaftaran baptisan kudus Anda telah berhasil diajukan dan sedang menunggu persetujuan dari admin.',
                'additional_info' => 'Kami akan menghubungi Anda segera setelah pendaftaran diproses.',
                'status' => 'pending'
            ],
            'menunggu' => [
                'greeting' => 'Halo ' . $baptisan->nama_lengkap . ',',
                'main_message' => 'Status pendaftaran baptisan kudus Anda telah diubah menjadi menunggu persetujuan.',
                'additional_info' => 'Silakan tunggu konfirmasi lebih lanjut dari admin gereja.',
                'status' => 'pending'
            ],
            'disetujui' => [
                'greeting' => 'Selamat ' . $baptisan->nama_lengkap . '!',
                'main_message' => 'Pendaftaran baptisan kudus Anda telah disetujui.',
                'additional_info' => 'Silakan persiapkan diri Anda untuk mengikuti upacara baptisan kudus.',
                'status' => 'disetujui'
            ],
            'ditolak' => [
                'greeting' => 'Halo ' . $baptisan->nama_lengkap . ',',
                'main_message' => 'Mohon maaf, pendaftaran baptisan kudus Anda tidak dapat disetujui.',
                'additional_info' => 'Silakan hubungi admin gereja untuk informasi lebih lanjut.',
                'status' => 'ditolak'
            ],
            'jadwal_ulang' => [
                'greeting' => 'Halo ' . $baptisan->nama_lengkap . ',',
                'main_message' => 'Jadwal baptisan kudus Anda telah diubah.',
                'additional_info' => 'Mohon catat jadwal baru dan persiapkan diri Anda.',
                'status' => 'jadwal_diubah'
            ],
            'jadwal_diubah' => [
                'greeting' => 'Halo ' . $baptisan->nama_lengkap . ',',
                'main_message' => 'Jadwal baptisan kudus Anda telah diubah.',
                'additional_info' => 'Mohon catat jadwal baru dan persiapkan diri Anda.',
                'status' => 'jadwal_diubah'
            ],
            'selesai' => [
                'greeting' => 'Selamat ' . $baptisan->nama_lengkap . '!',
                'main_message' => 'Baptisan kudus Anda telah selesai dilaksanakan.',
                'additional_info' => 'Selamat menjadi bagian dari keluarga besar GMIT Pelita Ne\'e. Tuhan memberkati!',
                'status' => 'selesai'
            ],
            'reminder' => [
                'greeting' => 'Halo ' . $baptisan->nama_lengkap . ',',
                'main_message' => 'Ini adalah pengingat bahwa baptisan kudus Anda akan dilaksanakan dalam 3 hari.',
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

    <!-- Info Box dengan Detail Baptisan -->
    @include('emails.partials.info-box', [
        'title' => 'Detail Pendaftaran',
        'data' => [
            'Nama Lengkap' => $baptisan->nama_lengkap,
            'Tempat, Tanggal Lahir' => $baptisan->tempat_lahir . ', ' . \Carbon\Carbon::parse($baptisan->tanggal_lahir)->format('d F Y'),
            'Jenis Kelamin' => $baptisan->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            'Nama Orang Tua' => $baptisan->nama_orang_tua,
            'Saksi Baptisan' => $baptisan->nama_saksi,
            'No. HP' => $baptisan->no_hp ?: '-',
            'Tanggal Daftar' => \Carbon\Carbon::parse($baptisan->created_at)->format('d F Y')
        ]
    ])

    <!-- Informasi Jadwal jika ada -->
    @if($baptisan->tanggal_baptisan)
        @include('emails.partials.info-box', [
            'title' => 'Jadwal Baptisan',
            'data' => [
                'Tanggal Baptisan' => \Carbon\Carbon::parse($baptisan->tanggal_baptisan)->format('d F Y'),
                'Hari' => \Carbon\Carbon::parse($baptisan->tanggal_baptisan)->locale('id')->translatedFormat('l')
            ]
        ])
    @endif

    <!-- Catatan Admin jika ada -->
    @if($baptisan->catatan_admin && in_array($type, ['disetujui', 'ditolak', 'jadwal_ulang', 'jadwal_diubah']))
        <div class="alert alert-info">
            <strong>Catatan dari Admin:</strong><br>
            {{ $baptisan->catatan_admin }}
        </div>
    @endif

    <!-- Action Button -->
    @include('emails.partials.button', [
        'url' => route('publik.my-baptisan'),
        'text' => $type == 'pendaftaran' ? 'Lihat Status Pendaftaran' : 'Lihat Detail Baptisan'
    ])

    <!-- Tips berdasarkan status -->
    @if($type == 'disetujui')
        <div class="alert alert-success">
            <strong>💡 Tips Persiapan Baptisan:</strong><br>
            • Berpuasa dan berdoa sebelum hari baptisan<br>
            • Siapkan pakaian putih yang sopan<br>
            • Datang 30 menit sebelum acara dimulai<br>
            • Bawa handuk dan pakaian ganti
        </div>
    @elseif($type == 'reminder')
        <div class="alert alert-warning">
            <strong>⏰ Pengingat Penting:</strong><br>
            • Jangan lupa hadir tepat waktu<br>
            • Bawa semua dokumen yang diperlukan<br>
            • Hubungi admin jika ada kendala<br>
            • Pastikan kondisi kesehatan prima
        </div>
    @elseif($type == 'selesai')
        <div class="alert alert-success">
            <strong>🎉 Selamat!</strong><br>
            Anda telah resmi menjadi anggota GMIT Pelita Ne'e. Semoga perjalanan iman Anda semakin bertumbuh dan diberkati Tuhan.
        </div>
    @endif

@endsection
