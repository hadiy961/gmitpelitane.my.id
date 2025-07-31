<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\PembaptisanKudus;

class BaptisanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $baptisan;
    public $type;

    /**
     * Create a new message instance.
     */
    public function __construct(PembaptisanKudus $baptisan, string $type)
    {
        $this->baptisan = $baptisan;
        $this->type = $type;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subjects = [
            'pendaftaran' => 'Pendaftaran Baptisan Kudus Berhasil',
            'disetujui' => 'Pendaftaran Baptisan Disetujui',
            'ditolak' => 'Pendaftaran Baptisan Ditolak',
            'jadwal_ulang' => 'Perubahan Jadwal Baptisan',
            'jadwal_diubah' => 'Perubahan Jadwal Baptisan',
            'selesai' => 'Baptisan Selesai',
            'reminder' => 'Pengingat Baptisan'
        ];

        return new Envelope(
            from: config('mail.from.address'),
            subject: $subjects[$this->type] ?? 'Notifikasi Baptisan Kudus',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.baptisan.notification',
            with: [
                'baptisan' => $this->baptisan,
                'type' => $this->type,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
