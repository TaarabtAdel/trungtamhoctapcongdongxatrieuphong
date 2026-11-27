<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Http\Controllers\Controller;
use App\Models\FeedbackMessage;
use App\Support\AdminList;
use App\Support\FeedbackReplyNotifier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(FeedbackMessage::query(), $request, ['title', 'full_name', 'phone', 'email', 'kind'])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.feedback.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => FeedbackMessage::onlyTrashed()->count(),
        ]);
    }

    public function edit(FeedbackMessage $feedback): View
    {
        return view('admin.feedback.form', ['item' => $feedback]);
    }

    public function update(Request $request, FeedbackMessage $feedback)
    {
        $data = $request->validate([
            'status' => ['required', 'in:moi,dang-xu-ly,da-tra-loi'],
            'reply' => ['nullable', 'string', 'max:20000'],
            'send_reply_email' => ['sometimes', 'boolean'],
        ]);
        $data['reply'] = \App\Support\HtmlSanitizer::clean($data['reply'] ?? '');
        $sendMail = $request->boolean('send_reply_email');
        unset($data['send_reply_email']);

        if (filled($data['reply']) && $data['status'] === 'moi') {
            $data['status'] = 'da-tra-loi';
        }
        if (filled($data['reply']) && blank($feedback->replied_at)) {
            $data['replied_at'] = now();
        }

        $feedback->update($data);
        $feedback->refresh();

        $flashKey = 'success';
        $message = 'Đã cập nhật phản hồi.';
        if ($sendMail && filled($feedback->email) && filled($feedback->reply)) {
            $sent = FeedbackReplyNotifier::send($feedback);
            if ($sent) {
                $message = 'Đã cập nhật và gửi email trả lời tới '.$feedback->email.'.';
            } else {
                $flashKey = 'error';
                $message = 'Đã lưu phản hồi nhưng gửi email thất bại. Kiểm tra cấu hình SMTP.';
            }
        } elseif ($sendMail && blank($feedback->email)) {
            $message = 'Đã lưu phản hồi. Không gửi email vì người gửi chưa để địa chỉ.';
        }

        return redirect()->route('admin.feedback.index')->with($flashKey, $message);
    }

    public function destroy(FeedbackMessage $feedback)
    {
        $feedback->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return FeedbackMessage::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.feedback.index';
    }
}
