<?php

namespace App\Notifications;

use App\Models\SiteSetting;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $setting = SiteSetting::current();
        $center = $setting->center_name ?: config('app.name');
        $minutes = (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

        return (new MailMessage)
            ->subject("Đặt lại mật khẩu — {$center}")
            ->greeting('Xin chào '.($notifiable->name ?: '').'!')
            ->line("Bạn nhận được email này vì hệ thống nhận được yêu cầu đặt lại mật khẩu tài khoản tại {$center}.")
            ->action('Đặt lại mật khẩu', $url)
            ->line("Liên kết này sẽ hết hạn sau {$minutes} phút.")
            ->line('Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.')
            ->salutation('Trân trọng, '.$center);
    }
}
