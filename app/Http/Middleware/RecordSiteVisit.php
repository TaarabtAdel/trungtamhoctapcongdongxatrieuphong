<?php

namespace App\Http\Middleware;

use App\Support\VisitTracker;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordSiteVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET')) {
            return $response;
        }
        if ($request->ajax() || $request->expectsJson()) {
            return $response;
        }
        $path = trim($request->path(), '/');
        if ($path !== '' && (
            str_starts_with($path, 'quan-tri')
            || str_starts_with($path, 'giao-vien')
            || str_starts_with($path, 'hoc-vien')
            || str_starts_with($path, 'hoc/')
            || str_starts_with($path, 'dang-nhap')
            || str_starts_with($path, 'dang-xuat')
            || str_starts_with($path, 'livewire')
            || str_starts_with($path, 'storage')
            || str_starts_with($path, '_')
        )) {
            return $response;
        }

        // Một lượt / phiên / ngày (tránh tăng ảo khi F5 liên tục cùng tab)
        $key = 'site_visit_counted_'.now()->toDateString();
        if (! $request->session()->get($key)) {
            try {
                VisitTracker::hit();
                $request->session()->put($key, true);
            } catch (\Throwable) {
                // DB chưa sẵn sàng
            }
        }

        return $response;
    }
}
