<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($data['login']);
        $user = $this->findUser($login);

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->with('error', 'Email / số điện thoại hoặc mật khẩu không đúng.');
        }

        if (! in_array($user->role, ['admin', 'reviewer', 'teacher', 'student'], true)) {
            return back()->with('error', 'Tài khoản không được phép đăng nhập.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended($user->homePath());
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function findUser(string $login): ?User
    {
        if (Phone::looksLikeEmail($login)) {
            return User::query()->where('email', strtolower($login))->first();
        }

        $digits = Phone::digits($login);
        if ($digits === '') {
            return User::query()->where('email', strtolower($login))->first();
        }

        return User::query()
            ->where(function ($q) use ($login, $digits) {
                $q->where('phone', $login)
                    ->orWhere('phone', $digits)
                    ->orWhereRaw(
                        "REPLACE(REPLACE(REPLACE(IFNULL(phone,''),' ',''),'-',''),'.','') = ?",
                        [$digits]
                    );
            })
            ->first();
    }
}
