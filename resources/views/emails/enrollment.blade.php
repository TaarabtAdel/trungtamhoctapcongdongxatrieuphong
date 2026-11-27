<x-mail::message>
# Ghi danh lớp học

Xin chào **{{ $student->name }}**,

Bạn đã được ghi danh vào lớp **{{ $classRoom->name }}**
@if ($classRoom->course)
(khóa: {{ $classRoom->course->title }})
@endif
tại **{{ $setting->center_name }}**.

@if ($scheduleText)
**Lịch học:** {{ $scheduleText }}
@endif
@if ($classRoom->location)
**Địa điểm:** {{ $classRoom->location }}
@endif

<x-mail::button :url="$portalUrl">
Vào cổng học viên
</x-mail::button>

Trân trọng,<br>
{{ $setting->center_name }}
</x-mail::message>
