@php
    use App\Models\WebSetting;
    $webSetting = WebSetting::where('is_active', true)->first();
@endphp

<div class="email-footer">
    <div class="church-info">
        <h3 class="church-name">{{ $webSetting->church_name ?? 'GMIT Pelita Ne\'e' }}</h3>
        @if($webSetting && $webSetting->address)
            <p class="church-address">{{ $webSetting->address }}</p>
        @endif

        @if($webSetting && ($webSetting->phone || $webSetting->email))
            @if($webSetting->phone)
                <p class="contact-info">📞 {{ $webSetting->phone }}</p>
            @endif
            @if($webSetting->email)
                <p class="contact-info">✉️ {{ $webSetting->email }}</p>
            @endif
        @endif

        @if($webSetting && $webSetting->website)
            <p class="contact-info">🌐 {{ $webSetting->website }}</p>
        @endif
    </div>

    <hr class="divider">

    <p class="disclaimer">
        Email ini dikirim secara otomatis oleh sistem. Mohon tidak membalas email ini.<br>
        Jika Anda memiliki pertanyaan, silakan hubungi admin gereja melalui kontak di atas.<br>
        <br>
        © {{ date('Y') }} {{ $webSetting->church_name ?? 'GMIT Pelita Ne\'e' }}. Semua hak dilindungi.
    </p>
</div>
