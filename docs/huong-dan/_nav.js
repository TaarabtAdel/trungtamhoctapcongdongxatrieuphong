/* Sidebar dùng chung — nhúng cuối body mỗi trang */
(function () {
  var page = document.body.getAttribute('data-page') || '';
  var items = [
    { group: 'Bắt đầu' },
    { id: 'index', href: 'index.html', label: 'Trang chủ hướng dẫn' },
    { id: 'dang-nhap', href: '01-dang-nhap.html', label: '1. Đăng nhập / Đăng ký' },
    { id: 'website', href: '02-website-cong-khai.html', label: '2. Website công khai' },
    { group: 'Bản đồ nội dung web' },
    { id: 'map-web', href: '11-map-noi-dung-web.html', label: 'Trang web → quản lý ở đâu' },
    { id: 'map-home', href: '12-map-trang-chu.html', label: 'Chi tiết từng khối trang chủ' },
    { group: 'Quản trị viên' },
    { id: 'admin-tong-quan', href: '03-admin-tong-quan.html', label: '3. Vào quản trị' },
    { id: 'admin-tin', href: '04-admin-tin-tuc.html', label: '4. Đăng tin / thông báo' },
    { id: 'admin-khoa', href: '05-admin-khoa-hoc.html', label: '5. Khóa học LMS' },
    { id: 'admin-lop', href: '06-admin-lop-dang-ky.html', label: '6. Đăng ký · Lớp · Điểm danh' },
    { id: 'admin-khac', href: '07-admin-noi-dung-khac.html', label: '7. Lịch · Cấu hình · Khác' },
    { group: 'Giáo viên & Học viên' },
    { id: 'giao-vien', href: '08-giao-vien.html', label: '8. Cổng giáo viên' },
    { id: 'hoc-vien', href: '09-hoc-vien.html', label: '9. Cổng học viên' },
    { id: 'faq', href: '10-faq.html', label: '10. Câu hỏi thường gặp' },
  ];

  var html = '<div class="sidebar__brand">Hướng dẫn sử dụng<small>TTHTCĐ Triệu Phong</small></div><nav>';
  items.forEach(function (it) {
    if (it.group) {
      html += '<div class="sidebar__group">' + it.group + '</div>';
      return;
    }
    html += '<a href="' + it.href + '"' + (it.id === page ? ' class="is-active"' : '') + '>' + it.label + '</a>';
  });
  html += '</nav>';

  var el = document.getElementById('sidebar');
  if (el) el.innerHTML = html;
})();
