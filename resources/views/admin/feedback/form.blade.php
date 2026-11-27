@extends('admin.layouts.app')
@section('title', 'Trả lời góp ý')
@section('page_title', 'Trả lời góp ý')
@section('page_actions')
  <a href="{{ route('admin.feedback.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
@endsection

@section('content')
@php
  $statusLabels = ['moi' => 'Mới', 'dang-xu-ly' => 'Đang xử lý', 'da-tra-loi' => 'Đã trả lời'];
  $hasEmail = filled($item->email);
@endphp
<form method="post" action="{{ route('admin.feedback.update', $item) }}">@csrf @method('PUT')
<div class="card card-panel"><div class="card-body">
  <p class="mb-1">
    <strong>{{ $item->title }}</strong>
    · {{ \App\Support\AdminLabels::feedbackKind($item->kind) }}
    · {{ $item->full_name }}
    @if($item->phone) ({{ $item->phone }}) @endif
  </p>
  <p class="small text-muted mb-3">
    Email:
    @if($hasEmail)
      <a href="mailto:{{ $item->email }}">{{ $item->email }}</a>
      @if($item->reply_mailed_at)
        · Đã gửi mail {{ $item->reply_mailed_at->format('d/m/Y H:i') }}
      @endif
    @else
      <em>Không có</em> — người gửi không để email nhận kết quả
    @endif
  </p>
  <div class="p-3 bg-light border rounded mb-3">{{ $item->content }}</div>
  <div class="form-group"><label>Trạng thái</label>
    <select name="status" class="form-control select2">
      @foreach($statusLabels as $s => $label)
        <option value="{{ $s }}" @selected(old('status', $item->status)==$s)>{{ $label }}</option>
      @endforeach
    </select>
  </div>
  <div class="form-group"><label>Nội dung trả lời</label><textarea name="reply" class="form-control rich-editor">{{ old('reply', $item->reply) }}</textarea></div>
  <div class="form-check mb-0">
    <input type="checkbox" class="form-check-input" name="send_reply_email" value="1" id="send_reply_email"
      @checked(old('send_reply_email', $hasEmail))
      @disabled(! $hasEmail)>
    <label class="form-check-label" for="send_reply_email">
      Gửi email nội dung trả lời
      @if($hasEmail) tới <strong>{{ $item->email }}</strong>@endif
    </label>
  </div>
</div></div>
<button class="btn btn-primary">Lưu</button>
</form>
@endsection
@push('scripts')<script>document.addEventListener('DOMContentLoaded',()=>tthtcdInitEditor());</script>@endpush
