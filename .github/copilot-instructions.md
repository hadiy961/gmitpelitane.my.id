# Copilot Instructions for GMIT Pelita Project

## Overview
This project is a Laravel-based web application designed for managing church-related activities and information. It includes features such as user management, event scheduling, and data visualization.

## Architecture
- **Backend**: Built using Laravel, leveraging its MVC architecture.
  - Models are located in `app/Models/`.
  - Controllers are located in `app/Http/Controllers/`.
  - Requests are located in `app/Http/Requests/`.
- **Frontend**: Blade templates for views, located in `resources/views/`.
  - Common layouts are in `resources/views/layouts/`.
  - Specific pages are in subdirectories like `resources/views/dashboard/` and `resources/views/publik/`.
- **Database**: SQLite database with migrations in `database/migrations/` and seeders in `database/seeders/`.
- **Assets**: Managed using Tailwind CSS and JavaScript files in `resources/css/` and `resources/js/`.

## Developer Workflows
### Build and Run
1. Install dependencies:
   ```bash
   composer install
   npm install
   ```
2. Compile assets:
   ```bash
   npm run dev
   ```
3. Start the development server:
   ```bash
   php artisan serve
   ```

### Testing
- Run PHPUnit tests:
  ```bash
  php artisan test
  ```

### Debugging
- Use Laravel's built-in debugging tools like `dd()` and `Log::info()`.
- Check logs in `storage/logs/laravel.log`.

## Project-Specific Conventions
- **Blade Templates**: Use `@section` and `@yield` for layouts and content.
- **DataTables Integration**: JavaScript initialization for tables is typically included in the `@section('scripts')` block.
- **Date Formatting**: Use Carbon for date manipulation and formatting.

## Integration Points
- **External Libraries**:
  - Tailwind CSS for styling.
  - DataTables for table management.
  - Chart.js for data visualization.
  - Axios for AJAX requests.
- **Cross-Component Communication**:
  - Blade templates interact with controllers via route bindings.
  - Models are used for database queries and data manipulation.

## Examples
### Blade Template Example
```blade
@extends('layout.app')

@section('title', 'Page Title')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Keuangan</li>
@endsection
@section('content')

@endsection

@section('scripts')
<script>
    console.log('Page loaded');
</script>
@endsection
```

### Controller Example
```php
public function index()
{
    $data = Model::all();
    return view('view.name', compact('data'));
}
```

### Model Example
```php
protected $fillable = ['field1', 'field2'];

public function relation()
{
    return $this->hasMany(RelatedModel::class);
}
```

### Note
- Jangan migrasi fresh
- Jangan hapus file yang sudah ada kecuali jika diperlukan
- Pastikan untuk tidak menghapus atau mengubah file yang telah di-edit baru-baru ini
- Periksa file yang telah diubah baru-baru ini untuk memastikan tidak ada perubahan yang hilang
- Pastikan seluruh kode mengikuti standar penulisan yang konsisten dengan proyek ini
- Gunakan komentar yang jelas untuk menjelaskan bagian-bagian penting dari kode
- Jangan tambahkan kode yang tidak relevan atau tidak diperlukan
- Pastikan untuk menjaga struktur direktori yang ada
- Gunakan fitur Laravel seperti Eloquent ORM untuk interaksi database
- Gunakan fitur Blade untuk templating dan menghindari kode PHP di dalam file Blade
- Gunakan fitur CSRF token untuk keamanan form
- Gunakan fitur validasi Laravel untuk memastikan data yang masuk sesuai dengan yang diharapkan
- Gunakan fitur autentikasi dan otorisasi Laravel untuk mengelola akses pengguna
- Gunakan sistem modular Laravel untuk memisahkan logika bisnis dan tampilan
- Gunakan komponen Blade untuk menghindari duplikasi kode
- Gunakan fitur AJAX untuk interaksi yang lebih dinamis dengan pengguna
- gunakan icon-ikon yang konsisten dengan tema proyek (cek dulu)
- Jangan jalankan migrasi fresh, gunakan migrasi biasa
- jangan jalankan php artisan serve, gunakan server lokal yang sudah ada
- pastikan fitur notifikasi web dan email berfungsi dengan baik
- pastikan semua testing dibuat pada fitur web
- pastikan mengecek terlebih dahulu file yang di referensi sebelum mengedit
