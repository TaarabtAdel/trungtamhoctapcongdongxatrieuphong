<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\MailConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailTestController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'test_email' => ['required', 'email'],
        ]);

        $setting = SiteSetting::current();
        MailConfig::apply($setting);

        if (blank($setting->mail_host) && ($setting->mail_mailer ?: 'smtp') === 'smtp') {
            return redirect()
                ->route('admin.settings.edit', ['tab' => 'email'])
                ->with('error', 'Chưa cấu hình SMTP (host). Lưu cấu hình email trước khi gửi thử.');
        }

        try {
            $center = $setting->center_name ?: config('app.name');
            Mail::raw(
                "Đây là email kiểm tra cấu hình SMTP từ hệ thống {$center}.\nThời gian: ".now()->format('d/m/Y H:i:s'),
                function ($message) use ($data, $center) {
                    $message->to($data['test_email'])
                        ->subject("Kiểm tra email — {$center}");
                }
            );
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.settings.edit', ['tab' => 'email'])
                ->with('error', 'Gửi thử thất bại: '.$e->getMessage());
        }

        return redirect()
            ->route('admin.settings.edit', ['tab' => 'email'])
            ->with('success', 'Đã gửi email thử tới '.$data['test_email'].'.');
    }
}
