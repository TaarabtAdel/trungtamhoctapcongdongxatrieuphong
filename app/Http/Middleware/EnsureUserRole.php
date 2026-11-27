<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * @param  Closure(Request): Response  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (! $user || ! in_array($user->role, $roles, true)) {
            if ($user) {
                return redirect()->to($user->homePath())
                    ->with('error', 'Bạn không có quyền truy cập khu vực này.');
            }

            return redirect()->route('login')->with('error', 'Bạn cần đăng nhập.');
        }

        return $next($request);
    }
}
