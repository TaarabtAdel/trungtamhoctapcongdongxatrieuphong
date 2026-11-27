<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** @deprecated Dùng middleware role:admin,reviewer */
class EnsureStaffUser
{
    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! in_array($user->role, ['admin', 'reviewer'], true)) {
            return redirect()->route('login')->with('error', 'Bạn cần đăng nhập tài khoản quản trị.');
        }

        return $next($request);
    }
}
