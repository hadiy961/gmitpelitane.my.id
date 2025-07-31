<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class PeneguhanSidi extends Model
{
    use Notifiable;

    protected $table = 'peneguhan_sidi';

    protected $fillable = [
        'nama_lengkap',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_ayah',
        'nama_ibu',
        'tempat_baptis',
        'tanggal_baptis',
        'no_hp',
        'dokumen_pdf_path',
        'status',
        'user_id',
        'jenis_pendaftaran',
        'nama_pendaftar',
        'hubungan_dengan_calon',
        'status_approval',
        'tanggal_sidi',
        'catatan_admin',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'tanggal_baptis' => 'date',
        'tanggal_lahir' => 'date',
        'tanggal_sidi' => 'date',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::created(function ($sidi) {
            // Set nama dari nama_lengkap untuk konsistensi
            if (!$sidi->nama && $sidi->nama_lengkap) {
                $sidi->update(['nama' => $sidi->nama_lengkap]);
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Method untuk routing notifikasi email
    public function routeNotificationForMail()
    {
        return $this->user ? $this->user->email : null;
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

        return $badges[$this->status_approval] ?? 'bg-secondary';
    }

    // Accessor untuk status text
    public function getStatusTextAttribute()
    {
        $texts = [
            'menunggu' => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai Sidi'
        ];

        return $texts[$this->status_approval] ?? 'Unknown';
    }

    // Accessor untuk nama (fallback ke nama_lengkap)
    public function getNamaAttribute($value)
    {
        return $value ?: $this->nama_lengkap;
    }
}
