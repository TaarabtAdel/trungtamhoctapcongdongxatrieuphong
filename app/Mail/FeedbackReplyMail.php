<?php

namespace App\Mail;

use App\Models\FeedbackMessage;
use App\Models\SiteSetting;
use App\Support\AdminLabels;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FeedbackReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public FeedbackMessage $feedback) {}

    public function envelope(): Envelope
    {
        $center = SiteSetting::current()->center_name ?: config('app.name');
        $subjectTitle = $this->feedback->title ?: 'Phản hồi góp ý';

        return new Envelope(subject: "Trả lời: {$subjectTitle} — {$center}");
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.feedback-reply',
            with: [
                'feedback' => $this->feedback,
                'setting' => SiteSetting::current(),
                'kindLabel' => AdminLabels::feedbackKind($this->feedback->kind),
                'homeUrl' => route('home'),
            ],
        );
    }
}
