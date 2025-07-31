@php
    use App\Models\WebSetting;
    $webSetting = WebSetting::where('is_active', true)->first();
@endphp

<div class="email-header">
    @if($webSetting && $webSetting->logo_path)
        <img src="{{ url('storage/' . $webSetting->logo_path) }}" alt="Logo GMIT Pelita Ne'e" class="logo">
    @else
        <img src="{{ url('assets/images/logo.png') }}" alt="Logo GMIT Pelita Ne'e" class="logo">
    @endif

    <h1>{{ $webSetting->church_name ?? 'GMIT Pelita Ne\'e' }}</h1>
    <p class="subtitle">{{ $webSetting->church_motto ?? 'Melayani Dengan Kasih dan Kebenaran' }}</p>
</div>
