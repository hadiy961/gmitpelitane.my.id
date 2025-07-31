<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilGereja extends Model
{
    protected $table = 'profil_gereja';

    protected $fillable = [
        'nama_gereja',
        'tahun_berdiri',
        'alamat',
        'sejarah',
        'visi',
        'misi',
        'struktur_organisasi_path',
        'foto_gereja_path',
        'nomor_telepon',
        'email',
    ];
}
