@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa lịch hoạt động' : 'Thêm lịch hoạt động')
@section('page_title', $item->exists ? 'Sửa lịch hoạt động' : 'Thêm lịch hoạt động')
@section('page_subtitle', '')
@section('page_actions')
  <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
  <a href="{{ route('events.index') }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem /lich ↗</a>
@endsection

@section('content')
@php
  $kindLabels = \App\Support\AdminLabels::eventKinds();
@endphp
<form method="post" action="{{ $item->exists ? route('admin.events.update', $item) : route('admin.events.store') }}" class="wp-edit">
  @csrf @if($item->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-title-wrap">
        <label class="sr-only" for="event_title">Tiêu đề</label>
        <input id="event_title" name="title" class="wp-title-input" value="{{ old('title', $item->title) }}" placeholder="Nhập tiêu đề lịch" required autocomplete="off">
      </div>

      <x-wp-metabox title="Chi tiết">
        <div class="form-group"><label>Địa điểm</label><input name="location" class="form-control" value="{{ old('location', $item->location) }}"></div>
        <div class="form-group"><label>Đối tượng</label><input name="audience" class="form-control" value="{{ old('audience', $item->audience) }}"></div>
        <div class="form-group mb-0"><label>Đơn vị chủ trì</label><input name="host" class="form-control" value="{{ old('host', $item->host) }}"></div>
      </x-wp-metabox>
    </div>

    <aside class="wp-edit__side">
      <x-wp-metabox title="Xuất bản" :publish="true">
        <div class="form-group"><label>Ngày *</label><input type="date" name="event_date" class="form-control" value="{{ old('event_date', optional($item->event_date)->format('Y-m-d')) }}" required></div>
        <div class="form-row">
          <div class="form-group col-6"><label>Bắt đầu</label><input name="start_time" class="form-control" value="{{ old('start_time', $item->start_time) }}" placeholder="08:00"></div>
          <div class="form-group col-6"><label>Kết thúc</label><input name="end_time" class="form-control" value="{{ old('end_time', $item->end_time) }}" placeholder="11:00"></div>
        </div>
        <div class="wp-publish-actions">
          <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
          <button class="btn btn-primary btn-sm" type="submit">Lưu lịch</button>
        </div>
      </x-wp-metabox>

      <x-wp-metabox title="Loại lịch">
        <div class="form-group mb-0">
          <label>Loại</label>
          <select name="kind" class="form-control select2">
            @foreach($kindLabels as $k => $label)
              <option value="{{ $k }}" @selected(old('kind',$item->kind)==$k)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
      </x-wp-metabox>
    </aside>
  </div>
</form>
@endsection
