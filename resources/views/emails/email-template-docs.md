# Email Template Documentation - GMIT Pelita Ne'e

## Overview
Sistem email template yang modular dan dapat digunakan ulang untuk berbagai jenis notifikasi dalam aplikasi GMIT Pelita Ne'e.

## Struktur File

```
resources/views/emails/
├── layouts/
│   └── main.blade.php              # Layout utama email
├── partials/
│   ├── styles.blade.php            # CSS styling untuk email
│   ├── header.blade.php            # Header email dengan logo gereja
│   ├── footer.blade.php            # Footer email dengan info kontak
│   ├── info-box.blade.php          # Komponen info box
│   ├── status-badge.blade.php      # Badge status dengan warna
│   └── button.blade.php            # Tombol action
├── baptisan/
│   └── notification.blade.php      # Template notifikasi baptisan
└── preview.blade.php               # Preview template untuk testing
```

## Komponen yang Tersedia

### 1. Layout Utama (`layouts/main.blade.php`)
Layout dasar untuk semua email dengan struktur HTML lengkap, meta tags, dan section yang dapat di-extend.

**Sections:**
- `@section('title')` - Judul email
- `@section('content')` - Konten utama
- `@section('additional_styles')` - CSS tambahan
- `@section('scripts')` - JavaScript tambahan

### 2. CSS Styles (`partials/styles.blade.php`)
Stylesheet lengkap dengan:
- Reset CSS untuk email client
- Responsive design untuk mobile
- Dark mode support
- Color schemes untuk berbagai status
- Animation dan transitions

### 3. Header (`partials/header.blade.php`)
Header email dengan:
- Logo gereja (dari WebSetting)
- Nama gereja
- Motto gereja
- Gradient background

### 4. Footer (`partials/footer.blade.php`)
Footer email dengan:
- Informasi kontak gereja
- Alamat gereja
- Disclaimer
- Copyright

### 5. Info Box (`partials/info-box.blade.php`)
Komponen untuk menampilkan informasi dalam box dengan styling khusus.

**Props:**
- `title` (string) - Judul info box
- `data` (array) - Array key-value untuk data

**Contoh penggunaan:**
```blade
@include('emails.partials.info-box', [
    'title' => 'Detail Pendaftaran',
    'data' => [
        'Nama' => $user->name,
        'Email' => $user->email,
        'Tanggal' => date('d F Y')
    ]
])
```

### 6. Status Badge (`partials/status-badge.blade.php`)
Badge status dengan warna yang berbeda untuk setiap status.

**Props:**
- `status` (string) - Status yang akan ditampilkan

**Status yang didukung:**
- `pending` - Warning (kuning)
- `disetujui` - Success (hijau)
- `ditolak` - Danger (merah)
- `selesai` - Success (hijau)
- `jadwal_ulang` - Info (biru)
- `reminder` - Info (biru)

**Contoh penggunaan:**
```blade
@include('emails.partials.status-badge', ['status' => 'disetujui'])
```

### 7. Button (`partials/button.blade.php`)
Tombol action dengan styling yang menarik.

**Props:**
- `url` (string) - URL tujuan
- `text` (string) - Teks tombol (default: "Lihat Detail")

**Contoh penggunaan:**
```blade
@include('emails.partials.button', [
    'url' => route('publik.my-baptisan'),
    'text' => 'Lihat Status Pendaftaran'
])
```

## Custom Mailable

### BaptisanMail
Mailable khusus untuk notifikasi baptisan yang mengimplementasikan `ShouldQueue` untuk pengiriman asynchronous.

**Constructor:**
- `PembaptisanKudus $baptisan` - Data baptisan
- `string $type` - Jenis notifikasi

**Tipe notifikasi yang didukung:**
- `pendaftaran` - Pendaftaran berhasil diajukan
- `disetujui` - Pendaftaran disetujui
- `ditolak` - Pendaftaran ditolak
- `jadwal_ulang` - Jadwal diubah
- `jadwal_diubah` - Jadwal diubah
- `selesai` - Baptisan selesai
- `reminder` - Pengingat 3 hari sebelum baptisan

## Cara Penggunaan

### 1. Membuat Email Baru
Untuk membuat template email baru, extend layout utama:

```blade
@extends('emails.layouts.main')

@section('title', 'Judul Email')

@section('content')
    <h2 class="email-greeting">Halo {{ $user->name }}</h2>
    
    <p class="email-message">
        Pesan email Anda di sini.
    </p>
    
    @include('emails.partials.button', [
        'url' => route('some.route'),
        'text' => 'Action Button'
    ])
@endsection
```

### 2. Menggunakan BaptisanMail
```php
use App\Mail\BaptisanMail;
use Illuminate\Support\Facades\Mail;

// Kirim email baptisan
Mail::to($user->email)->send(new BaptisanMail($baptisan, 'disetujui'));

// Atau melalui notification
$user->notify(new BaptisanNotification($baptisan, 'disetujui'));
```

### 3. Preview Email Template
Untuk development, Anda dapat melihat preview template di:
- `/email-preview` - Preview template dasar
- `/email-preview/baptisan/pendaftaran` - Preview email baptisan pendaftaran
- `/email-preview/baptisan/disetujui` - Preview email baptisan disetujui
- `/email-preview/baptisan/ditolak` - Preview email baptisan ditolak
- dst.

## Kustomisasi

### 1. Menambah Warna Status Baru
Edit file `partials/status-badge.blade.php` dan tambahkan status baru:

```php
$statusConfig = [
    // ... existing statuses
    'custom_status' => ['text' => 'Custom Status', 'class' => 'status-info'],
];
```

### 2. Menambah CSS Custom
Tambahkan CSS custom di section `additional_styles`:

```blade
@section('additional_styles')
<style>
    .custom-class {
        color: #custom-color;
    }
</style>
@endsection
```

### 3. Membuat Komponen Baru
Buat file baru di `partials/` dengan props yang dibutuhkan:

```blade
{{-- partials/new-component.blade.php --}}
@props(['customProp'])

<div class="custom-component">
    {{ $customProp }}
</div>
```

## Fitur Email Template

### ✅ Responsive Design
- Optimal di desktop dan mobile
- Breakpoints untuk layar kecil
- Text dan button yang mudah dibaca

### ✅ Email Client Compatibility
- Gmail, Outlook, Apple Mail
- Web client dan desktop client
- Reset CSS untuk konsistensi

### ✅ Dark Mode Support
- Deteksi preferensi user
- Color scheme yang sesuai
- Contrast yang baik

### ✅ Professional Design
- Branding gereja yang konsisten
- Typography yang mudah dibaca
- Color scheme yang harmonis

### ✅ Modular dan Reusable
- Komponen yang dapat digunakan ulang
- Easy customization
- Scalable untuk future needs

## Testing

Untuk testing email template:

1. **Local Preview**: Kunjungi route preview di browser
2. **Email Testing**: Gunakan Mailtrap atau service serupa
3. **Queue Testing**: Test dengan queue worker untuk async sending

## Best Practices

1. **Selalu test di multiple email clients**
2. **Gunakan inline CSS untuk compatibility**
3. **Optimize images untuk loading speed**
4. **Gunakan alt text untuk images**
5. **Test responsive design di mobile**
6. **Avoid JavaScript dalam email**
7. **Use proper semantic HTML**

## Future Enhancements

- [ ] Multi-language support
- [ ] Email analytics integration
- [ ] Template builder interface
- [ ] A/B testing capabilities
- [ ] Advanced personalization
- [ ] Email signature customization
