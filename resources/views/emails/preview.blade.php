@extends('emails.layouts.main')

@section('title', 'Preview Email Template - GMIT Pelita Ne\'e')

@section('content')
    <h2 class="email-greeting">Preview Email Template</h2>

    <p class="email-message">
        Ini adalah preview template email untuk sistem GMIT Pelita Ne'e.
        Template ini dapat digunakan untuk berbagai jenis notifikasi.
    </p>

    <!-- Demo Status Badges -->
    <h3>Status Badges:</h3>
    @include('emails.partials.status-badge', ['status' => 'pending'])
    @include('emails.partials.status-badge', ['status' => 'disetujui'])
    @include('emails.partials.status-badge', ['status' => 'ditolak'])
    @include('emails.partials.status-badge', ['status' => 'selesai'])

    <!-- Demo Info Box -->
    @include('emails.partials.info-box', [
        'title' => 'Informasi Demo',
        'data' => [
            'Nama' => 'John Doe',
            'Email' => 'jemaat@contoh.org',
            'Tanggal' => date('d F Y'),
            'Status' => 'Aktif'
        ]
    ])

    <!-- Demo Button -->
    @php
        $webSetting = \App\Models\WebSetting::where('is_active', true)->first();
        $demoUrl = $webSetting && $webSetting->website ? $webSetting->website : url('/');
    @endphp
    @include('emails.partials.button', [
        'url' => $demoUrl,
        'text' => 'Tombol Demo'
    ])

    <!-- Demo Alerts -->
    <div class="alert alert-info">
        <strong>Info:</strong> Ini adalah contoh alert info.
    </div>

    <div class="alert alert-success">
        <strong>Sukses:</strong> Ini adalah contoh alert success.
    </div>

    <div class="alert alert-warning">
        <strong>Peringatan:</strong> Ini adalah contoh alert warning.
    </div>

@endsection
