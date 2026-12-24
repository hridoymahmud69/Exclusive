<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class AdminInvitation extends AdminResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your '.config('app.name').' administrator account')
            ->line('An administrator account has been created for you.')
            ->action('Set your password', $this->resetUrl($notifiable))
            ->line('This link expires in '.config('auth.passwords.admins.expire').' minutes. After that, use "Forgot password" on the admin login page to get a new one.');
    }
}
