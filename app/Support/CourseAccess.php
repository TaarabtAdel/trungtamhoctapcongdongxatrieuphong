<?php

namespace App\Support;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

final class CourseAccess
{
    public const ACCESS_PUBLIC = 'cong-khai';

    public const ACCESS_LOGIN = 'can-dang-nhap';

    public const ACCESS_CLASS = 'theo-lop';

    public static function accessKey(Course $course): string
    {
        $key = $course->access ?: self::ACCESS_CLASS;

        return in_array($key, [self::ACCESS_PUBLIC, self::ACCESS_LOGIN, self::ACCESS_CLASS], true)
            ? $key
            : self::ACCESS_CLASS;
    }

    public static function isSelfServe(Course $course): bool
    {
        $access = self::accessKey($course);

        return $access === self::ACCESS_PUBLIC || $access === self::ACCESS_LOGIN;
    }

    public static function needsLogin(Course $course): bool
    {
        return self::accessKey($course) !== self::ACCESS_PUBLIC;
    }

    public static function studentCanLearn(?User $user, Course $course): bool
    {
        $access = self::accessKey($course);

        if ($access === self::ACCESS_PUBLIC) {
            return true;
        }

        if (! $user || $user->role !== 'student' || ! $user->student) {
            return false;
        }

        if ($access === self::ACCESS_LOGIN) {
            return true;
        }

        // theo-lop: trong lớp hoặc đã có tiến độ (tiếp tục học)
        $student = $user->student;
        $inClass = PortalScope::studentClasses($user)->pluck('course_id')->contains($course->id);
        $hasProgress = (bool) CourseProgressTracker::for($student, $course);

        return $inClass || $hasProgress;
    }

    /**
     * @return RedirectResponse|null Redirect login nếu cần; null nếu được phép tiếp tục
     */
    public static function gate(?User $user, Course $course): ?RedirectResponse
    {
        if (self::studentCanLearn($user, $course)) {
            return null;
        }

        if (self::needsLogin($course) && ! $user) {
            return redirect()
                ->guest(route('login'))
                ->with('error', 'Vui lòng đăng nhập hoặc đăng ký tài khoản học viên để học khóa này.');
        }

        abort(403, 'Bạn chưa được cấp quyền học khóa này. Nếu đây là khóa xếp lớp, hãy đăng ký và chờ Trung tâm xếp lớp.');
    }

    public static function canTrackProgress(?User $user, Course $course): bool
    {
        return $user
            && $user->role === 'student'
            && $user->student
            && self::studentCanLearn($user, $course);
    }
}
