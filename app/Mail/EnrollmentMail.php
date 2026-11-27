<?php

namespace App\Mail;

use App\Models\ClassRoom;
use App\Models\SiteSetting;
use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnrollmentMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Student $student,
        public ClassRoom $classRoom,
    ) {}

    public function envelope(): Envelope
    {
        $center = SiteSetting::current()->center_name ?: config('app.name');

        return new Envelope(subject: "Bạn đã được ghi danh lớp — {$center}");
    }

    public function content(): Content
    {
        $class = $this->classRoom;
        $parts = [];
        if (is_array($class->weekdays) && $class->weekdays !== []) {
            $parts[] = 'Thứ '.implode(', ', $class->weekdays);
        }
        if ($class->start_time || $class->end_time) {
            $parts[] = trim(($class->start_time ?? '').'–'.($class->end_time ?? ''), '–');
        }
        if ($class->start_date) {
            $parts[] = 'từ '.$class->start_date->format('d/m/Y');
        }

        return new Content(
            markdown: 'emails.enrollment',
            with: [
                'student' => $this->student,
                'classRoom' => $class,
                'scheduleText' => implode(' · ', array_filter($parts)),
                'setting' => SiteSetting::current(),
                'portalUrl' => route('student.dashboard'),
            ],
        );
    }
}
