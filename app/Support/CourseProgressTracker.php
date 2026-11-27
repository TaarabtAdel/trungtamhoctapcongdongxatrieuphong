<?php

namespace App\Support;

use App\Models\Course;
use App\Models\CourseProgress;
use App\Models\Student;

class CourseProgressTracker
{
    public static function enroll(Student $student, Course $course): CourseProgress
    {
        return CourseProgress::query()->firstOrCreate(
            ['student_id' => $student->id, 'course_id' => $course->id],
            [
                'enrolled_at' => now(),
                'completed_lessons' => [],
                'scores' => [],
            ]
        );
    }

    public static function for(Student $student, Course $course): ?CourseProgress
    {
        return CourseProgress::query()
            ->where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->first();
    }

    public static function percent(CourseProgress $progress, Course $course): int
    {
        $total = count($course->lessons ?? []);
        if ($total === 0) {
            return 0;
        }
        $done = count($progress->completed_lessons ?? []);

        return (int) round(($done / $total) * 100);
    }

    public static function nextLessonId(CourseProgress $progress, Course $course): ?string
    {
        $done = $progress->completed_lessons ?? [];
        foreach ($course->lessons ?? [] as $lesson) {
            $id = (string) ($lesson['id'] ?? '');
            if ($id !== '' && ! in_array($id, $done, true)) {
                return $id;
            }
        }

        return null;
    }

    public static function markLessonDone(
        Student $student,
        Course $course,
        string $lessonId,
        ?int $score = null
    ): CourseProgress {
        $progress = self::enroll($student, $course);
        $completed = array_values(array_unique(array_map('strval', $progress->completed_lessons ?? [])));
        $scores = $progress->scores ?? [];

        $lesson = collect($course->lessons ?? [])->first(fn ($l) => (string) ($l['id'] ?? '') === $lessonId);
        $type = $lesson['type'] ?? 'document';

        if ($type === 'quiz') {
            if ($score === null) {
                return $progress;
            }
            $best = max((int) ($scores[$lessonId] ?? 0), $score);
            $scores[$lessonId] = $best;
            if ($best >= 60 && ! in_array($lessonId, $completed, true)) {
                $completed[] = $lessonId;
            }
        } else {
            if (! in_array($lessonId, $completed, true)) {
                $completed[] = $lessonId;
            }
            if ($score !== null) {
                $scores[$lessonId] = $score;
            }
        }

        $progress->update([
            'completed_lessons' => $completed,
            'scores' => $scores,
            'last_lesson_id' => $lessonId,
            'last_access' => now(),
        ]);

        return $progress->fresh();
    }

    public static function averageScore(CourseProgress $progress): ?float
    {
        $scores = array_values(array_filter($progress->scores ?? [], fn ($v) => is_numeric($v)));
        if ($scores === []) {
            return null;
        }

        return round(array_sum($scores) / count($scores), 1);
    }
}
