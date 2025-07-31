<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class AdministrasiKeuangan extends Model
{
    use HasFactory;

    protected $table = 'administrasi_keuangan';

    protected $fillable = [
        'jenis_administrasi',
        'tanggal',
        'jumlah',
        'nama_barang',
        'nama_penjawab',
        'rayon',
        'tempat',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'decimal:2',
    ];

    // Accessor untuk format rupiah
    protected function formattedJumlah(): Attribute
    {
        return Attribute::make(
            get: fn () => 'Rp ' . number_format($this->jumlah, 0, ',', '.')
        );
    }

    // Accessor untuk jenis administrasi yang sudah diformat
    protected function formattedJenis(): Attribute
    {
        return Attribute::make(
            get: fn () => ucfirst(str_replace('_', ' ', $this->jenis_administrasi))
        );
    }

    // Scope untuk filter berdasarkan jenis
    public function scopeByJenis($query, $jenis)
    {
        return $query->where('jenis_administrasi', $jenis);
    }

    // Scope untuk filter berdasarkan tahun
    public function scopeByYear($query, $year)
    {
        return $query->whereYear('tanggal', $year);
    }

    // Scope untuk filter berdasarkan bulan
    public function scopeByMonth($query, $month, $year = null)
    {
        $query->whereMonth('tanggal', $month);
        if ($year) {
            $query->whereYear('tanggal', $year);
        }
        return $query;
    }
}
