@extends('admin.layouts.app')
@section('title', $course->exists ? 'Sửa khóa học' : 'Thêm khóa học')
@section('page_title', $course->exists ? 'Sửa khóa học' : 'Thêm khóa học')
@section('page_subtitle', '')
@section('page_actions')
  <a href="{{ route('admin.courses.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
  @if($course->exists && $course->published && $course->slug)
    <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trên web ↗</a>
  @endif
@endsection

@section('content')
@php
  $lessons = old('lessons', $course->lessons ?? []);
  if (! is_array($lessons)) { $lessons = []; }
  $modeLabels = \App\Support\AdminLabels::learningModes();
  $sourceLabels = \App\Support\AdminLabels::courseSources();
  $deliveryLabels = \App\Support\AdminLabels::courseDeliveries();
  $accessLabels = \App\Support\AdminLabels::courseAccessModes();
  $typeLabels = ['video' => 'Video', 'document' => 'Tài liệu', 'reading' => 'Bài đọc', 'quiz' => 'Kiểm tra'];
  $currentSource = old('source', $course->source ?: 'noi-bo');
  $currentDelivery = old('delivery', $course->delivery ?: 'xep-lop');
  $currentAccess = old('access', $course->access ?: 'theo-lop');
@endphp

<form method="post"
      action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}"
      enctype="multipart/form-data"
      class="wp-edit"
      id="courseForm">
  @csrf
  @if($course->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-title-wrap">
        <label class="sr-only" for="course_title">Tên khóa học *</label>
        <input id="course_title"
               name="title"
               class="wp-title-input @error('title') is-invalid @enderror"
               value="{{ old('title', $course->title) }}"
               placeholder="Nhập tên khóa học *"
               required
               autocomplete="off">
        @error('title')
          <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
      </div>

      <div class="wp-permalink">
        <strong>Đường dẫn cố định:</strong>
        <span class="wp-permalink__base">{{ url('/khoa-hoc') }}/</span>
        @if($course->exists && $course->slug)
          <input type="hidden" name="slug" value="{{ $course->slug }}">
          <span class="wp-permalink__slug" style="border:0;background:transparent;padding:0">{{ $course->slug }}</span>
          @if($course->published)
            <a class="wp-permalink__view" href="{{ route('courses.show', $course) }}" target="_blank" rel="noopener">Xem</a>
          @endif
        @else
          <span class="text-muted small">sẽ tự sinh từ tên khóa học khi lưu</span>
        @endif
      </div>

      <x-wp-metabox title="Mô tả / giới thiệu" :flush="true">
        <textarea name="summary" class="form-control rich-editor rich-editor--cms" rows="14">{{ old('summary', $course->summary) }}</textarea>
      </x-wp-metabox>

      <x-wp-metabox title="Mục tiêu học tập">
        <textarea name="objectives" class="form-control" rows="5" placeholder="Mỗi dòng một mục tiêu">{{ old('objectives', is_array($course->objectives) ? implode("\n", $course->objectives) : '') }}</textarea>
        <small class="form-text text-muted mb-0">Mỗi dòng một mục tiêu — hiện trên trang khóa học.</small>
      </x-wp-metabox>

      <x-wp-metabox title="Chương trình bài học">
        <div class="lesson-builder__head">
          <p class="lesson-builder__hint mb-0">Kéo ⋮⋮ để đổi thứ tự. Mỗi bài: video, tài liệu, bài đọc hoặc kiểm tra.</p>
          <button type="button" class="btn btn-sm btn-primary" id="addLessonBtn">+ Thêm bài học</button>
        </div>
        <ul class="lesson-list" id="lessonList">
          @forelse($lessons as $i => $lesson)
            @include('admin.courses._lesson_item', ['index' => $i, 'lesson' => $lesson, 'typeLabels' => $typeLabels])
          @empty
          @endforelse
        </ul>
        <div class="lesson-empty" id="lessonEmpty" style="{{ count($lessons) ? 'display:none' : '' }}">
          Chưa có bài học. Nhấn <strong>+ Thêm bài học</strong> để bắt đầu.
        </div>
      </x-wp-metabox>
    </div>

    <aside class="wp-edit__side">
      <x-wp-metabox title="Xuất bản" :publish="true">
        <div class="form-group">
          <div class="custom-control custom-switch">
            <input type="checkbox" class="custom-control-input" name="published" value="1" id="pub" @checked(old('published', $course->published))>
            <label class="custom-control-label" for="pub">Công khai trên website</label>
          </div>
        </div>
        @if($course->exists)
          <div class="wp-publish-meta small text-muted mb-3">
            <div>Tạo: {{ $course->created_at?->format('d/m/Y H:i') }}</div>
            <div>Sửa: {{ $course->updated_at?->format('d/m/Y H:i') }}</div>
            <div>Lượt xem: {{ number_format((int) ($course->views ?? 0), 0, ',', '.') }}</div>
            <div>Số bài: {{ is_array($course->lessons) ? count($course->lessons) : 0 }}</div>
          </div>
        @endif
        <div class="wp-publish-actions">
          <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
          <button class="btn btn-primary btn-sm" type="submit">Lưu khóa học</button>
        </div>
      </x-wp-metabox>

      <x-wp-metabox title="Phân loại">
        <div class="form-group">
          <div class="d-flex justify-content-between align-items-center">
            <label class="mb-0">Nhóm chương trình</label>
            <a href="{{ route('admin.program-groups.index') }}" class="small" target="_blank" rel="noopener">Quản lý</a>
          </div>
          <select name="program_group_id" class="form-control select2" data-placeholder="Chọn nhóm">
            <option value="">—</option>
            @foreach($groups as $g)
              <option value="{{ $g->id }}" @selected(old('program_group_id', $course->program_group_id)==$g->id)>{{ $g->short_title ?: $g->title }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Giảng viên</label>
          <select name="teacher_id" class="form-control select2" data-placeholder="Chọn giảng viên">
            <option value="">—</option>
            @foreach($teachers as $t)
              <option value="{{ $t->id }}" @selected(old('teacher_id', $course->teacher_id)==$t->id)>{{ $t->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Hình thức <span class="text-danger">*</span></label>
          <select name="mode" class="form-control select2 @error('mode') is-invalid @enderror" required data-allow-clear="false">
            @foreach($modeLabels as $m => $label)
              <option value="{{ $m }}" @selected(old('mode', $course->mode ?: 'truc-tuyen') === $m)>{{ $label }}</option>
            @endforeach
          </select>
          @error('mode')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label>Cách vận hành <span class="text-danger">*</span></label>
          <select name="delivery" id="courseDelivery" class="form-control select2 @error('delivery') is-invalid @enderror" required data-allow-clear="false">
            @foreach($deliveryLabels as $d => $label)
              <option value="{{ $d }}" @selected($currentDelivery === $d)>{{ $label }}</option>
            @endforeach
          </select>
          <small class="form-text text-muted">Tự học: xem bài online. Xếp lớp: đăng ký rồi vào lớp.</small>
          @error('delivery')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label>Chế độ truy cập <span class="text-danger">*</span></label>
          <select name="access" id="courseAccess" class="form-control select2 @error('access') is-invalid @enderror" required data-allow-clear="false">
            @foreach($accessLabels as $a => $label)
              <option value="{{ $a }}" @selected($currentAccess === $a)>{{ $label }}</option>
            @endforeach
          </select>
          <small class="form-text text-muted">Không bắt buộc gắn lớp nếu chọn Không cần đăng nhập / Cần đăng nhập.</small>
          @error('access')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label>Nguồn khóa học <span class="text-danger">*</span></label>
          <select name="source" id="courseSource" class="form-control select2 @error('source') is-invalid @enderror" required data-allow-clear="false">
            @foreach($sourceLabels as $s => $label)
              <option value="{{ $s }}" @selected($currentSource === $s)>{{ $label }}</option>
            @endforeach
          </select>
          <small class="form-text text-muted">Nguồn ngoài: nút Đăng ký mở website đối tác.</small>
          @error('source')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="form-group" id="externalUrlGroup" style="{{ $currentSource === 'ngoai' ? '' : 'display:none' }}">
          <label>URL đăng ký / học ngoài <span class="text-danger" id="externalUrlRequiredMark" style="{{ $currentSource === 'ngoai' ? '' : 'display:none' }}">*</span></label>
          <input type="url" name="external_url" id="courseExternalUrl" class="form-control @error('external_url') is-invalid @enderror"
                 value="{{ old('external_url', $course->external_url) }}"
                 placeholder="https://…"
                 @if($currentSource === 'ngoai') required @endif>
          @error('external_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <div class="d-flex justify-content-between align-items-center">
            <label class="mb-0">Lĩnh vực</label>
            <a href="{{ route('admin.course-taxonomies.index', ['kind' => 'linh-vuc']) }}" class="small" target="_blank" rel="noopener">Quản lý</a>
          </div>
          <select name="subject" class="form-control select2" data-placeholder="Chọn lĩnh vực">
            <option value="">—</option>
            @php $subjectOptions = \App\Support\AdminLabels::courseSubjects(); $currentSubject = old('subject', $course->subject); @endphp
            @foreach($subjectOptions as $s => $label)
              <option value="{{ $s }}" @selected($currentSubject === $s)>{{ $label }}</option>
            @endforeach
            @if($currentSubject && !isset($subjectOptions[$currentSubject]))
              <option value="{{ $currentSubject }}" selected>{{ $currentSubject }}</option>
            @endif
          </select>
        </div>
        <div class="form-group">
          <div class="d-flex justify-content-between align-items-center">
            <label class="mb-0">Trình độ</label>
            <a href="{{ route('admin.course-taxonomies.index', ['kind' => 'trinh-do']) }}" class="small" target="_blank" rel="noopener">Quản lý</a>
          </div>
          <select name="level" class="form-control select2" data-placeholder="Chọn trình độ">
            <option value="">—</option>
            @php $levelOptions = \App\Support\AdminLabels::courseLevels(); $currentLevel = old('level', $course->level); @endphp
            @foreach($levelOptions as $lv => $label)
              <option value="{{ $lv }}" @selected($currentLevel === $lv)>{{ $label }}</option>
            @endforeach
            @if($currentLevel && !isset($levelOptions[$currentLevel]))
              <option value="{{ $currentLevel }}" selected>{{ $currentLevel }}</option>
            @endif
          </select>
        </div>
        <div class="form-group mb-0">
          <label>Số giờ</label>
          <input type="number" min="0" name="hours" class="form-control" value="{{ old('hours', $course->hours) }}">
        </div>
      </x-wp-metabox>

      <x-wp-metabox title="Ảnh bìa">
        <input type="hidden" name="cover" value="{{ old('cover', $course->cover) }}">
        @include('admin.partials.image-crop-field', [
          'name' => 'cover_file',
          'label' => 'Upload ảnh bìa',
          'aspect' => '16/9',
          'width' => 960,
          'height' => 540,
          'preview' => \App\Support\MediaUpload::url(old('cover', $course->cover)),
        ])
      </x-wp-metabox>
    </aside>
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
  if (window.tthtcdInitEditor) {
    tthtcdInitEditor('textarea.rich-editor--cms', { height: 480, min_height: 420, max_height: 900 });
  }

  var deliverySelect = document.getElementById('courseDelivery');
  var accessSelect = document.getElementById('courseAccess');
  function suggestAccessFromDelivery() {
    if (!deliverySelect || !accessSelect) return;
    var delivery = deliverySelect.value;
    var access = accessSelect.value;
    var next = access;
    if (delivery === 'tu-hoc' && access === 'theo-lop') next = 'can-dang-nhap';
    if (delivery === 'xep-lop' && (access === 'cong-khai' || access === 'can-dang-nhap')) next = 'theo-lop';
    if (next !== access) {
      accessSelect.value = next;
      if (window.jQuery) jQuery(accessSelect).trigger('change');
    }
  }
  if (deliverySelect) {
    if (window.jQuery) jQuery(deliverySelect).on('change.select2', suggestAccessFromDelivery);
    else deliverySelect.addEventListener('change', suggestAccessFromDelivery);
  }

  var sourceSelect = document.getElementById('courseSource');
  var externalGroup = document.getElementById('externalUrlGroup');
  var externalInput = document.getElementById('courseExternalUrl');
  var externalMark = document.getElementById('externalUrlRequiredMark');
  function syncExternalUrl() {
    if (!sourceSelect || !externalGroup) return;
    var isExternal = (sourceSelect.value || 'noi-bo') === 'ngoai';
    externalGroup.style.display = isExternal ? '' : 'none';
    if (externalMark) externalMark.style.display = isExternal ? '' : 'none';
    if (externalInput) {
      if (isExternal) externalInput.setAttribute('required', 'required');
      else externalInput.removeAttribute('required');
    }
  }
  if (sourceSelect) {
    $(sourceSelect).on('change.select2', syncExternalUrl);
    syncExternalUrl();
  }

  var list = document.getElementById('lessonList');
  var empty = document.getElementById('lessonEmpty');
  var template = document.getElementById('lessonTemplate').innerHTML;
  var typeLabels = @json($typeLabels);
  var lessonEditorOpts = {
    height: 320,
    min_height: 280,
    max_height: 720,
    menubar: false,
    plugins: 'lists link image table code autoresize wordcount',
    toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link image table | removeformat code',
  };

  function ensureLessonEditorId(textarea) {
    if (!textarea.id) {
      textarea.id = 'lesson-content-' + Date.now() + '-' + Math.random().toString(36).slice(2, 8);
    }
    return textarea.id;
  }

  function destroyLessonEditor(textarea) {
    if (!window.tinymce || !textarea || !textarea.id) return;
    var ed = tinymce.get(textarea.id);
    if (ed) ed.remove();
  }

  function initLessonEditor(textarea) {
    if (!window.tinymce || !textarea) return;
    ensureLessonEditorId(textarea);
    if (tinymce.get(textarea.id)) return;
    tinymce.init(Object.assign({
      selector: '#' + textarea.id,
      branding: false,
      promotion: false,
      language: 'vi',
      language_url: 'https://cdn.jsdelivr.net/npm/tinymce-i18n@23/langs6/vi.js',
      content_style: 'body{font-family:"Be Vietnam Pro",system-ui,sans-serif;font-size:15px;line-height:1.65}',
      relative_urls: false,
    }, lessonEditorOpts));
  }

  function syncLessonEditor(card) {
    var textarea = card.querySelector('textarea.rich-editor--lesson');
    if (!textarea) return;
    var wrap = textarea.closest('[data-show-for]');
    var visible = wrap && wrap.style.display !== 'none' && card.querySelector('.lesson-card__body')?.style.display !== 'none';
    if (visible) {
      initLessonEditor(textarea);
    } else {
      destroyLessonEditor(textarea);
    }
  }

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
    syncLessonEditor(card);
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
        var ta = card.querySelector('textarea.rich-editor--lesson');
        destroyLessonEditor(ta);
        card.remove();
        reindex();
      });
    }
    if (toggleBtn && body) {
      toggleBtn.addEventListener('click', function () {
        var open = body.style.display !== 'none';
        body.style.display = open ? 'none' : '';
        toggleBtn.textContent = open ? 'Mở' : 'Thu';
        syncLessonEditor(card);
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

  var form = document.getElementById('courseForm');
  if (form) {
    form.addEventListener('submit', function () {
      if (window.tinymce) tinymce.triggerSave();
    });
  }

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
