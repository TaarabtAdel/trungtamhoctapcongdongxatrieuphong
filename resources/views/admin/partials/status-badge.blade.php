@php
  $labels = [
    'nhap' => 'Nháp',
    'cho-duyet' => 'Chờ duyệt',
    'da-dang' => 'Đã đăng',
    'tu-choi' => 'Từ chối',
    'moi' => 'Mới',
    'dang-xu-ly' => 'Đang xử lý',
    'da-tra-loi' => 'Đã trả lời',
    'da-lien-he' => 'Đã liên hệ',
    'da-xep-lop' => 'Đã xếp lớp',
    'xong' => 'Hoàn tất',
    'ket-thuc' => 'Kết thúc',
  ];
  $key = (string) $status;
  $label = $labels[$key] ?? str_replace('-', ' ', $key);
  $known = ['nhap', 'cho-duyet', 'da-dang', 'tu-choi', 'moi', 'dang-xu-ly', 'da-tra-loi'];
  $class = in_array($key, $known, true) ? 'badge-status-'.$key : 'badge-status-default';
@endphp
<span class="badge-status {{ $class }}">{{ $label }}</span>
