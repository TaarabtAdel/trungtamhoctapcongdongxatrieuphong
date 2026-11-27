@extends('portal.layouts.app', ['portal' => 'teacher'])
@section('title', $course->exists ? 'Sửa khóa học' : 'Thêm khóa học')
@section('page_title', $course->exists ? 'Biên soạn khóa học LMS' : 'Thêm khóa học LMS')
@section('page_subtitle', $course->exists ? $course->title : 'Thiết lập thông tin khóa học và chương trình bài học')
@section('page_actions')
    <a href="{{ route('teacher.courses.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
    @if($course->exists && $course->published)
        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trên website ↗</a>
    @endif
@endsection

@section('content')
@php
  $lessons = old('lessons', $course->lessons ?? []);
  if (! is_array($lessons)) { $lessons = []; }
  $modeLabels = \App\Support\AdminLabels::learningModes();
  $deliveryLabels = \App\Support\AdminLabels::courseDeliveries();
  $accessLabels = \App\Support\AdminLabels::courseAccessModes();
  $typeLabels = ['video' => 'Video', 'document' => 'Tài liệu', 'reading' => 'Bài đọc', 'quiz' => 'Kiểm tra'];
@endphp

<form method="post" action="{{ $course->exists ? route('teacher.courses.update', $course) : route('teacher.courses.index') }}" enctype="multipart/form-data" id="courseForm">
    @csrf
    @if($course->exists) @method('PUT') @endif

    <div class="card card-panel">
        <div class="card-header">1. Thông tin khóa học</div>
        <div class="card-body course-meta-grid">
            <div class="form-group">
                <label>Tên khóa học *</label>
                <input name="title" class="form-control" value="{{ old('title', $course->title) }}" required>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Slug URL</label>
                    <input name="slug" class="form-control" value="{{ old('slug', $course->slug) }}" placeholder="tu-dong-neu-de-trong">
                </div>
                <div class="form-group col-md-4">
                    <label>Nhóm chương trình</label>
                    <select name="program_group_id" class="form-control select2" data-placeholder="Chọn nhóm">
                        <option value="">—</option>
                        @foreach($groups as $g)
                            <option value="{{ $g->id }}" @selected(old('program_group_id', $course->program_group_id)==$g->id)>{{ $g->short_title ?: $g->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Giảng viên</label>
                    <input class="form-control" value="{{ auth()->user()->teacher?->name ?: auth()->user()->displayLabel() }}" disabled>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label>Hình thức</label>
                    <select name="mode" class="form-control select2">
                        @foreach($modeLabels as $m => $label)
                            <option value="{{ $m }}" @selected(old('mode', $course->mode)==$m)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label>Cách vận hành</label>
                    <select name="delivery" class="form-control select2">
                        @foreach($deliveryLabels as $d => $label)
                            <option value="{{ $d }}" @selected(old('delivery', $course->delivery ?: 'xep-lop') === $d)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label>Chế độ truy cập</label>
                    <select name="access" class="form-control select2">
                        @foreach($accessLabels as $a => $label)
                            <option value="{{ $a }}" @selected(old('access', $course->access ?: 'theo-lop') === $a)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label>Lĩnh vực</label>
                    <select name="subject" class="form-control select2" data-placeholder="Chọn lĩnh vực">
                        <option value="">—</option>
                        @foreach(\App\Support\AdminLabels::courseSubjects() as $s => $label)
                            <option value="{{ $s }}" @selected(old('subject', $course->subject) === $s)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label>Trình độ</label>
                    <select name="level" class="form-control select2" data-placeholder="Chọn trình độ">
                        <option value="">—</option>
                        @foreach(\App\Support\AdminLabels::courseLevels() as $lv => $label)
                            <option value="{{ $lv }}" @selected(old('level', $course->level) === $lv)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label>Số giờ</label>
                    <input type="number" min="0" name="hours" class="form-control" value="{{ old('hours', $course->hours) }}">
                </div>
            </div>
            <div class="form-group">
                @include('admin.partials.image-crop-field', [
                    'name' => 'cover_file',
                    'label' => 'Hoặc upload ảnh bìa',
                    'aspect' => '16/9',
                    'width' => 960,
                    'height' => 540,
                    'preview' => \App\Support\MediaUpload::url($course->cover),
                ])
            </div>
            <div class="form-group">
                <label>Mô tả / giới thiệu</label>
                <textarea name="summary" class="form-control rich-editor">{{ old('summary', $course->summary) }}</textarea>
            </div>
            <div class="form-group mb-2">
                <label>Mục tiêu học tập (mỗi dòng một mục)</label>
                <textarea name="objectives" class="form-control" rows="4" placeholder="Sử dụng smartphone thành thạo&#10;Khai thác dịch vụ công online">{{ old('objectives', is_array($course->objectives) ? implode("\n", $course->objectives) : '') }}</textarea>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="published" value="1" id="pub" @checked(old('published', $course->published))>
                <label class="form-check-label" for="pub">Công khai trên website</label>
            </div>
        </div>
    </div>

    <div class="card card-panel">
        <div class="card-header">2. Chương trình bài học</div>
        <div class="card-body">
            <div class="lesson-builder__head">
                <p class="lesson-builder__hint">Kéo biểu tượng ⋮⋮ để đổi thứ tự. Mỗi bài có thể là video, tài liệu, bài đọc hoặc kiểm tra.</p>
                <button type="button" class="btn btn-sm btn-primary" id="addLessonBtn">+ Thêm bài học</button>
            </div>
            <ul class="lesson-list" id="lessonList">
                @forelse($lessons as $i => $lesson)
                    @include('admin.courses._lesson_item', ['index' => $i, 'lesson' => $lesson, 'typeLabels' => $typeLabels])
                @empty
                @endforelse
            </ul>
            <div class="lesson-empty" id="lessonEmpty" style="{{ count($lessons) ? 'display:none' : '' }}">
                Chưa có bài học. Nhấn <strong>+ Thêm bài học</strong> để bắt đầu xây dựng chương trình.
            </div>
        </div>
    </div>

    <div class="form-actions mb-3">
        <button class="btn btn-primary" type="submit">Lưu khóa học &amp; bài học</button>
        <a href="{{ route('teacher.courses.index') }}" class="btn btn-outline-secondary">Hủy</a>
    </div>
</form>

<template id="lessonTemplate">
    @include('admin.courses._lesson_item', ['index' => '__INDEX__', 'lesson' => [], 'typeLabels' => $typeLabels])
</template>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    tthtcdInitEditor();

    var list = document.getElementById('lessonList');
    var empty = document.getElementById('lessonEmpty');
    var template = document.getElementById('lessonTemplate').innerHTML;
    var typeLabels = @json($typeLabels);

    function reindex() {
        Array.prototype.forEach.call(list.children, function (card, i) {
            card.querySelectorAll('[name]').forEach(function (el) {
                el.name = el.name.replace(/lessons\[\d+\]/, 'lessons[' + i + ']');
            });
            var idx = card.querySelector('.lesson-card__index');
            if (idx) idx.textContent = String(i + 1);
            var typeSelect = card.querySelector('.lesson-type');
            var badge = card.querySelector('.lesson-card__type');
            if (typeSelect && badge) badge.textContent = typeLabels[typeSelect.value] || typeSelect.value;
            toggleFields(card);
        });
        empty.style.display = list.children.length ? 'none' : '';
    }

    function toggleFields(card) {
        var type = (card.querySelector('.lesson-type') || {}).value || 'video';
        card.querySelectorAll('[data-show-for]').forEach(function (row) {
            var types = (row.getAttribute('data-show-for') || '').split(',');
            row.style.display = types.indexOf(type) >= 0 ? '' : 'none';
        });
    }

    function bindCard(card) {
        var titleInput = card.querySelector('.lesson-title');
        var preview = card.querySelector('.lesson-card__title-preview');
        var typeSelect = card.querySelector('.lesson-type');
        var badge = card.querySelector('.lesson-card__type');
        var removeBtn = card.querySelector('.lesson-remove');
        var toggleBtn = card.querySelector('.lesson-toggle');
        var body = card.querySelector('.lesson-card__body');

        if (titleInput && preview) {
            titleInput.addEventListener('input', function () {
                preview.textContent = titleInput.value.trim() || 'Bài học chưa đặt tên';
            });
        }
        if (typeSelect) {
            typeSelect.addEventListener('change', function () {
                if (badge) badge.textContent = typeLabels[typeSelect.value] || typeSelect.value;
                toggleFields(card);
            });
        }
        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
                if (!confirm('Xóa bài học này?')) return;
                card.remove();
                reindex();
            });
        }
        if (toggleBtn && body) {
            toggleBtn.addEventListener('click', function () {
                var open = body.style.display !== 'none';
                body.style.display = open ? 'none' : '';
                toggleBtn.textContent = open ? 'Mở' : 'Thu';
            });
        }
        toggleFields(card);
    }

    Array.prototype.forEach.call(list.children, bindCard);

    document.getElementById('addLessonBtn').addEventListener('click', function () {
        var i = list.children.length;
        var html = template.replace(/__INDEX__/g, String(i));
        var wrap = document.createElement('div');
        wrap.innerHTML = html.trim();
        var card = wrap.firstElementChild;
        list.appendChild(card);
        bindCard(card);
        reindex();
        card.querySelector('.lesson-title')?.focus();
    });

    if (window.Sortable) {
        Sortable.create(list, {
            handle: '.lesson-card__bar',
            animation: 150,
            ghostClass: 'is-dragging',
            onEnd: reindex,
        });
    }
});
</script>
@endpush
