<?php

namespace App\Support;

use App\Mail\FeedbackReplyMail;
use App\Models\FeedbackMessage;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

final class FeedbackReplyNotifier
{
    public static function send(FeedbackMessage $feedback): bool
    {
        $email = trim((string) $feedback->email);
        if ($email === '' || blank($feedback->reply)) {
            return false;
        }

        $setting = SiteSetting::current();
        MailConfig::apply($setting);

        try {
            Mail::to($email)->send(new FeedbackReplyMail($feedback));
            $feedback->forceFill(['reply_mailed_at' => now()])->saveQuietly();

            return true;
        } catch (\Throwable $e) {
            Log::warning('feedback_reply_mail_failed', [
                'feedback_id' => $feedback->id,
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
