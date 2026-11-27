<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;

final class MailConfig
{
    public static function apply(?SiteSetting $setting = null): void
    {
        try {
            $setting ??= SiteSetting::query()->first();
        } catch (\Throwable) {
            return;
        }

        if (! $setting || blank($setting->mail_host)) {
            return;
        }

        Config::set('mail.default', $setting->mail_mailer ?: 'smtp');
        Config::set('mail.mailers.smtp.host', $setting->mail_host);
        Config::set('mail.mailers.smtp.port', (int) ($setting->mail_port ?: 587));
        Config::set('mail.mailers.smtp.username', $setting->mail_username);
        Config::set('mail.mailers.smtp.password', self::decryptSecret($setting->mail_password));
        Config::set('mail.mailers.smtp.encryption', $setting->mail_encryption ?: null);

        $fromAddress = $setting->mail_from_address ?: $setting->email;
        $fromName = $setting->mail_from_name ?: $setting->center_name;
        if ($fromAddress) {
            Config::set('mail.from.address', $fromAddress);
            Config::set('mail.from.name', $fromName ?: config('app.name'));
        }
    }

    public static function encryptSecret(?string $value): ?string
    {
        if (! filled($value)) {
            return null;
        }

        return Crypt::encryptString($value);
    }

    public static function decryptSecret(?string $value): ?string
    {
        if (! filled($value)) {
            return null;
        }
        try {
            return Crypt::decryptString($value);
        } catch (\Throwable) {
            // Giá trị cũ lưu plaintext trước khi mã hóa
            return $value;
        }
    }
}
