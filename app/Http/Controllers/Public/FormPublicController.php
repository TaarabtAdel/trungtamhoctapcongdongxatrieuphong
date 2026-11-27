<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\FeedbackMessage;
use App\Models\Registration;
use App\Models\SurveyResponse;
use App\Rules\RecaptchaRule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FormPublicController extends Controller
{
    public function registerForm(): View
    {
        return view('public.forms.register', [
            'courses' => Course::query()->where('published', true)->orderBy('title')->get(),
        ]);
    }

    public function registerStore(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:190'],
            'birth_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'village' => ['nullable', 'string', 'max:120'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'topic' => ['nullable', 'string', 'max:255'],
            'preferred_mode' => ['nullable', 'in:truc-tuyen,truc-tiep,ket-hop'],
            'preferred_time' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:2000'],
            'g-recaptcha-response' => [new RecaptchaRule],
        ]);
        unset($data['g-recaptcha-response']);
        $data['email'] = filled($data['email'] ?? null) ? strtolower(trim($data['email'])) : null;
        $data['status'] = 'moi';
        Registration::query()->create($data);

        return back()->with(
            'success',
            'Đã gửi đăng ký. Trung tâm sẽ liên hệ sớm.'.(filled($data['email']) ? ' Thông báo xếp lớp sẽ gửi về email của bạn.' : '')
        );
    }

    public function surveyForm(): View
    {
        return view('public.forms.survey');
    }

    public function surveyStore(Request $request)
    {
        $data = $request->validate([
            'age_group' => ['nullable', 'string', 'max:80'],
            'topics' => ['nullable', 'array', 'max:20'],
            'topics.*' => ['string', 'max:80'],
            'time_slots' => ['nullable', 'array', 'max:10'],
            'time_slots.*' => ['string', 'max:40'],
            'mode' => ['nullable', 'in:truc-tuyen,truc-tiep,ket-hop'],
            'suggestion' => ['nullable', 'string', 'max:2000'],
            'g-recaptcha-response' => [new RecaptchaRule],
        ]);
        unset($data['g-recaptcha-response']);
        SurveyResponse::query()->create($data);

        return back()->with('success', 'Cảm ơn bạn đã tham gia khảo sát.');
    }

    public function feedbackForm(): View
    {
        return view('public.forms.feedback');
    }

    public function feedbackStore(Request $request)
    {
        $data = $request->validate([
            'kind' => ['required', 'in:phan-anh,gop-y,bao-cao-vien,cong-tac-vien'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:190'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:5000'],
            'g-recaptcha-response' => [new RecaptchaRule],
        ]);
        unset($data['g-recaptcha-response']);
        $data['email'] = filled($data['email'] ?? null) ? strtolower(trim($data['email'])) : null;
        $data['status'] = 'moi';
        FeedbackMessage::query()->create($data);

        return back()->with('success', 'Đã gửi phản ánh / góp ý.'.(filled($data['email']) ? ' Kết quả trả lời sẽ gửi về email của bạn.' : ''));
    }
}
