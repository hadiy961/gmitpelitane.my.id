<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Pernikahan;

class PernikahanNotification extends Notification
{
    use Queueable;

    protected $pernikahan;
    protected $type;
    protected $recipientType;

    /**
     * Create a new notification instance.
     */
    public function __construct(Pernikahan $pernikahan, $type, $recipientType = 'user')
    {
        $this->pernikahan = $pernikahan;
        $this->type = $type;
        $this->recipientType = $recipientType;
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
        $subject = $this->getSubject();

        // Tentukan template berdasarkan recipient type
        $template = $this->recipientType === 'admin'
            ? 'emails.pernikahan.admin-notification'
            : 'emails.pernikahan.notification';

        return (new MailMessage)
            ->subject($subject)
            ->view($template, [
                'pernikahan' => $this->pernikahan,
                'type' => $this->type,
                'recipientType' => $this->recipientType
            ]);
    }    /**
     * Get email subject based on type
     */
    private function getSubject()
    {
        $subjects = [
            'pendaftaran' => 'Pendaftaran Pernikahan Berhasil',
            'menunggu' => 'Status Pendaftaran Pernikahan - Menunggu',
            'disetujui' => 'Pendaftaran Pernikahan Disetujui',
            'ditolak' => 'Pendaftaran Pernikahan Ditolak',
            'jadwal_ulang' => 'Perubahan Jadwal Pernikahan',
            'jadwal_diubah' => 'Perubahan Jadwal Pernikahan',
            'selesai' => 'Pernikahan Selesai',
            'reminder' => 'Pengingat Pernikahan'
        ];

        return ($subjects[$this->type] ?? 'Notifikasi Pernikahan') . ' - GMIT Pelita Ne\'e';
    }

    /**
     * Get greeting based on recipient type
     */
    private function getGreeting()
    {
        switch ($this->recipientType) {
            case 'admin':
                return 'Halo Admin,';
            case 'mempelai_pria':
                return 'Halo ' . $this->pernikahan->nama_laki_laki . ',';
            case 'mempelai_wanita':
                return 'Halo ' . $this->pernikahan->nama_perempuan . ',';
            default:
                return 'Halo,';
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'pernikahan_id' => $this->pernikahan->id,
            'type' => $this->type,
            'message' => $this->getMessage(),
            'pasangan' => $this->pernikahan->nama_laki_laki . ' & ' . $this->pernikahan->nama_perempuan,
            'tanggal_pernikahan' => $this->pernikahan->tanggal_pernikahan,
            'url' => '/dashboard/pendaftaran/pernikahan/' . $this->pernikahan->id
        ];
    }

    private function getMessage()
    {
        $pasangan = $this->pernikahan->nama_laki_laki . ' & ' . $this->pernikahan->nama_perempuan;

        $messages = [
            'pendaftaran' => 'Pendaftaran pernikahan baru dari ' . $pasangan,
            'disetujui' => 'Pendaftaran pernikahan ' . $pasangan . ' telah disetujui',
            'ditolak' => 'Pendaftaran pernikahan ' . $pasangan . ' ditolak',
            'jadwal_ulang' => 'Jadwal pernikahan ' . $pasangan . ' telah diubah',
            'reminder' => 'Pernikahan ' . $pasangan . ' dalam 3 hari'
        ];

        return $messages[$this->type];
    }
}
