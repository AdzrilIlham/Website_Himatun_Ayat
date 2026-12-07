<?php

namespace App\Notifications;

use App\Services\EmailOtpService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailOtpNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     * Note: We do not log OTP values.
     */
    public function __construct(
        public readonly string $otpCode,
        public readonly string $purposeDescription = 'verifikasi perangkat'
    ) {}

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
        return (new MailMessage)
            ->subject('Kode Keamanan OTP — Yayasan Himmatun Ayat Bandung')
            ->view([
                'html' => 'emails.auth.email-otp',
                'text' => 'emails.auth.email-otp-text',
            ], [
                'user' => $notifiable,
                'otpCode' => $this->otpCode,
                'purposeDescription' => $this->purposeDescription,
                'expireMinutes' => EmailOtpService::EXPIRY_MINUTES,
                'maxAttempts' => EmailOtpService::MAX_ATTEMPTS,
                'whatsappAdmin' => (string) config('app.whatsapp_admin', '6285862033063'),
            ]);
    }
}
