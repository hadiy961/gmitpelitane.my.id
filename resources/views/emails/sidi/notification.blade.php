@extends('emails.layouts.main')

@section('title')
    @php
        $titles = [
            'pendaftaran' => 'Pendaftaran Peneguhan Sidi Berhasil',
            'menunggu' => 'Status Pendaftaran Sidi - Menunggu',
            'disetujui' => 'Pendaftaran Sidi Disetujui',
            'ditolak' => 'Pendaftaran Sidi Ditolak',
            'jadwal_ulang' => 'Perubahan Jadwal Sidi',
            'jadwal_diubah' => 'Perubahan Jadwal Sidi',
            'selesai' => 'Peneguhan Sidi Selesai',
            'reminder' => 'Pengingat Peneguhan Sidi'
        ];
    @endphp
    {{ $titles[$type] ?? 'Notifikasi Peneguhan Sidi' }} - GMIT Pelita Ne'e
@endsection

@section('content')
    @php
        $messages = [
            'pendaftaran' => [
                'greeting' => 'Halo ' . $sidi->nama_lengkap . ',',
                'main_message' => 'Pendaftaran peneguhan sidi Anda telah berhasil diajukan dan sedang menunggu persetujuan dari admin.',
                'additional_info' => 'Kami akan menghubungi Anda segera setelah pendaftaran diproses.',
                'status' => 'pending'
            ],
            'menunggu' => [
                'greeting' => 'Halo ' . $sidi->nama_lengkap . ',',
                'main_message' => 'Status pendaftaran peneguhan sidi Anda telah diubah menjadi menunggu persetujuan.',
                'additional_info' => 'Silakan tunggu konfirmasi lebih lanjut dari admin gereja.',
                'status' => 'pending'
            ],
            'disetujui' => [
                'greeting' => 'Selamat ' . $sidi->nama_lengkap . '!',
                'main_message' => 'Pendaftaran peneguhan sidi Anda telah disetujui.',
                'additional_info' => 'Silakan persiapkan diri Anda untuk mengikuti upacara peneguhan sidi.',
                'status' => 'disetujui'
            ],
            'ditolak' => [
                'greeting' => 'Halo ' . $sidi->nama_lengkap . ',',
                'main_message' => 'Mohon maaf, pendaftaran peneguhan sidi Anda tidak dapat disetujui.',
                'additional_info' => 'Silakan hubungi admin gereja untuk informasi lebih lanjut.',
                'status' => 'ditolak'
            ],
            'jadwal_ulang' => [
                'greeting' => 'Halo ' . $sidi->nama_lengkap . ',',
                'main_message' => 'Jadwal peneguhan sidi Anda telah diubah.',
                'additional_info' => 'Mohon catat jadwal baru dan persiapkan diri Anda.',
                'status' => 'jadwal_diubah'
            ],
            'jadwal_diubah' => [
                'greeting' => 'Halo ' . $sidi->nama_lengkap . ',',
                'main_message' => 'Jadwal peneguhan sidi Anda telah diubah.',
                'additional_info' => 'Mohon catat jadwal baru dan persiapkan diri Anda.',
                'status' => 'jadwal_diubah'
            ],
            'selesai' => [
                'greeting' => 'Selamat ' . $sidi->nama_lengkap . '!',
                'main_message' => 'Peneguhan sidi Anda telah selesai dilaksanakan.',
                'additional_info' => 'Selamat menjadi bagian dari keluarga besar GMIT Pelita Ne\'e. Tuhan memberkati!',
                'status' => 'selesai'
            ],
            'reminder' => [
                'greeting' => 'Halo ' . $sidi->nama_lengkap . ',',
                'main_message' => 'Ini adalah pengingat bahwa peneguhan sidi Anda akan dilaksanakan dalam 3 hari.',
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
    <div class="main-message">
        <p class="lead">{{ $currentMessage['main_message'] }}</p>
        <p>{{ $currentMessage['additional_info'] }}</p>
    </div>

    <!-- Detail Pendaftaran -->
    @include('emails.partials.info-box', [
        'title' => 'Detail Pendaftaran Anda',
        'data' => [
            'Nama Lengkap' => $sidi->nama_lengkap,
            'Tempat, Tanggal Lahir' => $sidi->tempat_lahir . ', ' . \Carbon\Carbon::parse($sidi->tanggal_lahir)->format('d F Y'),
            'Jenis Kelamin' => $sidi->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            'Nama Ayah' => $sidi->nama_ayah ?? '-',
            'Nama Ibu' => $sidi->nama_ibu ?? '-',
            'Tempat Baptis' => $sidi->tempat_baptis ?? '-',
            'Tanggal Baptis' => $sidi->tanggal_baptis ? \Carbon\Carbon::parse($sidi->tanggal_baptis)->format('d F Y') : '-',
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
            'title' => 'Pesan dari Admin',
            'content' => $sidi->catatan_admin
        ])
    @endif

    <!-- Important Note -->
    @if($type === 'disetujui')
        @include('emails.partials.info-box', [
            'title' => 'Informasi Penting',
            'content' => 'Mohon untuk datang 30 menit sebelum acara dimulai dan membawa pakaian yang sopan serta rapi. Jika ada pertanyaan, silakan hubungi admin gereja.'
        ])
    @endif

    @if($type === 'reminder')
        @include('emails.partials.info-box', [
            'title' => 'Checklist Persiapan',
            'content' => '<ul><li>Pakaian formal/semi formal</li><li>Membawa Alkitab</li><li>Datang 30 menit sebelum acara</li><li>Berdoa dan mempersiapkan hati</li></ul>'
        ])
    @endif

    <!-- Action Button -->
    @if(in_array($type, ['disetujui', 'jadwal_diubah']))
        @include('emails.partials.button', [
            'url' => url('/my-sidi'),
            'text' => 'Lihat Detail',
            'color' => 'primary'
        ])
    @elseif($type === 'ditolak')
        @include('emails.partials.button', [
            'url' => url('/my-sidi'),
            'text' => 'Daftar Ulang',
            'color' => 'secondary'
        ])
    @else
        @include('emails.partials.button', [
            'url' => url('/my-sidi'),
            'text' => 'Lihat Status',
            'color' => 'primary'
        ])
    @endif

    <!-- Closing Message -->
    <div class="closing-message">
        @if($type === 'selesai')
            <p>Selamat atas peneguhan sidi Anda! Semoga Anda dapat menjadi berkat bagi sesama dan melayani Tuhan dengan setia.</p>
        @else
            <p>Terima kasih telah mempercayakan pelayanan rohani Anda kepada GMIT Pelita Ne'e. Kami berkomitmen untuk melayani Anda dengan sepenuh hati.</p>
        @endif

        <div class="signature">
            <p><strong>Tim Pelayanan GMIT Pelita Ne'e</strong></p>
            <p><em>Melayani Dengan Kasih dan Kebenaran</em></p>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="contact-info">
        <p><strong>Butuh Bantuan?</strong></p>
        @php
            $webSetting = \App\Models\WebSetting::where('is_active', true)->first();
        @endphp
        @if($webSetting && $webSetting->email)
            <p>Hubungi kami di: {{ $webSetting->email }}</p>
        @else
            <p>Hubungi admin gereja untuk informasi lebih lanjut</p>
        @endif
        <p>Atau kunjungi gereja pada hari Minggu jam 09:00 WIT</p>
    </div>
@endsection
