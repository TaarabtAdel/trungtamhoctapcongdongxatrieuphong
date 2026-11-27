<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class Recaptcha
{
    public static function enabled(?SiteSetting $setting = null): bool
    {
        $setting ??= SiteSetting::current();

        return (bool) $setting->recaptcha_enabled
            && filled($setting->recaptcha_site_key)
            && filled($setting->recaptcha_secret_key);
    }

    public static function siteKey(?SiteSetting $setting = null): ?string
    {
        $setting ??= SiteSetting::current();

        return self::enabled($setting) ? $setting->recaptcha_site_key : null;
    }

    /**
     * Xác minh token Google reCAPTCHA v2.
     */
    public static function verify(?string $token, ?string $ip = null, ?SiteSetting $setting = null): bool
    {
        $setting ??= SiteSetting::current();

        if (! self::enabled($setting)) {
            // Dev / chưa cấu hình: bỏ qua (không chặn form nội bộ)
            return true;
        }

        if (! filled($token)) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(8)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => MailConfig::decryptSecret($setting->recaptcha_secret_key),
                    'response' => $token,
                    'remoteip' => $ip,
                ]);

            if (! $response->ok()) {
                Log::warning('reCAPTCHA HTTP error', ['status' => $response->status()]);

                return false;
            }

            $json = $response->json();

            return (bool) ($json['success'] ?? false);
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA verify failed: '.$e->getMessage());

            return false;
        }
    }
}
