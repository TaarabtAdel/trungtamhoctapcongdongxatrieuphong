@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa lớp: '.$item->code : 'Thêm lớp học')

@php
  $weekdayLabels = [0=>'CN',1=>'T2',2=>'T3',3=>'T4',4=>'T5',5=>'T6',6=>'T7'];
  $modeLabels = \App\Support\AdminLabels::learningModes();
  $statusLabels = \App\Support\AdminLabels::classStatuses();
  $tab = $activeTab ?? request('tab', 'thong-tin');
  if (! $item->exists) { $tab = 'thong-tin'; }
  $enrolledCount = count(old('student_ids', $item->student_ids ?? []));
  $sessionCount = $sessions->count() ?? 0;
@endphp

@section('content')
@if($item->exists)
<div class="stat-mini">
  <div class="stat-mini__card"><strong>{{ $enrolledCount }}/{{ $item->capacity ?? 30 }}</strong><span>Học viên / sĩ số</span></div>
  <div class="stat-mini__card"><strong>{{ $sessionCount }}</strong><span>Buổi đã điểm danh</span></div>
  <div class="stat-mini__card"><strong>{{ $lessonCount }}</strong><span>Bài trong khóa</span></div>
  <div class="stat-mini__card"><strong>{{ $statusLabels[$item->status] ?? $item->status }}</strong><span>Trạng thái lớp</span></div>
</div>
@endif

<ul class="nav admin-tabs" role="tablist">
  <li class="nav-item"><a class="nav-link {{ $tab==='thong-tin'?'active':'' }}" data-toggle="tab" href="#tab-thong-tin">Thông tin</a></li>
  @if($item->exists)
  <li class="nav-item"><a class="nav-link {{ $tab==='hoc-vien'?'active':'' }}" data-toggle="tab" href="#tab-hoc-vien">Học viên <span class="badge badge-light">{{ $enrolledCount }}</span></a></li>
  <li class="nav-item"><a class="nav-link {{ $tab==='hoc-tap'?'active':'' }}" data-toggle="tab" href="#tab-hoc-tap">Tình hình học tập</a></li>
  <li class="nav-item"><a class="nav-link {{ $tab==='thoi-khoa-bieu'?'active':'' }}" data-toggle="tab" href="#tab-thoi-khoa-bieu">Thời khóa biểu</a></li>
  <li class="nav-item"><a class="nav-link {{ $tab==='diem-danh'?'active':'' }}" data-toggle="tab" href="#tab-diem-danh">Điểm danh <span class="badge badge-light">{{ $sessionCount }}</span></a></li>
  @endif
</ul>

<form method="post" action="{{ $item->exists ? route('admin.classes.update', $item) : route('admin.classes.store') }}" id="class-form">
@csrf @if($item->exists) @method('PUT') @endif
<input type="hidden" name="_tab" id="class-active-tab" value="{{ $tab }}">

<div class="tab-content">

  {{-- ===== Thông tin ===== --}}
  <div class="tab-pane fade {{ $tab==='thong-tin'?'show active':'' }}" id="tab-thong-tin">
    <div class="card card-panel">
      <div class="card-header">Thông tin lớp học</div>
      <div class="card-body">
        <div class="form-row">
          <div class="form-group col-md-3"><label>Mã lớp *</label>
            <input name="code" class="form-control" value="{{ old('code',$item->code) }}" required></div>
          <div class="form-group col-md-9"><label>Tên lớp *</label>
            <input name="name" class="form-control" value="{{ old('name',$item->name) }}" required></div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6"><label>Khóa học *</label>
            <select name="course_id" class="form-control select2" required>
              <option value="">— Chọn khóa —</option>
              @foreach($courses as $c)
                <option value="{{ $c->id }}" @selected(old('course_id',$item->course_id)==$c->id)>{{ $c->title }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group col-md-6"><label>Giáo viên phụ trách</label>
            <select name="teacher_id" class="form-control select2">
              <option value="">— Chưa phân công —</option>
              @foreach($teachers as $t)
                <option value="{{ $t->id }}" @selected(old('teacher_id',$item->teacher_id)==$t->id)>{{ $t->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-3"><label>Hình thức</label>
            <select name="mode" class="form-control select2">
              @foreach($modeLabels as $m=>$label)
                <option value="{{ $m }}" @selected(old('mode',$item->mode)==$m)>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group col-md-3"><label>Trạng thái</label>
            <select name="status" class="form-control select2">
              @foreach($statusLabels as $s=>$label)
                <option value="{{ $s }}" @selected(old('status',$item->status)==$s)>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group col-md-3"><label>Sĩ số tối đa</label>
            <input type="number" name="capacity" class="form-control" min="1" value="{{ old('capacity',$item->capacity ?? 30) }}"></div>
          <div class="form-group col-md-3"><label>Địa điểm</label>
            <input name="location" class="form-control" value="{{ old('location',$item->location) }}" placeholder="Phòng / {{ mb_strtolower($setting->localityLabel()) }} / {{ mb_strtolower($setting->unitLabel()) }}"></div>
        </div>
        <div class="form-group"><label>Link học online</label>
          <input name="online_link" class="form-control" value="{{ old('online_link',$item->online_link) }}" placeholder="https://..."></div>
        <div class="form-row">
          <div class="form-group col-md-3"><label>Giờ bắt đầu</label>
            <input name="start_time" class="form-control" placeholder="19:00" value="{{ old('start_time',$item->start_time) }}"></div>
          <div class="form-group col-md-3"><label>Giờ kết thúc</label>
            <input name="end_time" class="form-control" placeholder="21:00" value="{{ old('end_time',$item->end_time) }}"></div>
          <div class="form-group col-md-3"><label>Ngày bắt đầu</label>
            <input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional($item->start_date)->format('Y-m-d')) }}"></div>
          <div class="form-group col-md-3"><label>Ngày kết thúc</label>
            <input type="date" name="end_date" class="form-control" value="{{ old('end_date', optional($item->end_date)->format('Y-m-d')) }}"></div>
        </div>
        <div class="form-group mb-0"><label>Ngày trong tuần</label>
          <select name="weekdays[]" class="form-control select2" multiple data-placeholder="Chọn ngày trong tuần">
            @foreach($weekdayLabels as $i=>$label)
              <option value="{{ $i }}" @selected(in_array($i, old('weekdays', $item->weekdays ?? []), true))>{{ $label }}</option>
            @endforeach
          </select>
          <small class="text-muted">Dùng để dựng thời khóa biểu dự kiến.</small>
        </div>
      </div>
    </div>
  </div>

  @if($item->exists)
  {{-- ===== Học viên ===== --}}
  <div class="tab-pane fade {{ $tab==='hoc-vien'?'show active':'' }}" id="tab-hoc-vien">
    <div class="card card-panel">
      <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:.5rem">
        <span>Danh sách học viên <span class="text-muted font-weight-normal small">{{ $enrolledCount }}/{{ $item->capacity ?? 30 }} chỗ</span></span>
        <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modal-add-students"
          @disabled(($availableStudents ?? collect())->isEmpty())>
          + Thêm học viên
        </button>
      </div>
      <div class="card-body p-0">
        @if($classStudents->isNotEmpty())
        <div class="table-responsive">
          <table class="table table-sm table-data mb-0">
            <thead class="thead-light">
              <tr>
                <th style="width:40px">#</th>
                <th>Họ tên</th>
                <th>Địa chỉ</th>
                <th>SĐT</th>
                <th>Năm sinh</th>
                <th>Chuyên cần</th>
                <th class="text-right" style="width:80px">Thao tác</th>
              </tr>
            </thead>
            <tbody>
            @foreach($classStudents as $i => $s)
              @php $st = $attendanceStats[$s->id] ?? null; @endphp
              <tr>
                <td>{{ $i+1 }}</td>
                <td><strong>{{ $s->name }}</strong></td>
                <td>{{ $s->village ?: '—' }}</td>
                <td>{{ $s->phone ?: '—' }}</td>
                <td>{{ $s->birth_year ?: '—' }}</td>
                <td>
                  @if($st && $st['total'] > 0)
                    <span class="badge badge-{{ $st['rate'] >= 80 ? 'success' : ($st['rate'] >= 50 ? 'warning' : 'danger') }}">{{ $st['rate'] }}%</span>
                    <span class="text-muted small">{{ $st['present'] }} có mặt · {{ $st['late'] }} muộn · {{ $st['absent'] }} vắng</span>
                  @else
                    <span class="text-muted">Chưa có buổi</span>
                  @endif
                </td>
                <td class="text-right">
                  <button type="submit" class="btn btn-link btn-sm text-danger p-0"
                    form="form-remove-student-{{ $s->id }}"
                    onclick="return confirm('Xóa học viên {{ addslashes($s->name) }} khỏi lớp?')">Xóa</button>
                </td>
              </tr>
            @endforeach
            </tbody>
          </table>
        </div>
        @else
          <p class="text-muted mb-0 p-3">Lớp chưa có học viên. Bấm <strong>+ Thêm học viên</strong> để chọn từ danh sách.</p>
        @endif
        @if(($availableStudents ?? collect())->isEmpty() && $classStudents->isNotEmpty())
          <p class="text-muted small mb-0 px-3 py-2 border-top">Đã thêm hết học viên trong hệ thống. Tạo thêm ở mục Học viên nếu cần.</p>
        @endif
      </div>
    </div>
  </div>

  {{-- ===== Tình hình học tập ===== --}}
  <div class="tab-pane fade {{ $tab==='hoc-tap'?'show active':'' }}" id="tab-hoc-tap">
    <div class="card card-panel">
      <div class="card-header">Tình hình học tập — {{ $item->course?->title }}</div>
      <div class="card-body p-0">
        @if($classStudents->isEmpty())
          <p class="text-muted p-3 mb-0">Chưa có học viên để theo dõi tiến độ.</p>
        @else
        <div class="table-responsive">
          <table class="table table-sm table-data mb-0">
            <thead class="thead-light">
              <tr>
                <th>Học viên</th>
                <th>Tiến độ bài học</th>
                <th>Điểm danh</th>
                <th>Truy cập gần nhất</th>
              </tr>
            </thead>
            <tbody>
            @foreach($classStudents as $s)
              @php
                $prog = $progressByStudent->get($s->id);
                $done = count($prog?->completed_lessons ?? []);
                $pct = $lessonCount > 0 ? round(($done / $lessonCount) * 100) : 0;
                $st = $attendanceStats[$s->id] ?? null;
              @endphp
              <tr>
                <td><strong>{{ $s->name }}</strong><div class="text-muted small">{{ $s->village }}</div></td>
                <td style="min-width:180px">
                  <div class="d-flex justify-content-between small mb-1">
                    <span>{{ $done }}/{{ $lessonCount }} bài</span>
                    <span>{{ $pct }}%</span>
                  </div>
                  <div class="progress-thin"><span style="width:{{ $pct }}%"></span></div>
                </td>
                <td>
                  @if($st && $st['total'] > 0)
                    {{ $st['present'] + $st['late'] }}/{{ $st['total'] }} buổi
                    <span class="badge badge-light">{{ $st['rate'] }}%</span>
                  @else
                    —
                  @endif
                </td>
                <td class="small text-muted">
                  {{ optional($prog?->last_access)->format('d/m/Y H:i') ?: 'Chưa học online' }}
                </td>
              </tr>
            @endforeach
            </tbody>
          </table>
        </div>
        @endif
      </div>
    </div>
  </div>

  {{-- ===== Thời khóa biểu ===== --}}
  <div class="tab-pane fade {{ $tab==='thoi-khoa-bieu'?'show active':'' }}" id="tab-thoi-khoa-bieu">
    <div class="card card-panel">
      <div class="card-header">Thời khóa biểu dự kiến</div>
      <div class="card-body">
        <div class="form-row mb-3">
          <div class="col-md-4">
            <div class="border rounded p-3 h-100">
              <div class="text-muted small mb-1">Lịch tuần</div>
              <strong>
                @forelse(old('weekdays', $item->weekdays ?? []) as $d)
                  {{ $weekdayLabels[(int)$d] ?? $d }}@if(!$loop->last), @endif
                @empty
                  Chưa chọn ngày
                @endforelse
              </strong>
              <div class="mt-2 small">
                {{ $item->start_time ?: '—' }} – {{ $item->end_time ?: '—' }}
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="border rounded p-3 h-100">
              <div class="text-muted small mb-1">Thời gian khóa</div>
              <strong>
                {{ optional($item->start_date)->format('d/m/Y') ?: '—' }}
                →
                {{ optional($item->end_date)->format('d/m/Y') ?: '—' }}
              </strong>
              <div class="mt-2 small">{{ count($scheduleDates) }} buổi dự kiến</div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="border rounded p-3 h-100">
              <div class="text-muted small mb-1">Địa điểm / online</div>
              <strong>{{ $item->location ?: 'Chưa ghi địa điểm' }}</strong>
              @if($item->online_link)
                <div class="mt-2 small"><a href="{{ $item->online_link }}" target="_blank" rel="noopener">Mở link học</a></div>
              @endif
            </div>
          </div>
        </div>

        @if(count($scheduleDates))
        <div class="table-responsive">
          <table class="table table-sm table-data mb-0">
            <thead class="thead-light">
              <tr><th>#</th><th>Ngày</th><th>Thứ</th><th>Giờ</th><th>Trạng thái điểm danh</th></tr>
            </thead>
            <tbody>
            @php
              $sessionByDate = $sessions->keyBy(fn ($s) => optional($s->session_date)->format('Y-m-d'));
            @endphp
            @foreach($scheduleDates as $i => $date)
              @php
                $key = $date->format('Y-m-d');
                $sess = $sessionByDate->get($key);
              @endphp
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $date->format('d/m/Y') }}</td>
                <td>{{ $weekdayLabels[$date->dayOfWeek] }}</td>
                <td>{{ $item->start_time }} – {{ $item->end_time }}</td>
                <td>
                  @if($sess)
                    <a href="{{ route('admin.sessions.edit', $sess) }}">Đã điểm danh</a>
                    @if($sess->topic) <span class="text-muted small">· {{ $sess->topic }}</span>@endif
                  @elseif($date->isPast())
                    <span class="text-warning">Chưa điểm danh</span>
                  @else
                    <span class="text-muted">Sắp tới</span>
                  @endif
                </td>
              </tr>
            @endforeach
            </tbody>
          </table>
        </div>
        @else
          <p class="text-muted mb-0">Điền ngày bắt đầu / kết thúc và ngày trong tuần ở tab Thông tin để xem lịch dự kiến.</p>
        @endif
      </div>
    </div>
  </div>

  {{-- ===== Điểm danh ===== --}}
  <div class="tab-pane fade {{ $tab==='diem-danh'?'show active':'' }}" id="tab-diem-danh">
    <div class="card card-panel mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Buổi học & điểm danh</span>
        <a href="{{ route('admin.sessions.create', ['class_id' => $item->id]) }}" class="btn btn-sm btn-primary">+ Buổi điểm danh</a>
      </div>
      <div class="card-body p-0">
        @if($sessions->isEmpty())
          <p class="text-muted p-3 mb-0">Chưa có buổi điểm danh. Tạo buổi mới để ghi nhận chuyên cần.</p>
        @else
        <div class="table-responsive">
          <table class="table table-sm table-data mb-0">
            <thead class="thead-light">
              <tr><th>Ngày</th><th>Chủ đề</th><th>Có mặt</th><th>Muộn</th><th>Vắng</th><th></th></tr>
            </thead>
            <tbody>
            @foreach($sessions as $sess)
              @php
                $att = $sess->attendance ?? [];
                $c = collect($att)->countBy();
              @endphp
              <tr>
                <td>{{ optional($sess->session_date)->format('d/m/Y') }}</td>
                <td>{{ $sess->topic ?: '—' }}</td>
                <td>{{ $c->get('co-mat', 0) }}</td>
                <td>{{ $c->get('muon', 0) }}</td>
                <td>{{ $c->get('vang', 0) }}</td>
                <td><a href="{{ route('admin.sessions.edit', $sess) }}">Sửa</a></td>
              </tr>
            @endforeach
            </tbody>
          </table>
        </div>
        @endif
      </div>
    </div>

    @if($classStudents->isNotEmpty() && $sessions->isNotEmpty())
    <div class="card card-panel">
      <div class="card-header">Tóm tắt chuyên cần theo học viên</div>
      <div class="card-body p-0">
        <table class="table table-sm table-data mb-0">
          <thead class="thead-light"><tr><th>Học viên</th><th>Có mặt</th><th>Muộn</th><th>Vắng</th><th>Tỷ lệ</th></tr></thead>
          <tbody>
          @foreach($classStudents as $s)
            @php $st = $attendanceStats[$s->id] ?? ['present'=>0,'late'=>0,'absent'=>0,'rate'=>null]; @endphp
            <tr>
              <td>{{ $s->name }}</td>
              <td>{{ $st['present'] }}</td>
              <td>{{ $st['late'] }}</td>
              <td>{{ $st['absent'] }}</td>
              <td>@if($st['rate'] !== null)<strong>{{ $st['rate'] }}%</strong>@else—@endif</td>
            </tr>
          @endforeach
          </tbody>
        </table>
      </div>
    </div>
    @endif
  </div>
  @endif

</div>

<div class="mt-3 d-flex align-items-center" style="gap:.5rem">
  <button class="btn btn-primary" type="submit">Lưu lớp</button>
  <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-secondary">Danh sách lớp</a>
  @if(! $item->exists)
    <span class="text-muted small ml-2">Sau khi lưu sẽ mở đủ các tab quản lý học viên / lịch / điểm danh.</span>
  @endif
</div>
</form>

@if($item->exists)
  @foreach($classStudents as $s)
    <form id="form-remove-student-{{ $s->id }}" method="post" action="{{ route('admin.classes.students.remove', [$item, $s]) }}" class="d-none">
      @csrf @method('DELETE')
    </form>
  @endforeach

  {{-- Modal thêm học viên (ngoài form chính để tránh form lồng nhau) --}}
  <div class="modal fade" id="modal-add-students" tabindex="-1" role="dialog" aria-labelledby="modalAddStudentsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <form method="post" action="{{ route('admin.classes.students.add', $item) }}" id="form-add-students">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalAddStudentsLabel">Thêm học viên vào lớp {{ $item->code }}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Đóng"><span aria-hidden="true">&times;</span></button>
          </div>
          <div class="modal-body">
            <div class="form-group mb-2">
              <input type="search" class="form-control form-control-sm" id="student-modal-filter" placeholder="Lọc theo tên, thôn, SĐT…" autocomplete="off">
            </div>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="student-check-all">
                <label class="custom-control-label" for="student-check-all">Chọn tất cả (đang hiện)</label>
              </div>
              <span class="small text-muted">Còn trống: {{ max(0, ($item->capacity ?? 30) - $enrolledCount) }} chỗ · <span id="student-picked-count">0</span> đã chọn</span>
            </div>
            @if(($availableStudents ?? collect())->isEmpty())
              <p class="text-muted mb-0">Không còn học viên nào để thêm. Tạo mới ở mục <a href="{{ route('admin.students.create') }}">Học viên</a>.</p>
            @else
              <div class="table-responsive border rounded" style="max-height:420px;overflow:auto">
                <table class="table table-sm table-hover mb-0" id="student-pick-table">
                  <thead class="thead-light" style="position:sticky;top:0;z-index:1">
                    <tr>
                      <th style="width:40px"></th>
                      <th>Họ tên</th>
                      <th>Địa chỉ</th>
                      <th>SĐT</th>
                      <th>Năm sinh</th>
                    </tr>
                  </thead>
                  <tbody>
                  @foreach($availableStudents as $s)
                    <tr class="student-pick-row" data-search="{{ \Illuminate\Support\Str::lower($s->name.' '.$s->village.' '.$s->phone.' '.$s->birth_year) }}">
                      <td>
                        <div class="custom-control custom-checkbox">
                          <input type="checkbox" class="custom-control-input student-pick-cb" id="pick-student-{{ $s->id }}" name="student_ids[]" value="{{ $s->id }}">
                          <label class="custom-control-label" for="pick-student-{{ $s->id }}"></label>
                        </div>
                      </td>
                      <td><label class="mb-0" for="pick-student-{{ $s->id }}" style="cursor:pointer"><strong>{{ $s->name }}</strong></label></td>
                      <td>{{ $s->village ?: '—' }}</td>
                      <td>{{ $s->phone ?: '—' }}</td>
                      <td>{{ $s->birth_year ?: '—' }}</td>
                    </tr>
                  @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Hủy</button>
            <button type="submit" class="btn btn-primary" id="btn-add-students" disabled>Thêm vào lớp</button>
          </div>
        </div>
      </form>
    </div>
  </div>
@endif
@endsection

@push('scripts')
<script>
(function () {
  var tabInput = document.getElementById('class-active-tab');
  $('.admin-tabs a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    var href = $(e.target).attr('href') || '';
    var id = href.replace('#tab-', '');
    if (tabInput && id) tabInput.value = id;
    if (window.history && window.history.replaceState) {
      var url = new URL(window.location.href);
      url.searchParams.set('tab', id);
      window.history.replaceState({}, '', url.toString());
    }
    $(href).find('.select2').each(function () {
      if ($(this).data('select2')) $(this).select2('destroy');
    });
    if (typeof tthtcdInitSelect2 === 'function') {
      tthtcdInitSelect2($(href).find('select.select2'));
    }
  });

  function refreshPickCount() {
    var n = $('.student-pick-cb:checked').length;
    $('#student-picked-count').text(n);
    $('#btn-add-students').prop('disabled', n === 0);
  }

  $('#student-modal-filter').on('input', function () {
    var q = String($(this).val() || '').toLowerCase().trim();
    $('.student-pick-row').each(function () {
      var hay = $(this).attr('data-search') || '';
      $(this).toggle(!q || hay.indexOf(q) !== -1);
    });
    $('#student-check-all').prop('checked', false);
  });

  $('#student-check-all').on('change', function () {
    var on = $(this).is(':checked');
    $('.student-pick-row:visible .student-pick-cb').prop('checked', on);
    refreshPickCount();
  });

  $(document).on('change', '.student-pick-cb', refreshPickCount);

  $('#modal-add-students').on('hidden.bs.modal', function () {
    $('.student-pick-cb').prop('checked', false);
    $('#student-check-all').prop('checked', false);
    $('#student-modal-filter').val('');
    $('.student-pick-row').show();
    refreshPickCount();
  });

  $('#form-add-students').on('submit', function () {
    if ($('.student-pick-cb:checked').length === 0) {
      alert('Chọn ít nhất một học viên.');
      return false;
    }
  });
})();
</script>
@endpush
