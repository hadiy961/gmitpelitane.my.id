<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Pernikahan extends Model
{
    use Notifiable;

    protected $table = 'pernikahan';

    protected $fillable = [
        'nama_laki_laki',
        'tempat_lahir_laki_laki',
        'tanggal_lahir_laki_laki',
        'tempat_sidi_laki_laki',
        'tanggal_sidi_laki_laki',
        'email_laki_laki',
        'no_hp_laki_laki',
        'nama_perempuan',
        'tempat_lahir_perempuan',
        'tanggal_lahir_perempuan',
        'tempat_sidi_perempuan',
        'tanggal_sidi_perempuan',
        'email_perempuan',
        'no_hp_perempuan',
        'nama_saksi',
        'no_hp',
        'user_id',
        'status',
        'tanggal_pernikahan',
        'tempat_pernikahan',
        'alamat',
        'catatan_admin',
        'approved_by',
        'approved_at',
        'dokumen_pdf_path',
    ];

    protected $casts = [
        'tanggal_lahir_laki_laki' => 'date',
        'tanggal_sidi_laki_laki' => 'date',
        'tanggal_lahir_perempuan' => 'date',
        'tanggal_sidi_perempuan' => 'date',
        'tanggal_pernikahan' => 'date',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
            'selesai' => 'bg-info',
            'dibatalkan' => 'bg-secondary'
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
            'selesai' => 'Selesai Menikah',
            'dibatalkan' => 'Dibatalkan'
        ];

        return $texts[$this->status] ?? 'Unknown';
    }
}
