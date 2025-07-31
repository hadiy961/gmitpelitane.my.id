@props(['url', 'text' => 'Lihat Detail'])

<div class="btn-container">
    <a href="{{ $url }}" class="btn">
        {{ $text }}
    </a>
</div>
