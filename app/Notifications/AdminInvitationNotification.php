<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminInvitationNotification extends Notification
{
    use Queueable;

    /**
     * Create a new administrator invitation notification instance.
     */
    public function __construct(
        #[\SensitiveParameter] public readonly string $token,
        public readonly ?string $invitedByName = null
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
        $actionUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));
        $expireMinutes = (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

        return (new MailMessage)
            ->subject('Undangan Administrator — Yayasan Himmatun Ayat Bandung')
            ->view([
                'html' => 'emails.auth.admin-invitation',
                'text' => 'emails.auth.admin-invitation-text',
            ], [
                'user' => $notifiable,
                'actionUrl' => $actionUrl,
                'expireMinutes' => $expireMinutes,
                'invitedByName' => $this->invitedByName,
                'whatsappAdmin' => (string) config('app.whatsapp_admin', '6285862033063'),
            ]);
    }
}
