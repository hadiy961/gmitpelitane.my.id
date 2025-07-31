<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SyaratAdministratif;

class SyaratAdministratifSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Syarat untuk Pembaptisan Kudus
        $syaratPembaptisan = [
            [
                'tipe' => 'pembaptisan_kudus',
                'isi_syarat' => 'Fotokopi Akta Kelahiran (asli dan fotokopi)',
                'urutan' => 1,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'pembaptisan_kudus',
                'isi_syarat' => 'Fotokopi KTP Orang Tua/Wali (asli dan fotokopi)',
                'urutan' => 2,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'pembaptisan_kudus',
                'isi_syarat' => 'Surat Keterangan Saksi dari Gereja',
                'urutan' => 3,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'pembaptisan_kudus',
                'isi_syarat' => 'Pas Foto 3x4 (2 lembar) background merah',
                'urutan' => 4,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'pembaptisan_kudus',
                'isi_syarat' => 'Mengikuti Kelas Katekisasi selama 4 minggu',
                'urutan' => 5,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'pembaptisan_kudus',
                'isi_syarat' => 'Surat Pernyataan Kesediaan dari Calon Baptis',
                'urutan' => 6,
                'is_wajib' => true,
                'aktif' => true,
            ],
        ];

        // Syarat untuk Peneguhan Sidi
        $syaratSidi = [
            [
                'tipe' => 'peneguhan_sidi',
                'isi_syarat' => 'Sudah dibaptis (sertifikat baptis)',
                'urutan' => 1,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'peneguhan_sidi',
                'isi_syarat' => 'Fotokopi KTP (asli dan fotokopi)',
                'urutan' => 2,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'peneguhan_sidi',
                'isi_syarat' => 'Pas Foto 3x4 (2 lembar) background biru',
                'urutan' => 3,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'peneguhan_sidi',
                'isi_syarat' => 'Mengikuti Kelas Katekisasi Sidi',
                'urutan' => 4,
                'is_wajib' => true,
                'aktif' => true,
            ],
        ];

        // Syarat untuk Pernikahan
        $syaratPernikahan = [
            [
                'tipe' => 'pernikahan',
                'isi_syarat' => 'Surat Keterangan Belum Menikah dari Kelurahan',
                'urutan' => 1,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'pernikahan',
                'isi_syarat' => 'Fotokopi KTP Calon Pengantin (asli dan fotokopi)',
                'urutan' => 2,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'pernikahan',
                'isi_syarat' => 'Fotokopi Akta Kelahiran (asli dan fotokopi)',
                'urutan' => 3,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'pernikahan',
                'isi_syarat' => 'Pas Foto Berpasangan 4x6 (3 lembar)',
                'urutan' => 4,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'pernikahan',
                'isi_syarat' => 'Sertifikat Baptis dan Sidi',
                'urutan' => 5,
                'is_wajib' => true,
                'aktif' => true,
            ],
            [
                'tipe' => 'pernikahan',
                'isi_syarat' => 'Mengikuti Konseling Pranikah',
                'urutan' => 6,
                'is_wajib' => true,
                'aktif' => true,
            ],
        ];

        // Insert semua data
        foreach ($syaratPembaptisan as $syarat) {
            SyaratAdministratif::create($syarat);
        }

        foreach ($syaratSidi as $syarat) {
            SyaratAdministratif::create($syarat);
        }

        foreach ($syaratPernikahan as $syarat) {
            SyaratAdministratif::create($syarat);
        }
    }
}
