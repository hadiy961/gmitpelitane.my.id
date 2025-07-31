<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\PembaptisanKudus;

class BaptisanNotification extends Notification
{
    use Queueable;

    protected $baptisan;
    protected $type;

    /**
     * Create a new notification instance.
     */
    public function __construct(PembaptisanKudus $baptisan, $type)
    {
        $this->baptisan = $baptisan;
        $this->type = $type;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subjects = [
            'pendaftaran' => 'Pendaftaran Baptisan Kudus Berhasil',
            'menunggu' => 'Status Pendaftaran Baptisan - Menunggu',
            'disetujui' => 'Pendaftaran Baptisan Disetujui',
            'ditolak' => 'Pendaftaran Baptisan Ditolak',
            'jadwal_ulang' => 'Perubahan Jadwal Baptisan',
            'jadwal_diubah' => 'Perubahan Jadwal Baptisan',
            'selesai' => 'Baptisan Selesai',
            'reminder' => 'Pengingat Baptisan'
        ];

        $adminSubjects = [
            'pendaftaran' => 'Pendaftaran Baptisan Kudus Baru - Admin',
            'menunggu' => 'Status Pendaftaran Baptisan - Menunggu - Admin',
            'disetujui' => 'Pendaftaran Baptisan Disetujui - Admin',
            'ditolak' => 'Pendaftaran Baptisan Ditolak - Admin',
            'jadwal_ulang' => 'Perubahan Jadwal Baptisan - Admin',
            'jadwal_diubah' => 'Perubahan Jadwal Baptisan - Admin',
            'selesai' => 'Baptisan Selesai - Admin',
            'reminder' => 'Pengingat Baptisan - Admin'
        ];

        // Cek apakah penerima adalah admin
        $isAdmin = $notifiable->hasRole('admin');

        if ($isAdmin) {
            // Template untuk admin
            return (new MailMessage)
                ->subject($adminSubjects[$this->type] ?? 'Notifikasi Baptisan Kudus - Admin')
                ->view('emails.baptisan.admin-notification', [
                    'baptisan' => $this->baptisan,
                    'type' => $this->type
                ]);
        } else {
            // Template untuk user biasa
            return (new MailMessage)
                ->subject($subjects[$this->type] ?? 'Notifikasi Baptisan Kudus')
                ->view('emails.baptisan.notification', [
                    'baptisan' => $this->baptisan,
                    'type' => $this->type
                ]);
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        // Cek apakah penerima adalah admin untuk menentukan URL
        $isAdmin = $notifiable->hasRole('admin');
        $url = $isAdmin ? '/dashboard/pendaftaran/baptisan-kudus/' . $this->baptisan->id : '/dashboard/baptisan-kudus/' . $this->baptisan->id;

        return [
            'baptisan_id' => $this->baptisan->id,
            'type' => $this->type,
            'message' => $this->getMessage(),
            'nama' => $this->baptisan->nama_lengkap,
            'tanggal_baptisan' => $this->baptisan->tanggal_baptisan,
            'url' => $url
        ];
    }

    private function getMessage()
    {
        $messages = [
            'pendaftaran' => 'Pendaftaran baptisan kudus Anda telah berhasil diajukan dan sedang menunggu persetujuan',
            'menunggu' => 'Status pendaftaran baptisan ' . $this->baptisan->nama_lengkap . ' diubah menjadi menunggu persetujuan',
            'disetujui' => 'Pendaftaran baptisan ' . $this->baptisan->nama_lengkap . ' telah disetujui',
            'ditolak' => 'Pendaftaran baptisan ' . $this->baptisan->nama_lengkap . ' ditolak',
            'jadwal_ulang' => 'Jadwal baptisan ' . $this->baptisan->nama_lengkap . ' telah diubah',
            'jadwal_diubah' => 'Jadwal baptisan ' . $this->baptisan->nama_lengkap . ' telah diubah',
            'selesai' => 'Baptisan kudus ' . $this->baptisan->nama_lengkap . ' telah selesai dilaksanakan',
            'reminder' => 'Baptisan ' . $this->baptisan->nama_lengkap . ' dalam 3 hari'
        ];

        return $messages[$this->type];
    }
}
