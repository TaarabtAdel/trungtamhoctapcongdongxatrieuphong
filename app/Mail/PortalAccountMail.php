<?php

namespace App\Mail;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PortalAccountMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public ?string $plainPassword,
        public bool $created,
    ) {}

    public function envelope(): Envelope
    {
        $center = SiteSetting::current()->center_name ?: config('app.name');
        $subject = $this->created
            ? "Tài khoản đăng nhập — {$center}"
            : "Cập nhật mật khẩu — {$center}";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.portal-account',
            with: [
                'user' => $this->user,
                'plainPassword' => $this->plainPassword,
                'created' => $this->created,
                'setting' => SiteSetting::current(),
                'loginUrl' => route('login'),
            ],
        );
    }
}
