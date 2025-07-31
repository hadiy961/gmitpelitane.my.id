<?php

namespace Database\Seeders;

use App\Models\AdministrasiKeuangan;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AdministrasiKeuanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currentYear = 2025;
        $baseDate = Carbon::create($currentYear, 1, 1);

        // 1. Kolekta (5 data)
        $kolekta = [
            [
                'jenis_administrasi' => 'kolekta',
                'tanggal' => $baseDate->copy()->addDays(6), // Minggu pertama
                'jumlah' => 2500000,
                'nama_barang' => null,
                'nama_penjawab' => 'Pdt. Maria Sinaga',
                'rayon' => 'Rayon I',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Kolekta Ibadah Minggu I Januari 2025',
            ],
            [
                'jenis_administrasi' => 'kolekta',
                'tanggal' => $baseDate->copy()->addDays(13), // Minggu kedua
                'jumlah' => 3200000,
                'nama_barang' => null,
                'nama_penjawab' => 'Pdt. Maria Sinaga',
                'rayon' => 'Rayon II',
                'tempat' => 'Gereja Cabang Utara',
                'keterangan' => 'Kolekta Ibadah Minggu II Januari 2025',
            ],
            [
                'jenis_administrasi' => 'kolekta',
                'tanggal' => $baseDate->copy()->addDays(20), // Minggu ketiga
                'jumlah' => 2800000,
                'nama_barang' => null,
                'nama_penjawab' => 'Pendeta Yohan Nababan',
                'rayon' => 'Rayon III',
                'tempat' => 'Gereja Cabang Selatan',
                'keterangan' => 'Kolekta Ibadah Minggu III Januari 2025',
            ],
            [
                'jenis_administrasi' => 'kolekta',
                'tanggal' => $baseDate->copy()->addDays(27), // Minggu keempat
                'jumlah' => 3500000,
                'nama_barang' => null,
                'nama_penjawab' => 'Pdt. Sarah Hutagalung',
                'rayon' => 'Rayon I',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Kolekta Ibadah Minggu IV Januari 2025',
            ],
            [
                'jenis_administrasi' => 'kolekta',
                'tanggal' => $baseDate->copy()->addMonth()->addDays(3), // Februari
                'jumlah' => 4100000,
                'nama_barang' => null,
                'nama_penjawab' => 'Pdt. Daniel Sianipar',
                'rayon' => 'Semua Rayon',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Kolekta Khusus Pembangunan Gedung Gereja',
            ],
        ];

        // 2. Natsar (5 data)
        $natsar = [
            [
                'jenis_administrasi' => 'natsar',
                'tanggal' => $baseDate->copy()->addDays(7),
                'jumlah' => 850000,
                'nama_barang' => null,
                'nama_penjawab' => 'Bpk. Andreas Sitorus',
                'rayon' => 'Rayon I',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Natsar untuk Program Diakonia Jemaat',
            ],
            [
                'jenis_administrasi' => 'natsar',
                'tanggal' => $baseDate->copy()->addDays(14),
                'jumlah' => 620000,
                'nama_barang' => null,
                'nama_penjawab' => 'Ibu Ruth Pardede',
                'rayon' => 'Rayon II',
                'tempat' => 'Gereja Cabang Utara',
                'keterangan' => 'Natsar untuk Program Pendidikan Anak',
            ],
            [
                'jenis_administrasi' => 'natsar',
                'tanggal' => $baseDate->copy()->addDays(21),
                'jumlah' => 750000,
                'nama_barang' => null,
                'nama_penjawab' => 'Bpk. Tahan Simbolon',
                'rayon' => 'Rayon III',
                'tempat' => 'Gereja Cabang Selatan',
                'keterangan' => 'Natsar untuk Bantuan Sosial Masyarakat',
            ],
            [
                'jenis_administrasi' => 'natsar',
                'tanggal' => $baseDate->copy()->addDays(28),
                'jumlah' => 950000,
                'nama_barang' => null,
                'nama_penjawab' => 'Ibu Esther Manurung',
                'rayon' => 'Rayon I',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Natsar untuk Misi dan Penginjilan',
            ],
            [
                'jenis_administrasi' => 'natsar',
                'tanggal' => $baseDate->copy()->addMonth()->addDays(7),
                'jumlah' => 1200000,
                'nama_barang' => null,
                'nama_penjawab' => 'Pdt. Timothy Sinurat',
                'rayon' => 'Semua Rayon',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Natsar Khusus untuk Panti Asuhan',
            ],
        ];

        // 3. Rayon (5 data)
        $rayon = [
            [
                'jenis_administrasi' => 'rayon',
                'tanggal' => $baseDate->copy()->addDays(10),
                'jumlah' => 5000000,
                'nama_barang' => null,
                'nama_penjawab' => 'Ketua Rayon I - Bpk. Jonatan Silalahi',
                'rayon' => 'Rayon I',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Iuran rutin Rayon I untuk kas gereja',
            ],
            [
                'jenis_administrasi' => 'rayon',
                'tanggal' => $baseDate->copy()->addDays(15),
                'jumlah' => 2000000,
                'nama_barang' => null,
                'nama_penjawab' => 'Ketua Rayon II - Ibu Debora Panjaitan',
                'rayon' => 'Rayon II',
                'tempat' => 'Gereja Cabang Utara',
                'keterangan' => 'Iuran rutin Rayon II untuk kegiatan sosial',
            ],
            [
                'jenis_administrasi' => 'rayon',
                'tanggal' => $baseDate->copy()->addDays(22),
                'jumlah' => 3500000,
                'nama_barang' => null,
                'nama_penjawab' => 'Ketua Rayon III - Bpk. Samuel Hutabarat',
                'rayon' => 'Rayon III',
                'tempat' => 'Gereja Cabang Selatan',
                'keterangan' => 'Iuran rutin Rayon III untuk pembangunan',
            ],
            [
                'jenis_administrasi' => 'rayon',
                'tanggal' => $baseDate->copy()->addMonth()->addDays(1),
                'jumlah' => 1500000,
                'nama_barang' => null,
                'nama_penjawab' => 'Ketua Rayon I - Bpk. Jonatan Silalahi',
                'rayon' => 'Rayon I',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Iuran tambahan Rayon I untuk renovasi',
            ],
            [
                'jenis_administrasi' => 'rayon',
                'tanggal' => $baseDate->copy()->addMonth()->addDays(8),
                'jumlah' => 4000000,
                'nama_barang' => null,
                'nama_penjawab' => 'Koordinator Semua Rayon',
                'rayon' => 'Semua Rayon',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Iuran gabungan semua rayon untuk program besar',
            ],
        ];

        // 4. Syukuran (5 data)
        $syukuran = [
            [
                'jenis_administrasi' => 'syukuran',
                'tanggal' => $baseDate->copy()->addDays(5),
                'jumlah' => 800000,
                'nama_barang' => null,
                'nama_penjawab' => 'Keluarga Bpk. Parlindungan Hutasoit',
                'rayon' => 'Rayon I',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Syukuran kelahiran anak',
            ],
            [
                'jenis_administrasi' => 'syukuran',
                'tanggal' => $baseDate->copy()->addDays(12),
                'jumlah' => 1200000,
                'nama_barang' => null,
                'nama_penjawab' => 'Keluarga Ibu Grace Simanjuntak',
                'rayon' => 'Rayon II',
                'tempat' => 'Gereja Cabang Utara',
                'keterangan' => 'Syukuran pernikahan anak',
            ],
            [
                'jenis_administrasi' => 'syukuran',
                'tanggal' => $baseDate->copy()->addDays(18),
                'jumlah' => 500000,
                'nama_barang' => null,
                'nama_penjawab' => 'Keluarga Bpk. Tumpak Siahaan',
                'rayon' => 'Rayon III',
                'tempat' => 'Gereja Cabang Selatan',
                'keterangan' => 'Syukuran ulang tahun pernikahan ke-25',
            ],
            [
                'jenis_administrasi' => 'syukuran',
                'tanggal' => $baseDate->copy()->addDays(25),
                'jumlah' => 2000000,
                'nama_barang' => null,
                'nama_penjawab' => 'Keluarga Bpk. Martin Lumbantobing',
                'rayon' => 'Rayon I',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Syukuran kelulusan anak dari universitas',
            ],
            [
                'jenis_administrasi' => 'syukuran',
                'tanggal' => $baseDate->copy()->addMonth()->addDays(2),
                'jumlah' => 750000,
                'nama_barang' => null,
                'nama_penjawab' => 'Keluarga Ibu Helena Sitompul',
                'rayon' => 'Rayon II',
                'tempat' => 'Gereja Cabang Utara',
                'keterangan' => 'Syukuran promosi jabatan',
            ],
        ];

        // 5. Lelang (5 data)
        $lelang = [
            [
                'jenis_administrasi' => 'lelang',
                'tanggal' => $baseDate->copy()->addDays(8),
                'jumlah' => 3000000,
                'nama_barang' => 'Kue Tradisional Batak',
                'nama_penjawab' => 'Komisi Pemuda',
                'rayon' => 'Semua Rayon',
                'tempat' => 'Aula Gereja',
                'keterangan' => 'Lelang kue untuk dana retreat pemuda',
            ],
            [
                'jenis_administrasi' => 'lelang',
                'tanggal' => $baseDate->copy()->addDays(16),
                'jumlah' => 1500000,
                'nama_barang' => 'Hasil Kebun Jemaat',
                'nama_penjawab' => 'Komisi Pertanian',
                'rayon' => 'Rayon I & II',
                'tempat' => 'Halaman Gereja',
                'keterangan' => 'Lelang hasil panen sayuran dan buah-buahan',
            ],
            [
                'jenis_administrasi' => 'lelang',
                'tanggal' => $baseDate->copy()->addDays(23),
                'jumlah' => 2500000,
                'nama_barang' => 'Kerajinan Tangan Mama-mama',
                'nama_penjawab' => 'Komisi Perempuan',
                'rayon' => 'Semua Rayon',
                'tempat' => 'Gereja Utama',
                'keterangan' => 'Lelang ulos dan kerajinan tradisional',
            ],
            [
                'jenis_administrasi' => 'lelang',
                'tanggal' => $baseDate->copy()->addDays(30),
                'jumlah' => 4000000,
                'nama_barang' => 'Ternak Kambing dan Ayam',
                'nama_penjawab' => 'Komisi Peternakan',
                'rayon' => 'Semua Rayon',
                'tempat' => 'Lapangan Gereja',
                'keterangan' => 'Lelang hewan ternak untuk dana pembangunan',
            ],
            [
                'jenis_administrasi' => 'lelang',
                'tanggal' => $baseDate->copy()->addMonth()->addDays(5),
                'jumlah' => 1800000,
                'nama_barang' => 'Produk Olahan Makanan',
                'nama_penjawab' => 'Tim Usaha Jemaat',
                'rayon' => 'Rayon III',
                'tempat' => 'Aula Gereja',
                'keterangan' => 'Lelang makanan ringan dan minuman tradisional',
            ],
        ];

        // Insert semua data
        $allData = array_merge(
            $kolekta,
            $natsar,
            $rayon,
            $syukuran,
            $lelang
        );

        foreach ($allData as $data) {
            AdministrasiKeuangan::create($data);
        }

        $this->command->info('AdministrasiKeuangan seeder berhasil dijalankan!');
        $this->command->info('Total data yang ditambahkan: ' . count($allData) . ' records');
        $this->command->info('- Kolekta: 5 records');
        $this->command->info('- Natsar: 5 records');
        $this->command->info('- Rayon: 5 records');
        $this->command->info('- Syukuran: 5 records');
        $this->command->info('- Lelang: 5 records');
    }
}
