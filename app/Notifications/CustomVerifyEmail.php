<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomVerifyEmail extends VerifyEmail
{
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Verifikasi Email Akun Anda')
            ->greeting('Halo, ' . $notifiable->name . '! 👋')
            ->line('Terima kasih telah melakukan registrasi.')
            ->line('Klik tombol di bawah ini untuk memverifikasi email dan mengaktifkan akun Anda.')
            ->action('Verifikasi Email', $this->verificationUrl($notifiable))
            ->line('Jika Anda tidak membuat akun, abaikan email ini.');
    }
}
