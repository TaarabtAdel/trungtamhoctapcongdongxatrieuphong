<?php

namespace App\Models;

use App\Support\Slugger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'program_group_id', 'teacher_id', 'slug', 'title', 'mode', 'source', 'delivery', 'access', 'external_url',
        'level', 'subject', 'hours', 'cover', 'summary', 'objectives', 'lessons', 'published', 'views',
    ];

    protected $casts = [
        'objectives' => 'array',
        'lessons' => 'array',
        'published' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Course $course) {
            Slugger::assign($course, 'title', 'slug', 'khoa-hoc');
        });
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function programGroup(): BelongsTo
    {
        return $this->belongsTo(ProgramGroup::class);
    }

    public function coverUrl(): string
    {
        if ($this->cover) {
            if (str_starts_with($this->cover, 'http://') || str_starts_with($this->cover, 'https://')) {
                return $this->cover;
            }

            return asset('storage/'.$this->cover);
        }

        return asset('storage/placeholders/course-cover-800x450.jpg');
    }

    public function isExternal(): bool
    {
        return ($this->source ?? 'noi-bo') === 'ngoai';
    }

    public function isSelfStudy(): bool
    {
        return ($this->delivery ?? 'xep-lop') === 'tu-hoc';
    }

    public function registerUrl(): string
    {
        if ($this->isExternal() && filled($this->external_url)) {
            return (string) $this->external_url;
        }

        return route('register.form', ['course_id' => $this->id]);
    }

    public function registerIsExternal(): bool
    {
        return $this->isExternal() && filled($this->external_url);
    }

    /**
     * CTA chính trên trang khóa học công khai.
     *
     * @return array{label: string, url: ?string, external: bool, needs_auth: bool, disabled: bool, hint: ?string}
     */
    public function primaryCta(): array
    {
        if ($this->registerIsExternal()) {
            return [
                'label' => 'Đăng ký trên website nguồn',
                'url' => (string) $this->external_url,
                'external' => true,
                'needs_auth' => false,
                'disabled' => false,
                'hint' => null,
            ];
        }

        $access = $this->access ?: 'theo-lop';
        $hasLessons = is_array($this->lessons) && count($this->lessons) > 0;

        if (in_array($access, ['cong-khai', 'can-dang-nhap'], true)) {
            if (! $hasLessons) {
                return [
                    'label' => 'Chưa có bài học',
                    'url' => null,
                    'external' => false,
                    'needs_auth' => false,
                    'disabled' => true,
                    'hint' => 'Khóa đang được biên soạn.',
                ];
            }

            return [
                'label' => 'Học ngay',
                'url' => route('student.learn', $this),
                'external' => false,
                'needs_auth' => $access === 'can-dang-nhap',
                'disabled' => false,
                'hint' => $access === 'can-dang-nhap'
                    ? 'Cần đăng nhập hoặc đăng ký tài khoản học viên để học và lưu tiến độ.'
                    : 'Có thể xem nội dung mà không cần đăng nhập.',
            ];
        }

        return [
            'label' => 'Đăng ký khóa này',
            'url' => $this->registerUrl(),
            'external' => false,
            'needs_auth' => false,
            'disabled' => false,
            'hint' => 'Gửi đăng ký — Trung tâm sẽ liên hệ và xếp lớp.',
        ];
    }
}