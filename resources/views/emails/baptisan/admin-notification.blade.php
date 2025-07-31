@extends('emails.layouts.main')

@section('title')
    @php
        $titles = [
            'pendaftaran' => 'Pendaftaran Baptisan Kudus Baru',
            'menunggu' => 'Status Pendaftaran Baptisan - Menunggu',
            'disetujui' => 'Pendaftaran Baptisan Disetujui',
            'ditolak' => 'Pendaftaran Baptisan Ditolak',
            'jadwal_ulang' => 'Perubahan Jadwal Baptisan',
            'jadwal_diubah' => 'Perubahan Jadwal Baptisan',
            'selesai' => 'Baptisan Selesai',
            'reminder' => 'Pengingat Baptisan'
        ];
    @endphp
    {{ $titles[$type] ?? 'Notifikasi Baptisan Kudus' }} - GMIT Pelita Ne'e (Admin)
@endsection

@section('content')
    @php
        $messages = [
            'pendaftaran' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Ada pendaftaran baptisan kudus baru yang memerlukan persetujuan Anda.',
                'additional_info' => 'Silakan tinjau dan proses pendaftaran ini sesegera mungkin.',
                'status' => 'pending'
            ],
            'disetujui' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Pendaftaran baptisan kudus telah berhasil disetujui.',
                'additional_info' => 'Silakan lakukan persiapan untuk pelaksanaan baptisan.',
                'status' => 'disetujui'
            ],
            'ditolak' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Pendaftaran baptisan kudus telah ditolak.',
                'additional_info' => 'Alasan penolakan telah diberitahukan kepada pendaftar.',
                'status' => 'ditolak'
            ],
            'selesai' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Baptisan kudus telah berhasil dilaksanakan dan diselesaikan.',
                'additional_info' => 'Data baptisan telah diperbarui dan calon baptis telah resmi menjadi anggota jemaat.',
                'status' => 'selesai'
            ],
            'jadwal_ulang' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Jadwal baptisan kudus telah diubah.',
                'additional_info' => 'Pendaftar telah diberitahu tentang perubahan jadwal ini.',
                'status' => 'jadwal_diubah'
            ],
            'jadwal_diubah' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Jadwal baptisan kudus telah diubah.',
                'additional_info' => 'Pendaftar telah diberitahu tentang perubahan jadwal ini.',
                'status' => 'jadwal_diubah'
            ],
            'menunggu' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Status pendaftaran baptisan kudus telah diubah menjadi menunggu persetujuan.',
                'additional_info' => 'Silakan tinjau kembali pendaftaran ini.',
                'status' => 'pending'
            ]
        ];

        $currentMessage = $messages[$type] ?? $messages['pendaftaran'];
    @endphp

    <!-- Greeting -->
    <div class="greeting-section">
        <h2>{{ $currentMessage['greeting'] }}</h2>
    </div>

    <!-- Status Badge -->
    @include('emails.partials.status-badge', ['status' => $currentMessage['status']])

    <!-- Main Message -->
    <div class="main-message">
        <p class="lead">{{ $currentMessage['main_message'] }}</p>
        <p>{{ $currentMessage['additional_info'] }}</p>
    </div>

    <!-- Info Box dengan Detail Pendaftaran -->
    @include('emails.partials.info-box', [
        'title' => 'Detail Pendaftaran Baptisan Kudus',
        'data' => [
            'Nama Lengkap' => $baptisan->nama_lengkap,
            'Tempat, Tanggal Lahir' => $baptisan->tempat_lahir . ', ' . \Carbon\Carbon::parse($baptisan->tanggal_lahir)->format('d F Y'),
            'Jenis Kelamin' => $baptisan->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            'Nama Orang Tua' => $baptisan->nama_orang_tua,
            'Nama Saksi' => $baptisan->nama_saksi,
            'No. HP' => $baptisan->no_hp ?? '-',
            'Status' => ucfirst($baptisan->status),
            'Tanggal Pendaftaran' => \Carbon\Carbon::parse($baptisan->created_at)->format('d F Y H:i')
        ]
    ])

    @if($baptisan->tanggal_baptisan)
        @include('emails.partials.info-box', [
            'title' => 'Jadwal Baptisan',
            'data' => [
                'Tanggal Baptisan' => \Carbon\Carbon::parse($baptisan->tanggal_baptisan)->format('d F Y H:i')
            ]
        ])
    @endif

    @if($baptisan->catatan_admin)
        @include('emails.partials.info-box', [
            'title' => 'Catatan Admin',
            'content' => $baptisan->catatan_admin
        ])
    @endif

    <!-- Action Button -->
    @include('emails.partials.button', [
        'url' => url('/dashboard/pendaftaran/baptisan-kudus/' . $baptisan->id),
        'text' => 'Kelola Pendaftaran',
        'color' => 'primary'
    ])

    <!-- Closing Message -->
    <div class="closing-message">
        <p>Terima kasih atas perhatian dan pelayanan Anda dalam mengelola pendaftaran baptisan kudus di GMIT Pelita Ne'e.</p>

        <div class="signature">
            <p><strong>Sistem Manajemen GMIT Pelita Ne'e</strong></p>
            <p><em>Melayani Dengan Kasih dan Kebenaran</em></p>
        </div>
    </div>
@endsection
