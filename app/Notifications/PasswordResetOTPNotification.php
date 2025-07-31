<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\WebSetting;

class PasswordResetOTPNotification extends Notification
{
    use Queueable;

    public $otp;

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
            ->subject("Kode OTP Reset Password - {$appName}")
            ->view('emails.password-reset-otp', [
                'otp' => $this->otp,
                'user' => $notifiable,
                'siteName' => $appName, // Untuk backward compatibility
                'appName' => $appName,
                'tagline' => $tagline,
                'logoPath' => $logoPath,
                'webSetting' => $webSetting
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
