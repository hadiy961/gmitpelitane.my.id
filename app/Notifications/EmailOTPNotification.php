<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\WebSetting;

class EmailOTPNotification extends Notification
{
    use Queueable;

    protected $otp;

    /**
     * Create a new notification instance.
     */
    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $webSetting = WebSetting::where('is_active', true)->first();

        // Default values jika web setting belum ada
        $appName = $webSetting->app_name ?? 'GMIT Pelita Kasih';
        $tagline = $webSetting->tagline ?? 'Melayani dengan Kasih, Bersama dalam Iman';
        $logoPath = $webSetting->logo_path ?? null;

        return (new MailMessage)
            ->subject("Kode Verifikasi Email - {$appName}")
            ->view('emails.otp-email', [
                'user' => $notifiable,
                'otp' => $this->otp,
                'webSetting' => $webSetting,
                'appName' => $appName,
                'tagline' => $tagline,
                'logoPath' => $logoPath,
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
