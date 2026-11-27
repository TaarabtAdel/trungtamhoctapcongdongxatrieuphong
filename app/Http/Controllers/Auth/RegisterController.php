<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Rules\RecaptchaRule;
use App\Support\Phone;
use App\Support\PortalAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:120',
                Rule::unique('users', 'email'),
                Rule::unique('students', 'email'),
            ],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'gender' => ['nullable', 'in:Nam,Nữ'],
            'birth_year' => ['nullable', 'integer', 'min:1940', 'max:'.((int) date('Y'))],
            'village' => ['nullable', 'string', 'max:255'],
            'g-recaptcha-response' => [new RecaptchaRule],
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Email này đã được dùng. Hãy đăng nhập hoặc quên mật khẩu.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ], [
            'name' => 'họ tên',
            'email' => 'email',
            'phone' => 'điện thoại',
            'password' => 'mật khẩu',
        ]);

        $phone = Phone::digits($data['phone']);
        if (! Phone::looksLikePhone($phone)) {
            return back()->withInput()->withErrors(['phone' => 'Số điện thoại không hợp lệ.']);
        }

        $phoneTaken = User::query()
            ->where(function ($q) use ($phone, $data) {
                $q->where('phone', $phone)
                    ->orWhere('phone', $data['phone']);
            })
            ->exists()
            || Student::query()
                ->where(function ($q) use ($phone, $data) {
                    $q->where('phone', $phone)
                        ->orWhere('phone', $data['phone']);
                })
                ->exists();

        if ($phoneTaken) {
            return back()->withInput()->withErrors(['phone' => 'Số điện thoại này đã được dùng.']);
        }

        $user = DB::transaction(function () use ($data, $phone) {
            $student = Student::query()->create([
                'name' => $data['name'],
                'email' => strtolower(trim($data['email'])),
                'phone' => $phone,
                'gender' => $data['gender'] ?? 'Nam',
                'birth_year' => $data['birth_year'] ?? null,
                'village' => $data['village'] ?? null,
                'joined_at' => now()->toDateString(),
            ]);

            $result = PortalAccount::syncStudent($student, $data['password'], true);
            abort_unless($result['user'], 500, 'Không tạo được tài khoản.');

            return $result['user'];
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->intended(route('student.dashboard'))
            ->with('success', 'Đã tạo tài khoản học viên. Bạn có thể bắt đầu học ngay.');
    }
}
