<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as VerifyEmailBase;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use App\Models\WebSetting;

class CustomVerifyEmail extends VerifyEmailBase
{
    use Queueable;

    /**
     * Build the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);
        $webSetting = WebSetting::where('is_active', true)->first();

        // Default values jika web setting belum ada
        $appName = $webSetting->app_name ?? 'GMIT Pelita Kasih';
        $tagline = $webSetting->tagline ?? 'Melayani dengan Kasih, Bersama dalam Iman';
        $logoPath = $webSetting->logo_path ?? null;

        return (new MailMessage)
            ->subject("Verifikasi Email Anda - {$appName}")
            ->greeting("Selamat Datang di {$appName}!")
            ->line("Terima kasih telah mendaftar di website {$appName}.")
            ->line('Untuk melengkapi proses pendaftaran, silakan verifikasi alamat email Anda dengan mengklik tombol di bawah ini:')
            ->action('Verifikasi Email Saya', $verificationUrl)
            ->line('Link verifikasi ini akan berakhir dalam 60 menit.')
            ->line('Jika Anda tidak mendaftar di website kami, tidak ada tindakan lebih lanjut yang diperlukan.')
            ->salutation('Tuhan memberkati,')
            ->salutation("Tim {$appName}")
            ->view('emails.verify-email', [
                'user' => $notifiable,
                'verificationUrl' => $verificationUrl,
                'webSetting' => $webSetting,
                'appName' => $appName,
                'tagline' => $tagline,
                'logoPath' => $logoPath,
            ]);
    }

    /**
     * Get the verification URL for the given notifiable.
     */
    protected function verificationUrl($notifiable)
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }
}
