@extends('admin.layouts.app')
@section('title', 'Cấu hình website')
@section('page_title', 'Cấu hình website')
@section('page_subtitle', 'Thông tin trung tâm, hero trang chủ, footer và cấu hình hệ thống')
@section('page_actions')
  <a href="{{ route('home') }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem website ↗</a>
@endsection

@section('content')
@php
  $tab = old('tab', $activeTab ?? 'trung-tam');
  if ($tab === 'trang-tinh') {
      $tab = 'trung-tam';
  }
  $learnLinksText = old('footer_learn_links_text');
  if ($learnLinksText === null) {
      $learnLinksText = collect($setting->footer_learn_links ?? [])->map(function ($l) {
          return trim(($l['title'] ?? '').' | '.($l['url'] ?? '').' | '.($l['blurb'] ?? ''), ' |');
      })->implode("\n");
  }
@endphp

<form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" id="settingsForm">
  @csrf @method('PUT')
  <input type="hidden" name="tab" id="settingsActiveTab" value="{{ $tab }}">

  <ul class="nav admin-tabs" role="tablist">
    <li class="nav-item"><a class="nav-link {{ $tab === 'trung-tam' ? 'active' : '' }}" data-toggle="tab" href="#tab-trung-tam">Trung tâm</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'hero' ? 'active' : '' }}" data-toggle="tab" href="#tab-hero">Hero trang chủ</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'footer' ? 'active' : '' }}" data-toggle="tab" href="#tab-footer">Footer</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'dia-ban' ? 'active' : '' }}" data-toggle="tab" href="#tab-dia-ban">Địa bàn</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'ban-do' ? 'active' : '' }}" data-toggle="tab" href="#tab-ban-do">Bản đồ trang</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'email' ? 'active' : '' }}" data-toggle="tab" href="#tab-email">Email / SMTP</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'bao-mat' ? 'active' : '' }}" data-toggle="tab" href="#tab-bao-mat">Bảo mật</a></li>
  </ul>

  <div class="tab-content">
    <div class="tab-pane fade {{ $tab === 'trung-tam' ? 'show active' : '' }}" id="tab-trung-tam">
      <div class="card card-panel mb-3">
        <div class="card-header">Thông tin trung tâm / đơn vị</div>
        <div class="card-body">
          <div class="form-row">
            <div class="form-group col-md-4">
              <label>Tên đơn vị <span class="text-danger">*</span></label>
              <input name="commune" class="form-control" value="{{ old('commune', $setting->commune) }}" required placeholder="VD: Triệu Phong, Đông Giang…">
              <small class="form-text text-muted">Tên xã / phường / thị trấn (không gồm tiền tố).</small>
            </div>
            <div class="form-group col-md-4">
              <label>Tỉnh <span class="text-danger">*</span></label>
              <input name="province" class="form-control" value="{{ old('province', $setting->province) }}" required>
            </div>
            <div class="form-group col-md-4">
              <label>Tên ngắn <span class="text-danger">*</span></label>
              <input name="short_name" class="form-control" value="{{ old('short_name', $setting->short_name) }}" required>
            </div>
          </div>
          <div class="form-group">
            <label>Tên trung tâm đầy đủ <span class="text-danger">*</span></label>
            <input name="center_name" class="form-control" value="{{ old('center_name', $setting->center_name) }}" required>
          </div>
          <div class="form-group mb-0">
            <label>Cơ quan chủ quản <span class="text-danger">*</span></label>
            <input name="agency" class="form-control" value="{{ old('agency', $setting->agency) }}" required>
          </div>
        </div>
      </div>

      <div class="card card-panel mb-3">
        <div class="card-header">Logo &amp; favicon</div>
        <div class="card-body">
          <div class="form-row align-items-start">
            <div class="form-group col-md-7 mb-md-0">
              @include('admin.partials.image-crop-field', [
                'name' => 'logo_file',
                'label' => 'Upload logo',
                'aspect' => '1/1',
                'width' => 512,
                'height' => 512,
                'hint' => 'Khuyến nghị PNG/SVG nền trong suốt hoặc vuông 512×512. Để trống = logo mặc định.',
                'preview' => $setting->logoUrl(),
              ])
              @if($setting->hasCustomLogo())
                <div class="custom-control custom-checkbox mt-2">
                  <input type="checkbox" class="custom-control-input" id="remove_logo" name="remove_logo" value="1">
                  <label class="custom-control-label text-danger" for="remove_logo">Gỡ logo tùy chỉnh, dùng logo mặc định</label>
                </div>
              @endif
            </div>
            <div class="form-group col-md-5 mb-0">
              <label class="d-block">Xem trước logo</label>
              <div class="border rounded p-3 bg-white d-flex align-items-center" style="gap:.75rem;min-height:88px">
                @if($setting->logoUrl())
                  <img src="{{ $setting->logoUrl() }}" alt="Logo" style="width:56px;height:56px;object-fit:contain">
                @else
                  <span class="text-muted small">Chưa upload — đang dùng logo SVG mặc định.</span>
                @endif
                <div class="min-w-0">
                  <div class="small text-muted text-uppercase" style="letter-spacing:.08em;font-weight:700">{{ $setting->footer_brand_kicker ?: 'Trung tâm Học tập cộng đồng' }}</div>
                  <div style="font-weight:700;color:var(--admin-primary)">{{ $setting->unitTitle() }}</div>
                </div>
              </div>
            </div>
          </div>
          <hr>
          <div class="form-row align-items-start">
            <div class="form-group col-md-7 mb-md-0">
              <label>Favicon</label>
              <input type="file" name="favicon_file" class="form-control-file" accept=".ico,.png,.svg,.jpg,.jpeg,.webp,image/*">
              <small class="form-text text-muted">ICO / PNG / SVG, khuyến nghị 32×32 hoặc 48×48 (tối đa 1MB). Nếu trống sẽ dùng logo.</small>
              @if($setting->hasCustomFavicon())
                <div class="custom-control custom-checkbox mt-2">
                  <input type="checkbox" class="custom-control-input" id="remove_favicon" name="remove_favicon" value="1">
                  <label class="custom-control-label text-danger" for="remove_favicon">Gỡ favicon tùy chỉnh</label>
                </div>
              @endif
            </div>
            <div class="form-group col-md-5 mb-0">
              <label class="d-block">Xem trước favicon</label>
              <div class="border rounded p-3 bg-white d-flex align-items-center" style="gap:.75rem;min-height:64px">
                @if($setting->faviconUrl())
                  <img src="{{ $setting->faviconUrl() }}" alt="Favicon" style="width:32px;height:32px;object-fit:contain">
                  <span class="small text-muted">Đang dùng favicon tùy chỉnh</span>
                @elseif($setting->logoUrl())
                  <img src="{{ $setting->logoUrl() }}" alt="Favicon" style="width:32px;height:32px;object-fit:contain">
                  <span class="small text-muted">Tạm dùng logo làm favicon</span>
                @else
                  <span class="text-muted small">Chưa có favicon / logo</span>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card card-panel mb-3">
        <div class="card-header">Liên hệ & SEO</div>
        <div class="card-body">
          <div class="form-row">
            <div class="form-group col-md-4"><label>Hotline</label><input name="hotline" class="form-control" value="{{ old('hotline', $setting->hotline) }}"></div>
            <div class="form-group col-md-4"><label>Email</label><input name="email" class="form-control" value="{{ old('email', $setting->email) }}"></div>
            <div class="form-group col-md-4"><label>Ẩn chuyên mục (id, phẩy)</label>
              <input name="hidden_sections" class="form-control" value="{{ old('hidden_sections', implode(',', $setting->hidden_sections ?? [])) }}" placeholder="vd: 14,16">
            </div>
          </div>
          <div class="form-group"><label>Địa chỉ</label><textarea name="address" class="form-control" rows="2">{{ old('address', $setting->address) }}</textarea></div>
          <div class="form-group mb-0"><label>Mô tả SEO</label><textarea name="seo_description" class="form-control" rows="2">{{ old('seo_description', $setting->seo_description) }}</textarea></div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade {{ $tab === 'hero' ? 'show active' : '' }}" id="tab-hero">
      <div class="card card-panel mb-3">
        <div class="card-header">Hero trang chủ <a class="small ml-2" href="{{ route('home') }}" target="_blank">/</a></div>
        <div class="card-body">
          <div class="form-group">
            <label>Dòng eyebrow</label>
            <input name="hero_eyebrow" class="form-control" value="{{ old('hero_eyebrow', $setting->hero_eyebrow) }}" placeholder="Cổng học tập cộng đồng · LMS">
          </div>
          <div class="form-group">
            <label>Tiêu đề hero</label>
            <textarea name="hero_title" class="form-control" rows="2" placeholder="Dòng 1&#10;Dòng 2">{{ old('hero_title', $setting->hero_title) }}</textarea>
            <small class="form-text text-muted">Mỗi dòng một dòng tiêu đề (tối đa 2 dòng hiển thị nổi).</small>
          </div>
          <div class="form-group">
            <label>Phụ đề hero</label>
            <textarea name="hero_subtitle" class="form-control" rows="2">{{ old('hero_subtitle', $setting->hero_subtitle) }}</textarea>
          </div>
          <div class="form-group">
            @include('admin.partials.image-crop-field', [
              'name' => 'hero_image_file',
              'label' => 'Ảnh nền hero',
              'aspect' => '1920/900',
              'width' => 1920,
              'height' => 900,
              'hint' => 'Khuyến nghị 1920×900 — chọn ảnh sẽ mở khung cắt',
              'preview' => $setting->hero_image ? \App\Support\MediaUpload::url($setting->hero_image) : asset('storage/placeholders/hero-1920x900.jpg'),
            ])
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Nút CTA 1 — nhãn</label>
              <input name="hero_cta1_label" class="form-control" value="{{ old('hero_cta1_label', $setting->hero_cta1_label) }}">
            </div>
            <div class="form-group col-md-6">
              <label>Nút CTA 1 — URL</label>
              <input name="hero_cta1_url" class="form-control" value="{{ old('hero_cta1_url', $setting->hero_cta1_url) }}" placeholder="/dang-ky">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Nút CTA 2 — nhãn</label>
              <input name="hero_cta2_label" class="form-control" value="{{ old('hero_cta2_label', $setting->hero_cta2_label) }}">
            </div>
            <div class="form-group col-md-6">
              <label>Nút CTA 2 — URL</label>
              <input name="hero_cta2_url" class="form-control" value="{{ old('hero_cta2_url', $setting->hero_cta2_url) }}" placeholder="/lich">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6 mb-0">
              <div class="form-check">
                <input type="checkbox" class="form-check-input" name="hero_show_search" value="1" id="hero_show_search" @checked(old('hero_show_search', $setting->hero_show_search))>
                <label class="form-check-label" for="hero_show_search">Hiện ô tìm khóa học</label>
              </div>
            </div>
            <div class="form-group col-md-6 mb-0">
              <div class="form-check">
                <input type="checkbox" class="form-check-input" name="hero_show_upcoming" value="1" id="hero_show_upcoming" @checked(old('hero_show_upcoming', $setting->hero_show_upcoming))>
                <label class="form-check-label" for="hero_show_upcoming">Hiện khối “Sắp diễn ra”</label>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade {{ $tab === 'footer' ? 'show active' : '' }}" id="tab-footer">
      <div class="card card-panel mb-3">
        <div class="card-header">Footer website</div>
        <div class="card-body">
          <div class="form-group">
            <label>Dòng kicker thương hiệu</label>
            <input name="footer_brand_kicker" class="form-control" value="{{ old('footer_brand_kicker', $setting->footer_brand_kicker) }}" placeholder="Trung tâm Học tập cộng đồng">
          </div>
          <div class="form-group">
            <label>Slogan</label>
            <input name="slogan" class="form-control" value="{{ old('slogan', $setting->slogan) }}">
          </div>
          <div class="form-group">
            <label>Ghi chú thêm (dưới liên hệ)</label>
            <textarea name="footer_note" class="form-control" rows="2">{{ old('footer_note', $setting->footer_note) }}</textarea>
          </div>
          <div class="form-group">
            <label>Dòng bản quyền</label>
            <input name="footer_copyright" class="form-control" value="{{ old('footer_copyright', $setting->footer_copyright) }}" placeholder="© {year} {center}. Cơ quan chủ quản: {agency}.">
            <small class="form-text text-muted">Để trống = mặc định. Placeholder: <code>{year}</code> <code>{center}</code> <code>{agency}</code> <code>{commune}</code> <code>{unit}</code> <code>{locality}</code></small>
          </div>
          <div class="form-group">
            <label>Dòng credit bên phải</label>
            <input name="footer_credit" class="form-control" value="{{ old('footer_credit', $setting->footer_credit) }}">
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <div class="form-check">
                <input type="checkbox" class="form-check-input" name="footer_show_sections" value="1" id="footer_show_sections" @checked(old('footer_show_sections', $setting->footer_show_sections))>
                <label class="form-check-label" for="footer_show_sections">Hiện cột “Chuyên mục”</label>
              </div>
            </div>
            <div class="form-group col-md-6">
              <div class="form-check">
                <input type="checkbox" class="form-check-input" name="footer_show_learn" value="1" id="footer_show_learn" @checked(old('footer_show_learn', $setting->footer_show_learn))>
                <label class="form-check-label" for="footer_show_learn">Hiện cột “Học tập trực tuyến”</label>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Link cột “Học tập trực tuyến”</label>
            <textarea name="footer_learn_links_text" class="form-control" rows="4" placeholder="Tiêu đề | URL">{{ $learnLinksText }}</textarea>
            <small class="form-text text-muted">Mỗi dòng: <code>Tiêu đề | /khoa-hoc</code>. Để trống = dùng link mặc định.</small>
          </div>
          <div class="form-group mb-0">
            <label>Lượt truy cập nền (cộng thêm vào thống kê footer)</label>
            <input type="number" min="0" name="visit_base" class="form-control" value="{{ old('visit_base', $setting->visit_base ?? 0) }}">
            <small class="form-text text-muted">Tổng hiển thị = số này + lượt đếm thật. Hôm nay chỉ đếm lượt thật trong ngày.</small>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade {{ $tab === 'dia-ban' ? 'show active' : '' }}" id="tab-dia-ban">
      <div class="card card-panel mb-3">
        <div class="card-header">Loại đơn vị hành chính</div>
        <div class="card-body">
          <p class="text-muted small mb-3">Dùng cho mọi nhãn trên hệ thống (form học viên, thống kê, logo…). Có thể đổi sang phường / tổ dân phố khi triển khai đơn vị khác.</p>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Nhãn cấp đơn vị <span class="text-danger">*</span></label>
              <input name="unit_label" class="form-control" list="unitLabelSuggestions"
                     value="{{ old('unit_label', $setting->unit_label ?: 'Xã') }}" required>
              <datalist id="unitLabelSuggestions">
                <option value="Xã"></option>
                <option value="Phường"></option>
                <option value="Thị trấn"></option>
              </datalist>
              <small class="form-text text-muted">VD: Xã, Phường, Thị trấn.</small>
            </div>
            <div class="form-group col-md-6">
              <label>Nhãn địa bàn nhỏ <span class="text-danger">*</span></label>
              <input name="locality_label" class="form-control" list="localityLabelSuggestions"
                     value="{{ old('locality_label', $setting->locality_label ?: 'Thôn') }}" required>
              <datalist id="localityLabelSuggestions">
                <option value="Thôn"></option>
                <option value="Tổ dân phố"></option>
                <option value="Khu phố"></option>
                <option value="Ấp"></option>
                <option value="Bản"></option>
              </datalist>
              <small class="form-text text-muted">VD: Thôn, Tổ dân phố, Khu phố, Ấp.</small>
            </div>
          </div>
          <div class="alert alert-light border mb-0 small">
            Xem trước: <strong>{{ old('unit_label', $setting->unitLabel()) }} {{ old('commune', $setting->commune) }}</strong>
            · địa bàn: <strong>{{ old('locality_label', $setting->localityLabel()) }}</strong>
          </div>
        </div>
      </div>

      <div class="card card-panel mb-3">
        <div class="card-header">Bản đồ thống kê (Leaflet)</div>
        <div class="card-body">
          <div class="form-row">
            <div class="form-group col-md-4">
              <label>Tâm bản đồ — vĩ độ</label>
              <input name="map_center_lat" type="number" step="0.0000001" class="form-control"
                     value="{{ old('map_center_lat', $setting->map_center_lat ?? $setting->mapCenter()['lat']) }}">
            </div>
            <div class="form-group col-md-4">
              <label>Kinh độ</label>
              <input name="map_center_lng" type="number" step="0.0000001" class="form-control"
                     value="{{ old('map_center_lng', $setting->map_center_lng ?? $setting->mapCenter()['lng']) }}">
            </div>
            <div class="form-group col-md-4">
              <label>Zoom</label>
              <input name="map_center_zoom" type="number" min="1" max="18" class="form-control"
                     value="{{ old('map_center_zoom', $setting->map_center_zoom ?? $setting->mapCenter()['zoom']) }}">
            </div>
          </div>
          <div class="form-group mb-0">
            <label>Điểm địa bàn (mỗi dòng: <code>Tên|lat|lng</code>)</label>
            <textarea name="map_localities_text" class="form-control" rows="8"
                      placeholder="Tổ 1|16.78|107.15">{{ old('map_localities_text', $setting->mapLocalitiesText()) }}</textarea>
            <small class="form-text text-muted">Tên phải khớp trường “Địa chỉ” của học viên để hiển thị trên bản đồ thống kê.</small>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade {{ $tab === 'ban-do' ? 'show active' : '' }}" id="tab-ban-do">
      <div class="card card-panel mb-3">
        <div class="card-header">Bản đồ trang công khai ↔ quản trị</div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-sm table-data mb-0">
              <thead class="thead-light">
              <tr>
                <th>Trang</th>
                <th>Nguồn dữ liệu</th>
                <th>Sửa ở đâu</th>
                <th>Ghi chú</th>
              </tr>
              </thead>
              <tbody>
              @foreach($siteMap as $row)
                <tr>
                  <td>
                    <a href="{{ url($row['path']) }}" target="_blank" rel="noopener">{{ $row['path'] }}</a>
                    <div class="small text-muted">{{ $row['label'] }}</div>
                  </td>
                  <td><code>{{ $row['source'] }}</code></td>
                  <td>
                    @if($row['admin'])
                      <a href="{{ route($row['admin']) }}">{{ $row['admin'] }}</a>
                    @else
                      —
                    @endif
                  </td>
                  <td>{{ $row['note'] }}</td>
                </tr>
              @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade {{ $tab === 'email' ? 'show active' : '' }}" id="tab-email">
      <div class="card card-panel mb-3">
        <div class="card-header">SMTP / gửi email hệ thống</div>
        <div class="card-body">
          <p class="text-muted small mb-3">Dùng cho quên mật khẩu, tài khoản mới, ghi danh lớp. Để trống host sẽ dùng cấu hình <code>.env</code>.</p>
          <div class="form-row">
            <div class="form-group col-md-3">
              <label>Mailer</label>
              <select name="mail_mailer" class="form-control select2">
                @foreach(['smtp' => 'SMTP', 'log' => 'Log (dev)', 'sendmail' => 'Sendmail'] as $val => $label)
                  <option value="{{ $val }}" @selected(old('mail_mailer', $setting->mail_mailer ?: 'smtp') === $val)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group col-md-5">
              <label>Host SMTP</label>
              <input name="mail_host" class="form-control" value="{{ old('mail_host', $setting->mail_host) }}" placeholder="smtp.gmail.com">
            </div>
            <div class="form-group col-md-2">
              <label>Port</label>
              <input type="number" name="mail_port" class="form-control" value="{{ old('mail_port', $setting->mail_port ?: 587) }}">
            </div>
            <div class="form-group col-md-2">
              <label>Mã hóa</label>
              <select name="mail_encryption" class="form-control select2">
                <option value="" @selected(old('mail_encryption', $setting->mail_encryption) === null || old('mail_encryption', $setting->mail_encryption) === '')>Không</option>
                <option value="tls" @selected(old('mail_encryption', $setting->mail_encryption) === 'tls')>TLS</option>
                <option value="ssl" @selected(old('mail_encryption', $setting->mail_encryption) === 'ssl')>SSL</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Username SMTP</label>
              <input name="mail_username" class="form-control" value="{{ old('mail_username', $setting->mail_username) }}" autocomplete="off">
            </div>
            <div class="form-group col-md-6">
              <label>Password SMTP {{ $setting->mail_password ? '(để trống nếu giữ nguyên)' : '' }}</label>
              <input type="password" name="mail_password" class="form-control" value="" autocomplete="new-password" placeholder="••••••••">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6 mb-0">
              <label>Email người gửi (From)</label>
              <input type="email" name="mail_from_address" class="form-control" value="{{ old('mail_from_address', $setting->mail_from_address ?: $setting->email) }}">
            </div>
            <div class="form-group col-md-6 mb-0">
              <label>Tên người gửi</label>
              <input name="mail_from_name" class="form-control" value="{{ old('mail_from_name', $setting->mail_from_name ?: $setting->center_name) }}">
            </div>
          </div>
        </div>
      </div>

      <div class="card card-panel mb-3">
        <div class="card-header">Thông báo tự động</div>
        <div class="card-body">
          <div class="form-check">
            <input type="hidden" name="mail_notify_account" value="0">
            <input type="checkbox" class="form-check-input" id="mail_notify_account" name="mail_notify_account" value="1" @checked(old('mail_notify_account', $setting->mail_notify_account ?? true))>
            <label class="form-check-label" for="mail_notify_account">Gửi email khi tạo / đổi mật khẩu tài khoản HV–GV</label>
          </div>
          <div class="form-check mb-0">
            <input type="hidden" name="mail_notify_enrollment" value="0">
            <input type="checkbox" class="form-check-input" id="mail_notify_enrollment" name="mail_notify_enrollment" value="1" @checked(old('mail_notify_enrollment', $setting->mail_notify_enrollment ?? true))>
            <label class="form-check-label" for="mail_notify_enrollment">Gửi email khi học viên được ghi danh vào lớp</label>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade {{ $tab === 'bao-mat' ? 'show active' : '' }}" id="tab-bao-mat">
      <div class="card card-panel mb-3">
        <div class="card-header">Google reCAPTCHA v2</div>
        <div class="card-body">
          <p class="text-muted small">Bảo vệ form Đăng ký / Khảo sát / Góp ý khỏi spam bot. Tạo khóa tại <a href="https://www.google.com/recaptcha/admin" target="_blank" rel="noopener">Google reCAPTCHA</a> (loại <strong>v2 Checkbox</strong>).</p>
          <div class="form-check mb-3">
            <input type="hidden" name="recaptcha_enabled" value="0">
            <input type="checkbox" class="form-check-input" id="recaptcha_enabled" name="recaptcha_enabled" value="1" @checked(old('recaptcha_enabled', $setting->recaptcha_enabled ?? false))>
            <label class="form-check-label" for="recaptcha_enabled">Bật reCAPTCHA trên form công khai</label>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Site key</label>
              <input name="recaptcha_site_key" class="form-control" value="{{ old('recaptcha_site_key', $setting->recaptcha_site_key) }}" autocomplete="off">
            </div>
            <div class="form-group col-md-6">
              <label>Secret key {{ $setting->recaptcha_secret_key ? '(để trống nếu giữ nguyên)' : '' }}</label>
              <input type="password" name="recaptcha_secret_key" class="form-control" value="" autocomplete="new-password" placeholder="••••••••">
            </div>
          </div>
          <p class="mb-0 small text-muted">Khi chưa bật / thiếu khóa, form vẫn gửi được (tiện môi trường local). Production nên bật.</p>
        </div>
      </div>
      <div class="card card-panel mb-3">
        <div class="card-header">Đã áp dụng trên hệ thống</div>
        <div class="card-body small mb-0">
          <ul class="mb-0 pl-3">
            <li>CSRF mọi form POST</li>
            <li>Giới hạn tốc độ: đăng nhập, form công khai, quên mật khẩu</li>
            <li>Làm sạch HTML TinyMCE (chặn script / sự kiện on*)</li>
            <li>Security headers (CSP, X-Frame-Options, nosniff…)</li>
            <li>SMTP / reCAPTCHA secret mã hóa khi lưu</li>
            <li>Backup CSDL: menu <strong>Hệ thống → Backup CSDL</strong> (chỉ admin)</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="form-actions mb-3" id="settingsSaveBar">
    <button class="btn btn-primary" type="submit">Lưu cấu hình</button>
  </div>
</form>

<div class="card card-panel mb-3" id="mail-test-box" style="{{ ($tab ?? '') === 'email' ? '' : 'display:none' }}">
  <div class="card-header">Gửi email thử</div>
  <div class="card-body">
    <form method="post" action="{{ route('admin.settings.mail-test') }}" class="form-inline">
      @csrf
      <label class="mr-2" for="test_email">Gửi tới</label>
      <input type="email" name="test_email" id="test_email" class="form-control mr-2 mb-2 mb-sm-0" style="min-width:240px" value="{{ old('test_email', auth()->user()->email) }}" required>
      <button type="submit" class="btn btn-outline-primary">Gửi thử</button>
    </form>
    <p class="text-muted small mt-2 mb-0">Lưu cấu hình SMTP trước, rồi gửi thử để kiểm tra.</p>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.tthtcdInitEditor) tthtcdInitEditor();
  var tabInput = document.getElementById('settingsActiveTab');
  var saveBar = document.getElementById('settingsSaveBar');
  function syncTab(hash) {
    var id = (hash || '').replace('#', '') || 'tab-trung-tam';
    var map = {
      'tab-trung-tam': 'trung-tam',
      'tab-hero': 'hero',
      'tab-footer': 'footer',
      'tab-dia-ban': 'dia-ban',
      'tab-ban-do': 'ban-do',
      'tab-email': 'email',
      'tab-bao-mat': 'bao-mat'
    };
    if (tabInput && map[id]) tabInput.value = map[id];
    if (saveBar) saveBar.style.display = (id === 'tab-ban-do') ? 'none' : '';
    var testBox = document.getElementById('mail-test-box');
    if (testBox) testBox.style.display = (id === 'tab-email') ? '' : 'none';
  }
  syncTab(document.querySelector('.admin-tabs .nav-link.active')?.getAttribute('href'));
  $('.admin-tabs a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    syncTab($(e.target).attr('href'));
    if (history.replaceState) {
      var key = tabInput ? tabInput.value : 'trung-tam';
      history.replaceState(null, '', '{{ route('admin.settings.edit') }}?tab=' + encodeURIComponent(key));
    }
  });
});
</script>
@endpush
