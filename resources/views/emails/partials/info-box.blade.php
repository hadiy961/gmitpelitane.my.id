@props(['title' => '', 'data' => []])

<div class="info-box">
    @if($title)
        <h3>{{ $title }}</h3>
    @endif

    @foreach($data as $label => $value)
        @if($value)
            <div class="info-item">
                <span class="info-label">{{ $label }}:</span>
                <span class="info-value">{{ $value }}</span>
            </div>
        @endif
    @endforeach

    {{ $slot ?? '' }}
</div>
