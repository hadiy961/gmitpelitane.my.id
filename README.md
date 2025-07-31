# GMIT Pelita Ne'e - Church Management System

[![Laravel](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/Database-MySQL%2FMariaDB-orange.svg)](https://mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-3.x-38B2AC.svg)](https://tailwindcss.com)

> **Sistem Manajemen Gereja Modern** - Aplikasi web berbasis Laravel untuk mengelola administrasi gereja, pendaftaran sakramen, dan komunikasi jemaat.

🌐 **Live Website**: [gmitpelitane.my.id](https://gmitpelitane.my.id)

---

## 📋 Daftar Isi

- [Tentang Proyek](#-tentang-proyek)
- [Fitur Utama](#-fitur-utama)
- [Teknologi](#-teknologi)
- [Instalasi](#-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Penggunaan](#-penggunaan)
- [Struktur Database](#-struktur-database)
- [API Documentation](#-api-documentation)
- [Kontribusi](#-kontribusi)
- [Lisensi](#-lisensi)
- [Kontak](#-kontak)

---

## 🏛️ Tentang Proyek

**GMIT Pelita Ne'e** adalah sistem manajemen gereja yang dikembangkan khusus untuk **Gereja Masehi Injili di Timor (GMIT) Pelita Ne'e**. Aplikasi ini dirancang untuk:

- Mempermudah administrasi gereja
- Mengelola pendaftaran sakramen (Baptisan, Sidi, Pernikahan)
- Menyediakan sistem notifikasi terintegrasi
- Mengelola keuangan dan laporan gereja
- Memberikan akses mudah bagi jemaat untuk layanan online

### 🎯 Tujuan
Menciptakan ekosistem digital yang mempermudah pelayanan gereja dan meningkatkan komunikasi antara pengurus gereja dengan jemaat.

---

## ✨ Fitur Utama

### 👥 **Manajemen User**
- ✅ Registrasi dan autentikasi user
- ✅ Verifikasi email dengan OTP
- ✅ Role-based access (Admin & Jemaat)
- ✅ Profile management dengan foto
- ✅ Login tracking dan security

### 💒 **Pendaftaran Sakramen**
- ✅ **Baptisan Kudus** - Pendaftaran online dengan upload dokumen
- ✅ **Peneguhan Sidi** - Proses konfirmasi untuk dewasa
- ✅ **Pernikahan** - Pendaftaran pernikahan dengan syarat administratif
- ✅ Approval workflow untuk admin
- ✅ Penjadwalan acara sakramen

### 📧 **Sistem Notifikasi**
- ✅ Email notifications untuk semua pihak terkait
- ✅ Notifikasi web real-time
- ✅ Status tracking (pending, approved, rejected, completed)
- ✅ Reminder otomatis untuk jadwal

### 💰 **Administrasi Keuangan**
- ✅ Pencatatan persembahan dan dana gereja
- ✅ Laporan keuangan berkala
- ✅ Kategori pemasukan dan pengeluaran
- ✅ Export data ke Excel/PDF

### 🎛️ **Dashboard Admin**
- ✅ Overview statistik gereja
- ✅ Manajemen jadwal ibadah
- ✅ User management dan permissions
- ✅ Content management untuk website
- ✅ Backup dan maintenance tools

### 📱 **User Experience**
- ✅ Responsive design (Mobile-first)
- ✅ Progressive Web App (PWA) ready
- ✅ Dark/Light theme support
- ✅ Multilingual support (Indonesia)
- ✅ Accessibility compliance

---

## 🛠️ Teknologi

### **Backend**
- **Laravel 10.x** - PHP Framework
- **PHP 8.1+** - Programming Language
- **MySQL/MariaDB** - Database
- **Laravel Breeze** - Authentication
- **Spatie Permissions** - Role Management
- **Laravel Notifications** - Email & Web Notifications

### **Frontend**
- **Tailwind CSS 3.x** - CSS Framework
- **Alpine.js** - JavaScript Framework
- **Bootstrap Icons** - Icon Library
- **DataTables** - Advanced Table Features
- **Chart.js** - Data Visualization

### **Tools & Services**
- **Vite** - Build Tool
- **Composer** - PHP Dependency Manager
- **NPM** - Node Package Manager
- **Git** - Version Control
- **GitHub Actions** - CI/CD (coming soon)

---

## 🚀 Instalasi

### **Prasyarat**
```bash
- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL/MariaDB
- Web Server (Apache/Nginx)
```

### **1. Clone Repository**
```bash
git clone https://github.com/vedivediana/gmitpelitane.my.id.git
cd gmitpelitane.my.id
```

### **2. Install Dependencies**
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### **3. Environment Setup**
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### **4. Database Configuration**
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gmit_pelita
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### **5. Database Migration & Seeding**
```bash
# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed
```

### **6. Storage & Permissions**
```bash
# Create storage link
php artisan storage:link

# Set permissions (Linux/Mac)
chmod -R 775 storage bootstrap/cache
```

### **7. Build Assets**
```bash
# Development
npm run dev

# Production
npm run build
```

### **8. Start Development Server**
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

---

## ⚙️ Konfigurasi

### **Email Configuration**
Edit `.env` untuk konfigurasi email:
```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@domain.com
MAIL_FROM_NAME="GMIT Pelita Ne'e"
```

### **File Upload Configuration**
```env
FILESYSTEM_DISK=public
MAX_FILE_SIZE=2048  # in KB
ALLOWED_FILE_TYPES=jpg,jpeg,png,pdf,doc,docx
```

### **App Configuration**
```env
APP_NAME="GMIT Pelita Ne'e"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://gmitpelitane.my.id
```

---

## 📖 Penggunaan

### **Default Admin Account**
```
Email: admin@gmitpelitane.my.id
Password: admin123
```

### **Workflow Pendaftaran Sakramen**

1. **Jemaat** mendaftar online dengan mengisi form
2. **Sistem** mengirim notifikasi ke admin dan jemaat
3. **Admin** review dan approve/reject pendaftaran
4. **Sistem** mengirim konfirmasi dan jadwal
5. **Admin** update status setelah pelaksanaan

### **Dashboard Admin**
- 📊 **Analytics**: Statistik pendaftaran dan keuangan
- 👥 **User Management**: Kelola akun jemaat
- 📅 **Schedule Management**: Atur jadwal ibadah dan sakramen
- 📧 **Notifications**: Monitor dan kelola notifikasi
- 💰 **Finance**: Input dan laporan keuangan

---

## 🗄️ Struktur Database

### **Tabel Utama**
```sql
users                    # Data jemaat dan admin
permissions              # Sistem permission
roles                    # Role user (admin/jemaat)
pembaptisan_kudus       # Data baptisan
peneguhan_sidi          # Data sidi/konfirmasi
pernikahan              # Data pernikahan
jadwal_ibadah           # Jadwal ibadah gereja
administrasi_keuangan   # Data keuangan
notifications           # Sistem notifikasi
syarat_administratif    # Dokumen persyaratan
```

### **Relasi Database**
- User memiliki role dan permissions
- Setiap sakramen terhubung dengan user
- Notifikasi terkait dengan user dan sakramen
- Keuangan memiliki kategori dan periode

---

## 📚 API Documentation

### **Authentication Endpoints**
```http
POST /api/login          # Login user
POST /api/register       # Register user
POST /api/logout         # Logout user
GET  /api/user           # Get current user
```

### **Notification Endpoints**
```http
GET    /api/notifications         # Get notifications
POST   /api/notifications/{id}/read  # Mark as read
DELETE /api/notifications/{id}    # Delete notification
```

### **Sakramen Endpoints**
```http
GET  /api/baptisan               # List baptisan
POST /api/baptisan               # Create baptisan
GET  /api/baptisan/{id}          # Get baptisan detail
PUT  /api/baptisan/{id}          # Update baptisan
```

*Dokumentasi lengkap tersedia di `/api/documentation` setelah instalasi.*

---

## 🤝 Kontribusi

Kami menyambut kontribusi dari komunitas! Berikut cara berkontribusi:

### **1. Fork Repository**
```bash
# Fork di GitHub, lalu clone
git clone https://github.com/username/gmitpelitane.my.id.git
```

### **2. Create Feature Branch**
```bash
git checkout -b feature/nama-fitur
```

### **3. Commit Changes**
```bash
git commit -m "feat: tambah fitur nama-fitur"
```

### **4. Push & Pull Request**
```bash
git push origin feature/nama-fitur
# Buat Pull Request di GitHub
```

### **Coding Standards**
- Gunakan PSR-12 untuk PHP
- Tulis tests untuk fitur baru
- Update dokumentasi jika diperlukan
- Ikuti conventional commits

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

```
MIT License

Copyright (c) 2025 GMIT Pelita Ne'e

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.
```

---

## 📞 Kontak

### **Developer**
- **Name**: Vedi Vediana
- **Email**: vedivediana@gmail.com
- **GitHub**: [@vedivediana](https://github.com/vedivediana)

### **Gereja**
- **GMIT Pelita Ne'e**
- **Website**: [gmitpelitane.my.id](https://gmitpelitane.my.id)
- **Email**: admin@gmitpelitane.my.id

### **Support**
- 🐛 **Bug Reports**: [GitHub Issues](https://github.com/vedivediana/gmitpelitane.my.id/issues)
- 💡 **Feature Requests**: [GitHub Discussions](https://github.com/vedivediana/gmitpelitane.my.id/discussions)
- 📖 **Documentation**: [Wiki](https://github.com/vedivediana/gmitpelitane.my.id/wiki)

---

## 🙏 Ucapan Terima Kasih

- **GMIT Pelita Ne'e** - Dukungan dan kepercayaan untuk proyek ini
- **Laravel Community** - Framework yang amazing
- **Tailwind CSS** - CSS framework yang powerful
- **Open Source Community** - Semua package dan library yang digunakan

---

## 📊 Project Status

![GitHub last commit](https://img.shields.io/github/last-commit/vedivediana/gmitpelitane.my.id)
![GitHub issues](https://img.shields.io/github/issues/vedivediana/gmitpelitane.my.id)
![GitHub pull requests](https://img.shields.io/github/issues-pr/vedivediana/gmitpelitane.my.id)
![GitHub license](https://img.shields.io/github/license/vedivediana/gmitpelitane.my.id)

**Version**: 1.0.0  
**Status**: ✅ Production Ready  
**Last Updated**: July 2025

---

<div align="center">

**⭐ Jika proyek ini bermanfaat, berikan star di GitHub! ⭐**

Made with ❤️ for GMIT Pelita Ne'e Community

</div>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
