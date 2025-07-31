<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalIbadah extends Model
{
    protected $table = 'jadwal_ibadah';

    protected $fillable = [
        'jenis_ibadah_id',
        'tanggal',
        'jam',
        'tempat',
        'bahasa',
        'pendeta',
        'tema',
        'liturgis',
        'keterangan',
        'is_aktif',
    ];

    public function kategoriIbadah()
    {
        return $this->belongsTo(KategoriIbadah::class, 'jenis_ibadah_id');
    }
}
