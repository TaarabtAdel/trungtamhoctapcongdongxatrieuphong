<?php

namespace App\Support;

use App\Mail\PortalAccountMail;
use App\Models\SiteSetting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

final class PortalAccount
{
    /**
     * Đồng bộ tài khoản User cho giáo viên.
     *
     * @return array{user: ?User, plain_password: ?string, created: bool}
     */
    public static function syncTeacher(Teacher $teacher, ?string $password = null, bool $notify = true): array
    {
        return self::sync(
            role: 'teacher',
            foreignKey: 'teacher_id',
            foreignId: (int) $teacher->id,
            name: (string) $teacher->name,
            email: $teacher->email,
            phone: $teacher->phone,
            password: $password,
            notify: $notify,
        );
    }

    /**
     * @return array{user: ?User, plain_password: ?string, created: bool}
     */
    public static function syncStudent(Student $student, ?string $password = null, bool $notify = true): array
    {
        return self::sync(
            role: 'student',
            foreignKey: 'student_id',
            foreignId: (int) $student->id,
            name: (string) $student->name,
            email: $student->email,
            phone: $student->phone,
            password: $password,
            notify: $notify,
        );
    }

    /**
     * @return array{user: ?User, plain_password: ?string, created: bool}
     */
    private static function sync(
        string $role,
        string $foreignKey,
        int $foreignId,
        string $name,
        ?string $email,
        ?string $phone,
        ?string $password,
        bool $notify,
    ): array {
        $email = filled($email) ? strtolower(trim($email)) : null;
        $phone = filled($phone) ? trim($phone) : null;

        if (! $email && ! $phone) {
            return ['user' => null, 'plain_password' => null, 'created' => false];
        }

        $user = User::query()->where($foreignKey, $foreignId)->first();
        if (! $user && $email) {
            $user = User::query()->where('email', $email)->first();
        }

        $created = false;
        $plain = null;

        if (! $user) {
            if (! $email) {
                // Cần email để tạo User (unique) + đặt lại mật khẩu
                return ['user' => null, 'plain_password' => null, 'created' => false];
            }
            $plain = filled($password) ? $password : Str::password(10);
            $user = new User([
                'email' => $email,
                'role' => $role,
                $foreignKey => $foreignId,
            ]);
            $user->password = $plain;
            $created = true;
        } else {
            if (filled($password)) {
                $plain = $password;
                $user->password = $plain;
            }
            if ($email && $user->email !== $email) {
                $user->email = $email;
            }
        }

        $user->name = $name;
        $user->display_name = $name;
        $user->role = $role;
        $user->phone = $phone;
        $user->{$foreignKey} = $foreignId;
        $user->save();

        if ($notify && $user->email && ($created || $plain)) {
            self::notifyAccount($user, $plain, $created);
        }

        return ['user' => $user, 'plain_password' => $plain, 'created' => $created];
    }

    public static function notifyAccount(User $user, ?string $plainPassword, bool $created): void
    {
        $setting = SiteSetting::current();
        if (! $setting->mail_notify_account) {
            return;
        }
        if (! $user->email) {
            return;
        }

        try {
            MailConfig::apply($setting);
            Mail::to($user->email)->send(new PortalAccountMail($user, $plainPassword, $created));
        } catch (\Throwable) {
            // Không chặn lưu hồ sơ nếu SMTP lỗi
        }
    }
}
