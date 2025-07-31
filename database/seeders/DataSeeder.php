<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WebSetting;
use App\Models\ProfilGereja;
use App\Models\KategoriIbadah;

class DataSeeder extends Seeder
{
    public function run(): void
    {
        // Web Settings
        WebSetting::firstOrCreate([
            'app_name' => 'GMIT PELITA NE\'E',
            'tagline' => 'Gereja Masehi Injili Timor',
            'description' => 'Website resmi GMIT Pelita Ne\'e',
            'email' => 'info@gmitpelitanee.com',
            'phone' => '0380-123456',
            'address' => 'Jl. Raya Kupang, NTT',
            'is_active' => true,
        ]);

        // Profil Gereja
        ProfilGereja::firstOrCreate([
            'nama_gereja' => 'GMIT PELITA NE\'E',
            'tahun_berdiri' => 1950,
            'alamat' => 'Jl. Raya Kupang, Nusa Tenggara Timur',
            'sejarah' => 'GMIT Pelita Ne\'e didirikan pada tahun 1950 dengan tujuan untuk melayani umat Kristiani di wilayah Timor.',
            'visi' => 'Menjadi gereja yang melayani dengan kasih dan kebenaran',
            'misi' => 'Memberitakan Injil dan melayani sesama dengan penuh kasih',
            'nomor_telepon' => '0380-123456',
            'email' => 'info@gmitpelitanee.com',
        ]);

        // Kategori Ibadah
        $kategoriIbadah = [
            [
                'nama' => 'Ibadah Minggu Pagi',
                'slug' => 'ibadah-minggu-pagi',
                'deskripsi' => 'Ibadah umum untuk seluruh jemaat setiap hari Minggu pagi',
                'usia_target' => 'Semua usia',
                'durasi' => '120 menit',
                'is_aktif' => true,
            ],
            [
                'nama' => 'Ibadah Remaja',
                'slug' => 'ibadah-remaja',
                'deskripsi' => 'Ibadah khusus untuk remaja dan pemuda',
                'usia_target' => '13-25 tahun',
                'durasi' => '90 menit',
                'is_aktif' => true,
            ],
            [
                'nama' => 'Ibadah Anak',
                'slug' => 'ibadah-anak',
                'deskripsi' => 'Ibadah khusus untuk anak-anak',
                'usia_target' => '5-12 tahun',
                'durasi' => '60 menit',
                'is_aktif' => true,
            ],
        ];

        foreach ($kategoriIbadah as $kategori) {
            KategoriIbadah::firstOrCreate(['slug' => $kategori['slug']], $kategori);
        }
    }
}
