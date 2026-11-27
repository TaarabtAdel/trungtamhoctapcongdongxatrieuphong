<?php

namespace App\Support;

use App\Mail\EnrollmentMail;
use App\Models\ClassRoom;
use App\Models\SiteSetting;
use App\Models\Student;
use Illuminate\Support\Facades\Mail;

final class EnrollmentNotifier
{
    /** @param  array<int>  $studentIds */
    public static function notifyMany(ClassRoom $class, array $studentIds): void
    {
        $setting = SiteSetting::current();
        if (! $setting->mail_notify_enrollment) {
            return;
        }

        MailConfig::apply($setting);
        $class->loadMissing('course');

        $students = Student::query()
            ->whereIn('id', $studentIds)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get();

        foreach ($students as $student) {
            try {
                Mail::to($student->email)->send(new EnrollmentMail($student, $class));
            } catch (\Throwable) {
                // bỏ qua lỗi từng người
            }
        }
    }
}
