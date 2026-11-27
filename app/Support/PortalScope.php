<?php

namespace App\Support;

use App\Models\ClassRoom;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Collection;

class PortalScope
{
    public static function teacherId(User $user): ?int
    {
        return $user->teacher_id ? (int) $user->teacher_id : null;
    }

    public static function studentId(User $user): ?int
    {
        return $user->student_id ? (int) $user->student_id : null;
    }

    /** @return Collection<int, ClassRoom> */
    public static function teacherClasses(User $user): Collection
    {
        $tid = self::teacherId($user);
        if (! $tid) {
            return collect();
        }

        return ClassRoom::query()
            ->with('course')
            ->where('teacher_id', $tid)
            ->orderByDesc('start_date')
            ->get();
    }

    /** @return Collection<int, ClassRoom> */
    public static function studentClasses(User $user): Collection
    {
        $sid = self::studentId($user);
        if (! $sid) {
            return collect();
        }

        return ClassRoom::query()
            ->with(['course', 'teacher'])
            ->orderByDesc('start_date')
            ->get()
            ->filter(fn (ClassRoom $c) => in_array($sid, array_map('intval', $c->student_ids ?? []), true))
            ->values();
    }

    /** @return list<int> */
    public static function teacherStudentIds(User $user): array
    {
        $ids = [];
        foreach (self::teacherClasses($user) as $class) {
            foreach ($class->student_ids ?? [] as $id) {
                $ids[] = (int) $id;
            }
        }

        return array_values(array_unique($ids));
    }

    /** @return Collection<int, Student> */
    public static function teacherStudents(User $user): Collection
    {
        $ids = self::teacherStudentIds($user);
        if ($ids === []) {
            return collect();
        }

        return Student::query()->whereIn('id', $ids)->orderBy('name')->get();
    }

    /** @return Collection<int, Course> */
    public static function teacherCourses(User $user): Collection
    {
        $tid = self::teacherId($user);
        if (! $tid) {
            return collect();
        }

        return Course::query()->where('teacher_id', $tid)->orderBy('title')->get();
    }

    /** @return Collection<int, ClassSession> */
    public static function upcomingSessionsForClasses(Collection $classes, int $limit = 8): Collection
    {
        $classIds = $classes->pluck('id')->all();
        if ($classIds === []) {
            return collect();
        }

        return ClassSession::query()
            ->with('classRoom.course')
            ->whereIn('class_id', $classIds)
            ->whereDate('session_date', '>=', now()->toDateString())
            ->orderBy('session_date')
            ->limit($limit)
            ->get();
    }

    public static function attendanceRate(Collection $sessions, int $studentId): ?int
    {
        if ($sessions->isEmpty()) {
            return null;
        }
        $present = 0;
        foreach ($sessions as $session) {
            $mark = $session->attendance[$studentId]
                ?? $session->attendance[(string) $studentId]
                ?? null;
            if (in_array($mark, ['co-mat', 'muon'], true)) {
                $present++;
            }
        }

        return (int) round(($present / $sessions->count()) * 100);
    }
}
