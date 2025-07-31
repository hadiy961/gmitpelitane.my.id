@extends('emails.layouts.main')

@section('title')
    @php
        $titles = [
            'pendaftaran' => 'Pendaftaran Pernikahan Baru',
            'menunggu' => 'Status Pernikahan - Menunggu',
            'disetujui' => 'Pernikahan Disetujui',
            'ditolak' => 'Pernikahan Ditolak',
            'jadwal_ulang' => 'Jadwal Pernikahan Diubah',
            'jadwal_diubah' => 'Jadwal Pernikahan Diubah',
            'selesai' => 'Pernikahan Selesai',
            'reminder' => 'Reminder Pernikahan'
        ];
    @endphp
    {{ $titles[$type] ?? 'Notifikasi Admin Pernikahan' }} - GMIT Pelita Ne'e
@endsection

@section('content')
    @php
        $messages = [
            'pendaftaran' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Ada pendaftaran pernikahan baru yang memerlukan persetujuan Anda.',
                'additional_info' => 'Silakan review dan proses pendaftaran ini melalui dashboard admin.',
                'status' => 'pending'
            ],
            'menunggu' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Status pendaftaran pernikahan telah diubah menjadi menunggu.',
                'additional_info' => 'Silakan review kembali data pendaftaran.',
                'status' => 'pending'
            ],
            'disetujui' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Pendaftaran pernikahan telah berhasil disetujui.',
                'additional_info' => 'Jadwal pernikahan telah ditetapkan dan notifikasi telah dikirim ke mempelai.',
                'status' => 'disetujui'
            ],
            'ditolak' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Pendaftaran pernikahan telah ditolak.',
                'additional_info' => 'Notifikasi penolakan telah dikirim ke mempelai.',
                'status' => 'ditolak'
            ],
            'jadwal_ulang' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Jadwal pernikahan telah berhasil diubah.',
                'additional_info' => 'Notifikasi perubahan jadwal telah dikirim ke mempelai.',
                'status' => 'jadwal_diubah'
            ],
            'jadwal_diubah' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Jadwal pernikahan telah berhasil diubah.',
                'additional_info' => 'Notifikasi perubahan jadwal telah dikirim ke mempelai.',
                'status' => 'jadwal_diubah'
            ],
            'selesai' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Pernikahan telah selesai dilaksanakan.',
                'additional_info' => 'Status pernikahan telah diupdate dan sertifikat dapat dicetak.',
                'status' => 'selesai'
            ],
            'reminder' => [
                'greeting' => 'Halo Admin,',
                'main_message' => 'Pengingat: Pernikahan akan dilaksanakan dalam 3 hari.',
                'additional_info' => 'Pastikan semua persiapan sudah lengkap.',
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
        'title' => 'Detail Pasangan',
        'data' => [
            'Mempelai Pria' => $pernikahan->nama_laki_laki,
            'TTL (Pria)' => $pernikahan->tempat_lahir_laki_laki . ', ' . \Carbon\Carbon::parse($pernikahan->tanggal_lahir_laki_laki)->format('d F Y'),
            'Sidi (Pria)' => $pernikahan->tempat_sidi_laki_laki . ', ' . \Carbon\Carbon::parse($pernikahan->tanggal_sidi_laki_laki)->format('d F Y'),
            'Mempelai Wanita' => $pernikahan->nama_perempuan,
            'TTL (Wanita)' => $pernikahan->tempat_lahir_perempuan . ', ' . \Carbon\Carbon::parse($pernikahan->tanggal_lahir_perempuan)->format('d F Y'),
            'Sidi (Wanita)' => $pernikahan->tempat_sidi_perempuan . ', ' . \Carbon\Carbon::parse($pernikahan->tanggal_sidi_perempuan)->format('d F Y'),
        ]
    ])

    <!-- Info Box Administrasi -->
    @include('emails.partials.info-box', [
        'title' => 'Informasi Administrasi',
        'data' => [
            'Penanggung Jawab' => $pernikahan->nama_penanggung_jawab,
            'No. HP Koordinator' => $pernikahan->no_hp ?: '-',
            'Alamat' => $pernikahan->alamat,
            'Tanggal Daftar' => \Carbon\Carbon::parse($pernikahan->created_at)->format('d F Y H:i'),
            'Pendaftar' => $pernikahan->user ? $pernikahan->user->name . ' (' . $pernikahan->user->email . ')' : '-'
        ]
    ])

    <!-- Informasi Kontak Mempelai -->
    @if($pernikahan->email_laki_laki || $pernikahan->email_perempuan)
        @include('emails.partials.info-box', [
            'title' => 'Kontak Mempelai',
            'data' => array_filter([
                'Email Mempelai Pria' => $pernikahan->email_laki_laki ?: '-',
                'HP Mempelai Pria' => $pernikahan->no_hp_laki_laki ?: '-',
                'Email Mempelai Wanita' => $pernikahan->email_perempuan ?: '-',
                'HP Mempelai Wanita' => $pernikahan->no_hp_perempuan ?: '-'
            ])
        ])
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

    <!-- Catatan Admin jika ada -->
    @if($pernikahan->catatan_admin)
        <div class="alert alert-info">
            <strong>Catatan Admin:</strong><br>
            {{ $pernikahan->catatan_admin }}
        </div>
    @endif

    <!-- Action Button -->
    @include('emails.partials.button', [
        'url' => route('dashboard.pernikahan.show', $pernikahan->id),
        'text' => $type == 'pendaftaran' ? 'Review Pendaftaran' : 'Lihat Detail Pernikahan'
    ])

    <!-- Admin Actions berdasarkan status -->
    @if($type == 'pendaftaran')
        <div class="alert alert-warning">
            <strong>📋 Action Required:</strong><br>
            • Review kelengkapan dokumen pendaftaran<br>
            • Verifikasi data mempelai dan riwayat sidi<br>
            • Tentukan jadwal pernikahan yang tersedia<br>
            • Approve atau tolak pendaftaran melalui dashboard
        </div>
    @elseif($type == 'reminder')
        <div class="alert alert-info">
            <strong>📅 Checklist Persiapan:</strong><br>
            • Konfirmasi kehadiran pendeta<br>
            • Pastikan ruang gereja siap<br>
            • Cek kelengkapan administrasi<br>
            • Koordinasi dengan keluarga mempelai
        </div>
    @elseif($type == 'selesai')
        <div class="alert alert-success">
            <strong>✅ Post-Wedding Tasks:</strong><br>
            • Cetak sertifikat pernikahan<br>
            • Update data jemaat<br>
            • Arsipkan dokumen pernikahan<br>
            • Follow up pastoral care untuk pasangan baru
        </div>
    @endif

@endsection
