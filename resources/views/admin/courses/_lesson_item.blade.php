@php
  $lesson = $lesson ?? [];
  $index = $index ?? 0;
  $type = $lesson['type'] ?? 'video';
  $typeLabels = $typeLabels ?? ['video' => 'Video', 'document' => 'Tài liệu', 'reading' => 'Bài đọc', 'quiz' => 'Kiểm tra'];
  $title = $lesson['title'] ?? '';
@endphp
<li class="lesson-card">
  <div class="lesson-card__bar">
    <span class="lesson-card__handle" title="Kéo để đổi thứ tự">⋮⋮</span>
    <span class="lesson-card__index">{{ is_numeric($index) ? ($index + 1) : '•' }}</span>
    <span class="lesson-card__title-preview">{{ $title !== '' ? $title : 'Bài học chưa đặt tên' }}</span>
    <span class="lesson-card__type">{{ $typeLabels[$type] ?? $type }}</span>
    <div class="lesson-card__actions">
      <button type="button" class="btn btn-sm btn-outline-secondary lesson-toggle">Thu</button>
      <button type="button" class="btn btn-sm btn-outline-danger lesson-remove">Xóa</button>
    </div>
  </div>
  <div class="lesson-card__body">
    <input type="hidden" name="lessons[{{ $index }}][id]" value="{{ $lesson['id'] ?? '' }}">
    <div class="form-row">
      <div class="form-group col-md-7">
        <label>Tiêu đề bài học *</label>
        <input class="form-control lesson-title" name="lessons[{{ $index }}][title]" value="{{ $title }}" placeholder="Ví dụ: Làm quen với smartphone">
      </div>
      <div class="form-group col-md-3">
        <label>Loại bài</label>
        <select class="form-control lesson-type" name="lessons[{{ $index }}][type]">
          @foreach($typeLabels as $k => $label)
            <option value="{{ $k }}" @selected($type === $k)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group col-md-2">
        <label>Thời lượng</label>
        <input class="form-control" name="lessons[{{ $index }}][duration]" value="{{ $lesson['duration'] ?? '' }}" placeholder="15 phút">
      </div>
    </div>

    <div class="form-group" data-show-for="video">
      <label>Link video (YouTube / Vimeo / file MP4)</label>
      <input class="form-control" name="lessons[{{ $index }}][video_url]" value="{{ $lesson['video_url'] ?? '' }}" placeholder="https://www.youtube.com/watch?v=…">
      <small class="form-text text-muted">Dán URL video bài giảng. Học viên sẽ xem trên trang khóa học.</small>
    </div>

    <div class="form-row" data-show-for="document,reading,video,quiz">
      <div class="form-group col-md-8">
        <label>Link tài liệu đính kèm</label>
        <input class="form-control" name="lessons[{{ $index }}][material_url]" value="{{ $lesson['material_url'] ?? '' }}" placeholder="https://… hoặc đường dẫn file">
      </div>
      <div class="form-group col-md-4">
        <label>Tên tài liệu</label>
        <input class="form-control" name="lessons[{{ $index }}][material_name]" value="{{ $lesson['material_name'] ?? '' }}" placeholder="Bai-giang.pdf">
      </div>
    </div>

    <div class="form-group mb-0" data-show-for="document,reading,quiz">
      <label>Nội dung bài đọc / hướng dẫn / câu hỏi</label>
      <textarea class="form-control rich-editor--lesson" name="lessons[{{ $index }}][content]" rows="8" placeholder="Nội dung chi tiết, hướng dẫn học hoặc mô tả bài kiểm tra…">{{ $lesson['content'] ?? '' }}</textarea>
    </div>
  </div>
</li>
