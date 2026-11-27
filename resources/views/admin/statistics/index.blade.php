@extends('admin.layouts.app')
@section('title', 'Thống kê')
@section('page_title', 'Thống kê vận hành')
@section('page_subtitle', $setting->center_name.' · '.$setting->commune.', '.$setting->province)
@section('page_actions')
  <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">← Bảng điều khiển</a>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
@endpush

@section('content')
<div class="stats-page">
  <div class="kpi-grid stats-kpi">
    @foreach($kpis as $kpi)
      <div class="kpi-card {{ $kpi['tone'] }}">
        <a href="{{ $kpi['href'] }}">
          <div class="kpi-card__value">{{ number_format($kpi['value'], 0, ',', '.') }}</div>
          <div class="kpi-card__label">{{ $kpi['label'] }}</div>
          <div class="kpi-card__sub">{{ $kpi['sub'] }}</div>
        </a>
      </div>
    @endforeach
  </div>

  <div class="row">
    <div class="col-xl-8 mb-3">
      <div class="card card-panel h-100 mb-0">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span>Lượt truy cập &amp; học theo tháng</span>
          <span class="small text-muted">6 tháng gần nhất</span>
        </div>
        <div class="card-body">
          <canvas id="statsMonthlyChart" height="120"></canvas>
        </div>
      </div>
    </div>
    <div class="col-xl-4 mb-3">
      <div class="card card-panel h-100 mb-0">
        <div class="card-header">Tổng lượt xem nội dung</div>
        <div class="card-body">
          <ul class="stats-view-list">
            <li><span>Khóa học</span><strong>{{ number_format($contentViews['courses'], 0, ',', '.') }}</strong></li>
            <li><span>Tin bài</span><strong>{{ number_format($contentViews['posts'], 0, ',', '.') }}</strong></li>
            <li><span>Thư viện số</span><strong>{{ number_format($contentViews['library'], 0, ',', '.') }}</strong></li>
            <li><span>Văn bản</span><strong>{{ number_format($contentViews['documents'], 0, ',', '.') }}</strong></li>
            <li><span>Di tích</span><strong>{{ number_format($contentViews['heritage'], 0, ',', '.') }}</strong></li>
            <li><span>Gương học tập</span><strong>{{ number_format($contentViews['exemplary'], 0, ',', '.') }}</strong></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-xl-7 mb-3">
      <div class="card card-panel h-100 mb-0">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span>Bản đồ địa bàn · {{ $setting->commune }}</span>
          <span class="small text-muted">Học viên theo địa chỉ &amp; di tích</span>
        </div>
        <div class="card-body p-0">
          <div id="statsMap" class="stats-map" role="img" aria-label="Bản đồ thống kê {{ $setting->commune }}"></div>
          <div class="stats-map-legend">
            <span><i class="stats-dot stats-dot--center"></i> Trung tâm / UBND</span>
            <span><i class="stats-dot stats-dot--village"></i> Địa chỉ (học viên)</span>
            <span><i class="stats-dot stats-dot--heritage"></i> Di tích</span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-5 mb-3">
      <div class="card card-panel h-100 mb-0">
        <div class="card-header">Học viên theo địa chỉ</div>
        <div class="card-body">
          @php $maxVillage = max(1, (int) $studentsByVillage->max('total')); @endphp
          <ul class="stats-bar-list">
            @forelse($studentsByVillage as $row)
              <li>
                <div class="stats-bar-list__meta">
                  <strong>{{ $row->village }}</strong>
                  <span>{{ $row->total }} HV</span>
                </div>
                <div class="stats-bar">
                  <span style="width:{{ round($row->total / $maxVillage * 100) }}%"></span>
                </div>
              </li>
            @empty
              <li class="text-muted">Chưa có dữ liệu địa chỉ.</li>
            @endforelse
          </ul>

          <h6 class="mt-4 mb-2 text-muted text-uppercase" style="font-size:.7rem;letter-spacing:.08em">Lịch theo loại</h6>
          <div class="stats-chips">
            @forelse($eventKinds as $ek)
              <span class="stats-chip">{{ \App\Support\AdminLabels::eventKind($ek->kind) }} · {{ $ek->total }}</span>
            @empty
              <span class="text-muted small">Chưa có lịch.</span>
            @endforelse
            <span class="stats-chip">Gallery · {{ $galleryCount }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-6 mb-3">
      <div class="card card-panel h-100 mb-0">
        <div class="card-header d-flex justify-content-between">
          <span>Top khóa học (lượt xem)</span>
          <a href="{{ route('admin.courses.index') }}" class="small">Quản lý</a>
        </div>
        <div class="card-body p-0">
          <table class="table table-sm table-data mb-0">
            <thead class="thead-light"><tr><th>Khóa học</th><th class="text-right">Xem</th></tr></thead>
            <tbody>
            @forelse($topCourses as $c)
              <tr>
                <td><a href="{{ route('admin.courses.edit', $c) }}">{{ \Illuminate\Support\Str::limit($c->title, 48) }}</a></td>
                <td class="text-right">{{ number_format((int) $c->views, 0, ',', '.') }}</td>
              </tr>
            @empty
              <tr><td colspan="2" class="text-muted text-center py-3">Chưa có dữ liệu.</td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-6 mb-3">
      <div class="card card-panel h-100 mb-0">
        <div class="card-header d-flex justify-content-between">
          <span>Top tin bài (lượt xem)</span>
          <a href="{{ route('admin.news.index') }}" class="small">Quản lý</a>
        </div>
        <div class="card-body p-0">
          <table class="table table-sm table-data mb-0">
            <thead class="thead-light"><tr><th>Tin</th><th class="text-right">Xem</th></tr></thead>
            <tbody>
            @forelse($topPosts as $p)
              <tr>
                <td>
                  <a href="{{ route('admin.posts.edit', $p) }}">{{ \Illuminate\Support\Str::limit($p->title, 48) }}</a>
                  <div class="small text-muted">{{ $p->kind === 'thong-bao' ? 'Thông báo' : 'Tin tức' }}</div>
                </td>
                <td class="text-right">{{ number_format((int) $p->views, 0, ',', '.') }}</td>
              </tr>
            @empty
              <tr><td colspan="2" class="text-muted text-center py-3">Chưa có dữ liệu.</td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var labels = @json($chartLabels);
  var visits = @json($chartVisits);
  var learns = @json($chartLearns);

  var canvas = document.getElementById('statsMonthlyChart');
  if (canvas && window.Chart) {
    new Chart(canvas, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [
          {
            label: 'Lượt xem cổng',
            data: visits,
            borderColor: '#1f4e79',
            backgroundColor: 'rgba(31,78,121,.12)',
            fill: true,
            tension: 0.35,
            borderWidth: 2,
            pointRadius: 3
          },
          {
            label: 'Lượt học',
            data: learns,
            borderColor: '#2f7a55',
            backgroundColor: 'rgba(47,122,85,.10)',
            fill: true,
            tension: 0.35,
            borderWidth: 2,
            pointRadius: 3
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: { position: 'bottom', labels: { boxWidth: 12, usePointStyle: true } }
        },
        scales: {
          y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.06)' } },
          x: { grid: { display: false } }
        }
      }
    });
  }

  var mapEl = document.getElementById('statsMap');
  if (mapEl && window.L) {
    var center = @json($mapCenter);
    var villages = @json($villageMarkers);
    var heritage = @json($heritageMarkers);

    var map = L.map(mapEl, { scrollWheelZoom: false }).setView([center.lat, center.lng], center.zoom || 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 18,
      attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    var centerIcon = L.divIcon({ className: 'stats-marker stats-marker--center', html: '<span></span>', iconSize: [18, 18], iconAnchor: [9, 9] });
    L.marker([center.lat, center.lng], { icon: centerIcon })
      .addTo(map)
      .bindPopup('<strong>' + (center.label || 'Trung tâm') + '</strong>');

    villages.forEach(function (v) {
      var r = 10 + Math.min(18, (v.total || 1) * 3);
      L.circleMarker([v.lat, v.lng], {
        radius: r,
        color: '#1c5236',
        weight: 2,
        fillColor: '#2f7a55',
        fillOpacity: 0.55
      }).addTo(map).bindPopup('<strong>' + v.name + '</strong><br>' + v.total + ' học viên');
    });

    heritage.forEach(function (h) {
      var icon = L.divIcon({ className: 'stats-marker stats-marker--heritage', html: '<span></span>', iconSize: [14, 14], iconAnchor: [7, 7] });
      L.marker([h.lat, h.lng], { icon: icon })
        .addTo(map)
        .bindPopup('<strong>' + h.name + '</strong>' + (h.meta ? '<br><span style="color:#667">' + h.meta + '</span>' : ''));
    });

    setTimeout(function () { map.invalidateSize(); }, 200);
  }
});
</script>
@endpush
