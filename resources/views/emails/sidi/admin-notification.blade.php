@extends('emails.layouts.main')

@section('title')
    @php
        $titles = [
            'pendaftaran' => 'Pendaftaran Peneguhan Sidi Baru',
            'menunggu' => 'Status Pendaftaran Sidi - Menunggu',
            'disetujui' => 'Pendaftaran Sidi Disetujui',
            'ditolak' => 'Pendaftaran Sidi Ditolak',
            'jadwal_ulang' => 'Perubahan Jadwal Sidi',
            'jadwal_diubah' => 'Perubahan Jadwal Sidi',
            'selesai' => 'Peneguhan Sidi Selesai',
            'reminder' => 'Pengingat Peneguhan Sidi'
        ];
    @endphp
    {{ $titles[$type] ?? 'Notifikasi Peneguhan Sidi' }} - GMIT Pelita Ne'e (Admin)
@endsection

@section('content')
    @php
        $messages = [
            'pendaftaran' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Ada pendaftaran peneguhan sidi baru yang memerlukan persetujuan Anda.',
                'additional_info' => 'Silakan tinjau dan proses pendaftaran ini sesegera mungkin.',
                'status' => 'pending'
            ],
            'disetujui' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Pendaftaran peneguhan sidi telah berhasil disetujui.',
                'additional_info' => 'Silakan lakukan persiapan untuk pelaksanaan peneguhan sidi.',
                'status' => 'disetujui'
            ],
            'ditolak' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Pendaftaran peneguhan sidi telah ditolak.',
                'additional_info' => 'Alasan penolakan telah diberitahukan kepada pendaftar.',
                'status' => 'ditolak'
            ],
            'selesai' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Peneguhan sidi telah berhasil dilaksanakan dan diselesaikan.',
                'additional_info' => 'Data peneguhan sidi telah diperbarui dan calon sidi telah resmi menjadi anggota jemaat.',
                'status' => 'selesai'
            ],
            'jadwal_ulang' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Jadwal peneguhan sidi telah diubah.',
                'additional_info' => 'Pendaftar telah diberitahu tentang perubahan jadwal ini.',
                'status' => 'jadwal_diubah'
            ],
            'jadwal_diubah' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Jadwal peneguhan sidi telah diubah.',
                'additional_info' => 'Pendaftar telah diberitahu tentang perubahan jadwal ini.',
                'status' => 'jadwal_diubah'
            ],
            'menunggu' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Status pendaftaran peneguhan sidi telah diubah menjadi menunggu persetujuan.',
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
        'title' => 'Detail Pendaftaran Peneguhan Sidi',
        'data' => [
            'Nama Lengkap' => $sidi->nama_lengkap,
            'Tempat, Tanggal Lahir' => $sidi->tempat_lahir . ', ' . \Carbon\Carbon::parse($sidi->tanggal_lahir)->format('d F Y'),
            'Jenis Kelamin' => $sidi->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            'Nama Ayah' => $sidi->nama_ayah ?? '-',
            'Nama Ibu' => $sidi->nama_ibu ?? '-',
            'Tempat Baptis' => $sidi->tempat_baptis ?? '-',
            'Tanggal Baptis' => $sidi->tanggal_baptis ? \Carbon\Carbon::parse($sidi->tanggal_baptis)->format('d F Y') : '-',
            'No. HP' => $sidi->no_hp ?? '-',
            'Status' => ucfirst($sidi->status_approval),
            'Tanggal Pendaftaran' => \Carbon\Carbon::parse($sidi->created_at)->format('d F Y H:i')
        ]
    ])

    @if($sidi->tanggal_sidi)
        @include('emails.partials.info-box', [
            'title' => 'Jadwal Peneguhan Sidi',
            'data' => [
                'Tanggal Sidi' => \Carbon\Carbon::parse($sidi->tanggal_sidi)->format('d F Y H:i')
            ]
        ])
    @endif

    @if($sidi->catatan_admin)
        @include('emails.partials.info-box', [
            'title' => 'Catatan Admin',
            'content' => $sidi->catatan_admin
        ])
    @endif

    <!-- Action Button -->
    @include('emails.partials.button', [
        'url' => url('/dashboard/pendaftaran/sidi/' . $sidi->id),
        'text' => 'Kelola Pendaftaran',
        'color' => 'primary'
    ])

    <!-- Closing Message -->
    <div class="closing-message">
        <p>Terima kasih atas perhatian dan pelayanan Anda dalam mengelola pendaftaran peneguhan sidi di GMIT Pelita Ne'e.</p>

        <div class="signature">
            <p><strong>Sistem Manajemen GMIT Pelita Ne'e</strong></p>
            <p><em>Melayani Dengan Kasih dan Kebenaran</em></p>
        </div>
    </div>
@endsection
