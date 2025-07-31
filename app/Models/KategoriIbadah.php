<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriIbadah extends Model
{
    protected $table = 'jenis_ibadah';

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'usia_target',
        'durasi',
        'is_aktif',
        'foto'
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    public function jadwal_aktif()
        {
            return $this->hasMany(JadwalIbadah::class, 'jenis_ibadah_id')
                        ->where('is_aktif', 1)
                        ->orderBy('tanggal');
        }
}
