<?php

// app/Models/SyaratAdministratif.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyaratAdministratif extends Model
{
    protected $table = 'syarat_administratif';

    protected $fillable = [
        'tipe', 'isi_syarat', 'urutan', 'is_wajib', 'aktif'
    ];
}
