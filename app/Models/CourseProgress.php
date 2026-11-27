<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseProgress extends Model
{
    public $timestamps = false;

    protected $table = 'course_progress';

    protected $fillable = [
        'student_id', 'course_id', 'enrolled_at', 'completed_lessons', 'scores', 'last_lesson_id', 'last_access',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
        'last_access' => 'datetime',
        'completed_lessons' => 'array',
        'scores' => 'array',
    ];
}