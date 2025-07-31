@props(['status', 'type' => ''])

@php
    $statusConfig = [
        'pending' => ['text' => 'Menunggu Persetujuan', 'class' => 'status-warning'],
        'disetujui' => ['text' => 'Disetujui', 'class' => 'status-success'],
        'ditolak' => ['text' => 'Ditolak', 'class' => 'status-danger'],
        'selesai' => ['text' => 'Selesai', 'class' => 'status-success'],
        'jadwal_ulang' => ['text' => 'Jadwal Diubah', 'class' => 'status-info'],
        'jadwal_diubah' => ['text' => 'Jadwal Diubah', 'class' => 'status-info'],
        'reminder' => ['text' => 'Pengingat', 'class' => 'status-info'],
    ];

    $config = $statusConfig[$status] ?? ['text' => ucfirst($status), 'class' => 'status-info'];
@endphp

<span class="status-badge {{ $config['class'] }}">
    {{ $config['text'] }}
</span>
