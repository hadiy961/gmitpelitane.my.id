<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\PeneguhanSidi;

class SidiNotification extends Notification
{
    use Queueable;

    protected $sidi;
    protected $type;

    public function __construct(PeneguhanSidi $sidi, $type = 'pendaftaran')
    {
        $this->sidi = $sidi;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toDatabase($notifiable)
    {
        $messages = [
            'pendaftaran' => 'Pendaftaran peneguhan sidi Anda telah diterima dan sedang menunggu persetujuan admin.',
            'menunggu' => 'Status pendaftaran peneguhan sidi Anda telah diubah menjadi menunggu persetujuan.',
            'disetujui' => 'Selamat! Pendaftaran peneguhan sidi Anda telah disetujui. Silakan cek jadwal pelaksanaan.',
            'ditolak' => 'Maaf, pendaftaran peneguhan sidi Anda ditolak. Silakan hubungi admin untuk informasi lebih lanjut.',
            'jadwal_ulang' => 'Jadwal peneguhan sidi Anda telah diubah. Silakan cek jadwal terbaru.',
            'jadwal_diubah' => 'Jadwal peneguhan sidi Anda telah diubah. Silakan cek jadwal terbaru.',
            'selesai' => 'Selamat! Proses peneguhan sidi Anda telah selesai dilaksanakan.',
            'reminder' => 'Pengingat: Peneguhan sidi Anda akan dilaksanakan dalam 3 hari.',
        ];

        $adminMessages = [
            'pendaftaran' => 'Pendaftaran peneguhan sidi baru dari ' . $this->sidi->user->name . ' memerlukan persetujuan Anda.',
            'menunggu' => 'Status pendaftaran peneguhan sidi ' . $this->sidi->user->name . ' telah diubah menjadi menunggu.',
            'disetujui' => 'Pendaftaran peneguhan sidi ' . $this->sidi->user->name . ' telah disetujui.',
            'ditolak' => 'Pendaftaran peneguhan sidi ' . $this->sidi->user->name . ' telah ditolak.',
            'jadwal_ulang' => 'Jadwal peneguhan sidi ' . $this->sidi->user->name . ' telah diubah.',
            'jadwal_diubah' => 'Jadwal peneguhan sidi ' . $this->sidi->user->name . ' telah diubah.',
            'selesai' => 'Peneguhan sidi ' . $this->sidi->user->name . ' telah selesai dilaksanakan.',
            'reminder' => 'Pengingat peneguhan sidi ' . $this->sidi->user->name . ' akan dilaksanakan dalam 3 hari.',
        ];

        $isAdmin = $notifiable->hasRole('admin');
        $message = $isAdmin ?
                  ($adminMessages[$this->type] ?? 'Pembaruan status peneguhan sidi.') :
                  ($messages[$this->type] ?? 'Pembaruan status peneguhan sidi Anda.');

        return [
            'id' => $this->sidi->id,
            'title' => 'Peneguhan Sidi',
            'message' => $message,
            'status' => $this->sidi->status_approval,
            'type' => $this->type,
            'url' => $isAdmin ?
                    route('dashboard.peneguhan-sidi.show', $this->sidi->id) :
                    route('dashboard.peneguhan-sidi.show', $this->sidi->id),
            'icon' => 'fas fa-cross',
            'created_at' => now(),
        ];
    }

    public function toMail($notifiable)
    {
        $isAdmin = $notifiable->hasRole('admin');
        $template = $isAdmin ? 'admin-notification' : 'notification';

        $subjects = [
            'pendaftaran' => $isAdmin ?
                           'Pendaftaran Peneguhan Sidi Baru Memerlukan Persetujuan' :
                           'Pendaftaran Peneguhan Sidi Berhasil Diterima',
            'menunggu' => $isAdmin ?
                         'Status Pendaftaran Peneguhan Sidi - Menunggu' :
                         'Status Pendaftaran Peneguhan Sidi - Menunggu',
            'disetujui' => $isAdmin ?
                          'Pendaftaran Peneguhan Sidi Telah Disetujui' :
                          'Pendaftaran Peneguhan Sidi Anda Disetujui!',
            'ditolak' => $isAdmin ?
                        'Pendaftaran Peneguhan Sidi Telah Ditolak' :
                        'Pendaftaran Peneguhan Sidi Anda Ditolak',
            'jadwal_ulang' => $isAdmin ?
                             'Perubahan Jadwal Peneguhan Sidi' :
                             'Perubahan Jadwal Peneguhan Sidi Anda',
            'jadwal_diubah' => $isAdmin ?
                              'Perubahan Jadwal Peneguhan Sidi' :
                              'Perubahan Jadwal Peneguhan Sidi Anda',
            'selesai' => $isAdmin ?
                        'Peneguhan Sidi Telah Selesai Dilaksanakan' :
                        'Peneguhan Sidi Anda Telah Selesai!',
            'reminder' => $isAdmin ?
                         'Pengingat Peneguhan Sidi' :
                         'Pengingat Peneguhan Sidi Anda',
        ];

        $subject = $subjects[$this->type] ?? 'Pembaruan Status Peneguhan Sidi';

        return (new MailMessage)
            ->subject($subject)
            ->view('emails.sidi.' . $template, [
                'sidi' => $this->sidi,
                'user' => $notifiable,
                'type' => $this->type,
                'adminUrl' => route('dashboard.peneguhan-sidi.show', $this->sidi->id),
                'userUrl' => route('dashboard.peneguhan-sidi.show', $this->sidi->id)
            ]);
    }
}
