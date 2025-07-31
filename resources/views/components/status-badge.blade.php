@props(['status', 'statusText', 'statusBadge'])

@php
    // Handle different status field names
    $currentStatus = $status ?? $statusText ?? 'unknown';

    // Determine badge class
    if (isset($statusBadge)) {
        $badgeClass = $statusBadge;
    } else {
        $badgeClass = match($currentStatus) {
            'menunggu' => 'bg-warning',
            'disetujui' => 'bg-success',
            'ditolak' => 'bg-danger',
            'selesai' => 'bg-info',
            'pending' => 'bg-warning',
            'diterima' => 'bg-success',
            'completed' => 'bg-info',
            default => 'bg-secondary'
        };
    }

    // Determine display text
    $displayText = match($currentStatus) {
        'menunggu' => 'Menunggu Persetujuan',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'selesai' => 'Selesai',
        'pending' => 'Menunggu',
        'diterima' => 'Diterima',
        'completed' => 'Selesai',
        default => ucfirst($currentStatus)
    };
@endphp

<span class="badge {{ $badgeClass }}">
    {{ $displayText }}
</span>
