<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  @include('partials.favicon')
  <title>{{ $current['title'] ?? 'Học' }} — {{ $course->title }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body class="learn-shell">
  <div class="learn-top">
    <div>
      <div class="small text-muted">{{ $course->title }}</div>
      <strong>{{ $current['title'] ?? '' }}</strong>
    </div>
    <div class="d-flex align-items-center" style="gap:.75rem;min-width:180px">
      <div class="flex-grow-1">
        <div class="small mb-1">{{ $pct }}%</div>
        <div class="progress-thin"><span style="width:{{ $pct }}%"></span></div>
      </div>
      <a href="{{ $exitUrl }}" class="btn btn-sm btn-outline-light">Thoát</a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success m-3">{{ session('success') }}</div>
  @endif
  @if(! $canTrack)
    <div class="alert alert-info m-3 mb-0">
      @if($isGuest)
        Bạn đang xem ở chế độ khách — tiến độ không được lưu.
        <a href="{{ route('login') }}">Đăng nhập</a>
        hoặc <a href="{{ route('register.account') }}">đăng ký tài khoản</a> để lưu tiến độ.
      @else
        Tài khoản hiện tại không ghi được tiến độ học viên.
      @endif
    </div>
  @endif

  <div class="learn-layout">
    <aside class="learn-toc">
      <div class="small text-muted mb-2 font-weight-bold">MỤC LỤC</div>
      @foreach($lessons as $l)
        @php
          $id = (string)($l['id'] ?? '');
          $done = in_array($id, $completed, true);
        @endphp
        <a href="{{ route('student.learn', [$course, $id]) }}"
           class="{{ $id === $lessonId ? 'is-active' : '' }} {{ $done ? 'is-done' : '' }}">
          {{ $done ? '✓ ' : '' }}{{ $l['title'] ?? 'Bài' }}
          <div class="small opacity-75">{{ $l['type'] ?? '' }} · {{ $l['duration'] ?? '' }}</div>
        </a>
      @endforeach
    </aside>

    <main class="learn-main">
      <div class="learn-card">
        <div class="mb-3">
          <span class="badge badge-info">{{ $current['type'] ?? 'bài' }}</span>
          @if(!empty($current['duration']))
            <span class="text-muted small ml-2">{{ $current['duration'] }}</span>
          @endif
        </div>
        <h2 class="h4 mb-3">{{ $current['title'] ?? '' }}</h2>

        @php $type = $current['type'] ?? 'document'; @endphp

        @if($type === 'video')
          @php
            $videoContent = $current['video_url'] ?? $current['content'] ?? $current['url'] ?? '';
          @endphp
          <div class="embed-responsive embed-responsive-16by9 mb-3 bg-dark rounded">
            @if($videoContent !== '' && str_contains($videoContent, 'http'))
              <iframe class="embed-responsive-item" src="{{ $videoContent }}" allowfullscreen></iframe>
            @else
              <div class="d-flex align-items-center justify-content-center h-100 text-muted p-4 text-center">
                {{ $videoContent !== '' ? $videoContent : 'Video bài giảng (mô phỏng). Bấm hoàn thành khi đã xem xong.' }}
              </div>
            @endif
          </div>
          @if($canTrack)
            <form method="post" action="{{ route('student.learn.complete', [$course, $lessonId]) }}">
              @csrf
              <button class="btn btn-success">Tôi đã xem xong</button>
            </form>
          @endif

        @elseif($type === 'quiz')
          @php $quiz = $current['quiz'] ?? []; @endphp
          @if($canTrack)
            <form id="quiz-form" method="post" action="{{ route('student.learn.complete', [$course, $lessonId]) }}">
              @csrf
              <input type="hidden" name="score" id="quiz-score" value="0">
              @foreach($quiz as $qi => $q)
                <div class="mb-3 p-3 border border-secondary rounded">
                  <strong>Câu {{ $qi+1 }}. {{ $q['q'] ?? '' }}</strong>
                  @foreach(($q['options'] ?? []) as $oi => $opt)
                    <div class="custom-control custom-radio mt-2">
                      <input type="radio" class="custom-control-input quiz-opt" name="q{{ $qi }}" id="q{{ $qi }}_{{ $oi }}"
                             value="{{ $oi }}" data-answer="{{ $q['answer'] ?? 0 }}">
                      <label class="custom-control-label" for="q{{ $qi }}_{{ $oi }}">{{ $opt }}</label>
                    </div>
                  @endforeach
                </div>
              @endforeach
              <button type="button" class="btn btn-primary" id="quiz-submit">Nộp bài</button>
            </form>
            <p class="small text-muted mt-2">Cần đạt từ 60 điểm trở lên để hoàn thành bài kiểm tra.</p>
          @else
            <p class="text-muted">Đăng nhập học viên để làm bài kiểm tra và lưu điểm.</p>
          @endif

        @else
          <div class="mb-4 learn-content">@safeHtml($current['content'] ?? '<p>Nội dung tài liệu.</p>')</div>
          @if($canTrack)
            <form method="post" action="{{ route('student.learn.complete', [$course, $lessonId]) }}">
              @csrf
              <button class="btn btn-success">Tôi đã đọc xong</button>
            </form>
          @endif
        @endif

        <div class="d-flex justify-content-between mt-4 pt-3 border-top border-secondary">
          @if($prev)
            <a class="btn btn-sm btn-outline-light" href="{{ route('student.learn', [$course, $prev]) }}">← Bài trước</a>
          @else
            <span></span>
          @endif
          @if($next)
            <a class="btn btn-sm btn-outline-light" href="{{ route('student.learn', [$course, $next]) }}">Bài sau →</a>
          @endif
        </div>
      </div>
    </main>
  </div>

<script>
(function () {
  var btn = document.getElementById('quiz-submit');
  if (!btn) return;
  btn.addEventListener('click', function () {
    var groups = {};
    document.querySelectorAll('.quiz-opt').forEach(function (el) {
      groups[el.name] = groups[el.name] || { answer: parseInt(el.getAttribute('data-answer'), 10) || 0, picked: null };
      if (el.checked) groups[el.name].picked = parseInt(el.value, 10);
    });
    var keys = Object.keys(groups);
    if (!keys.length) { alert('Không có câu hỏi.'); return; }
    var correct = 0;
    keys.forEach(function (k) {
      if (groups[k].picked === null) { alert('Hãy trả lời hết các câu.'); throw 'incomplete'; }
      if (groups[k].picked === groups[k].answer) correct++;
    });
    var score = Math.round((correct / keys.length) * 100);
    document.getElementById('quiz-score').value = score;
    if (score < 60) {
      alert('Bạn đạt ' + score + ' điểm. Cần ≥ 60 để hoàn thành. Hãy thử lại.');
      return;
    }
    document.getElementById('quiz-form').submit();
  });
})();
</script>
</body>
</html>
