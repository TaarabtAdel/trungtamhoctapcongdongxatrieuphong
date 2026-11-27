@extends('admin.layouts.app')
@section('title', 'Đăng ký học')
@section('page_title', 'Đăng ký học')
@section('page_subtitle', 'Tiếp nhận nhu cầu học và duyệt xếp vào lớp LMS')

@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
  $filters = [
    '' => ['Tất cả', $counts['all']],
    'moi' => ['Mới', $counts['moi']],
    'da-lien-he' => ['Đã liên hệ', $counts['da-lien-he']],
    'da-xep-lop' => ['Đã xếp lớp', $counts['da-xep-lop']],
    'tu-choi' => ['Từ chối', $counts['tu-choi']],
  ];
@endphp

@unless($trashed)
<div class="mb-3 d-flex flex-wrap" style="gap:.4rem">
  @foreach($filters as $key => [$label, $n])
    <a class="btn btn-sm {{ ($status ?? '') === $key ? 'btn-primary' : 'btn-outline-primary' }}"
       href="{{ route('admin.registrations.index', array_filter(['status' => $key !== '' ? $key : null, 'q' => request('q')])) }}">
      {{ $label }} <span class="badge badge-light">{{ $n }}</span>
    </a>
  @endforeach
</div>
@endunless

<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.registrations.index',
      'createRoute' => null,
      'placeholder' => 'Tìm theo họ tên, SĐT, chủ đề…',
      'total' => $items->total(),
      'trashed' => $trashed,
      'trashCount' => $trashCount,
      'extraQuery' => array_filter(['status' => $status ?? null]),
    ])
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead>
          <tr>
            <th class="col-id">ID</th>
            <th>Người đăng ký</th>
            <th>Trạng thái</th>
            <th>Ngày gửi</th>
          </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $item->id }}</td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $item,
                'title' => $item->full_name,
                'meta' => collect([
                  $item->phone,
                  $item->email,
                  $item->village ? 'Địa chỉ: '.$item->village : null,
                  $item->course?->title ?: ($item->topic ?: null),
                  $item->preferred_mode ? \App\Support\AdminLabels::mode($item->preferred_mode) : null,
                  $item->classRoom?->name ? 'Lớp: '.$item->classRoom->name : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.registrations.edit',
                'destroyRoute' => 'admin.registrations.destroy',
                'restoreRoute' => 'admin.registrations.restore',
                'forceRoute' => 'admin.registrations.force-destroy',
              ])
            </td>
            <td>@include('admin.partials.status-badge', ['status' => $item->status])</td>
            <td>{{ $item->created_at?->format('d/m/Y H:i') }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-4">{{ $trashed ? 'Thùng rác trống.' : 'Không có đăng ký nào.' }}</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($items->hasPages())
    <div class="card-footer">{{ $items->links() }}</div>
  @endif
</div>
@endsection
