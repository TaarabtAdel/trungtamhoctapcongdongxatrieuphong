<x-mail::message>
# Phản hồi từ {{ $setting->center_name }}

Xin chào **{{ $feedback->full_name }}**,

Trung tâm đã trả lời nội dung bạn gửi về **{{ $kindLabel }}**.

**Tiêu đề:** {{ $feedback->title }}

@if ($feedback->content)
**Nội dung bạn gửi:**  
{{ \Illuminate\Support\Str::limit(strip_tags($feedback->content), 500) }}
@endif

---

**Nội dung trả lời:**

{!! $feedback->reply !!}

---

Nếu cần trao đổi thêm, vui lòng liên hệ
@if ($setting->hotline)
 hotline **{{ $setting->hotline }}**
@endif
@if ($setting->email)
 hoặc email **{{ $setting->email }}**
@endif.

<x-mail::button :url="$homeUrl">
Về trang chủ
</x-mail::button>

Trân trọng,<br>
{{ $setting->center_name }}
</x-mail::message>
