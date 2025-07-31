<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Notifications\BaptisanNotification;
use App\Models\User;

class PembaptisanKudus extends Model
{

    protected $table = 'pembaptisan_kudus';

    protected $fillable = [
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_orang_tua',
        'nama_saksi',
        'no_hp',
        'user_id',
        'jenis_pendaftaran',
        'nama_pendaftar',
        'hubungan_dengan_calon',
        'status',
        'tanggal_baptisan',
        'catatan_admin',
        'approved_by',
        'approved_at',
        'dokumen_pdf_path',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_baptisan' => 'date',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Accessor untuk status badge
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'menunggu' => 'bg-warning',
            'disetujui' => 'bg-success',
            'ditolak' => 'bg-danger',
            'selesai' => 'bg-info'
        ];

        return $badges[$this->status] ?? 'bg-secondary';
    }

    // Accessor untuk status text
    public function getStatusTextAttribute()
    {
        $texts = [
            'menunggu' => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai Dibaptis'
        ];

        return $texts[$this->status] ?? 'Unknown';
    }
}
