# Phân tích & đặc tả chức năng phần mềm

**Sản phẩm:** Website / CMS–LMS Trung tâm Học tập cộng đồng xã Triệu Phong  
**Đơn vị nghiên cứu & xây dựng:** TPT SOFTWARE (Bên B)  
**Phiên bản:** 1.0 · 30/11/2026  
**Tài liệu kèm:** `01-dac-ta-yeu-cau.md`, `02-thiet-ke-kien-truc.md`, `05-wireframe-prototype.html`

---

## 1. Mục đích tài liệu

Mô tả chi tiết chức năng phần mềm do Bên B tự phân tích, thiết kế và hiện thực: đối tượng dùng, use case, luồng xử lý, ràng buộc và tiêu chí chấp nhận — làm cơ sở nghiệm thu / bàn giao.

## 2. Đối tượng sử dụng (Actors)

| Actor | Mô tả | Cổng chính |
|-------|--------|------------|
| Khách (Anonymous) | Người dân xem thông tin, gửi form | Website công khai |
| Học viên (Student) | Có tài khoản, học khóa / xem lịch lớp | `/hoc-vien`, `/hoc/{slug}` |
| Giáo viên (Teacher) | Quản lý lớp được phân công | `/giao-vien` |
| Người duyệt (Reviewer) | Duyệt tin/thông báo | `/quan-tri` (phân quyền) |
| Quản trị (Admin) | Toàn quyền CMS/LMS/hệ thống | `/quan-tri` |

## 3. Sơ đồ use case tổng quát

```
                    ┌────────────┐
                    │  Khách     │
                    └─────┬──────┘
          xem tin/khóa/lịch/form│
                    ▼
            ┌───────────────┐
            │ Website public│
            └───────┬───────┘
                    │ đăng ký tài khoản / đăng nhập
         ┌──────────┼──────────┐
         ▼          ▼          ▼
     Học viên   Giáo viên   Admin/Reviewer
         │          │          │
    học bài    điểm danh   CMS + LMS + cấu hình
```

## 4. Đặc tả chức năng theo module

### 4.1. UC-AUTH — Xác thực

| Mã | Use case | Actor | Mô tả | Tiêu chí chấp nhận |
|----|----------|-------|--------|-------------------|
| AUTH-01 | Đăng nhập | Tất cả user | Đăng nhập bằng email hoặc SĐT + mật khẩu tại `/dang-nhap` | Sai thông tin → báo lỗi; đúng → chuyển đúng cổng theo role |
| AUTH-02 | Đăng ký HV | Khách | Tạo tài khoản học viên tại `/dang-ky-tai-khoan` | Lưu `students` + `users`; có thể gửi mail nếu SMTP bật |
| AUTH-03 | Quên / đặt lại MK | User | Link reset qua email | Token hết hạn không dùng được |
| AUTH-04 | Đăng xuất | User đã login | Hủy session | Quay về trang đăng nhập / trang chủ |

### 4.2. UC-PUB — Website công khai

| Mã | Use case | Mô tả | Tiêu chí chấp nhận |
|----|----------|--------|-------------------|
| PUB-01 | Trang chủ | Hiển thị hero, tin, khóa, lịch, khối nội dung cấu hình được | Chỉ hiện nội dung đã xuất bản / cấu hình |
| PUB-02 | Tin tức / Thông báo | Danh sách + chi tiết theo slug | Chỉ `status = da-dang` |
| PUB-03 | Khóa học | Danh mục + chi tiết; CTA theo delivery/access | Nút Học ngay / Đăng ký / Link ngoài đúng cấu hình khóa |
| PUB-04 | Lịch hoạt động | Lọc tuần/tháng/quý/khoảng ngày | Kết quả khớp `calendar_events` |
| PUB-05 | Văn bản, Thư viện, Gallery, Di tích, Gương | Xem danh sách / chi tiết | Ẩn bản nháp / đã xóa mềm |
| PUB-06 | Form đăng ký học | Gửi `registrations` | Validate bắt buộc; optional reCAPTCHA |
| PUB-07 | Khảo sát / Góp ý | Lưu inbox admin | Admin xem được trong Hộp thư |

### 4.3. UC-CMS — Quản trị nội dung

| Mã | Use case | Actor | Mô tả | Tiêu chí chấp nhận |
|----|----------|-------|--------|-------------------|
| CMS-01 | CRUD tin / thông báo | Admin, Reviewer | Soạn TinyMCE, chọn danh mục, ảnh | Lưu nháp; gửi duyệt |
| CMS-02 | Quy trình duyệt | Reviewer/Admin | `nhap` → `cho-duyet` → `da-dang` / `tu-choi` | Public chỉ thấy `da-dang` |
| CMS-03 | CRUD trang, kế hoạch, văn bản, thư viện, lịch, gallery, di tích, gương, nhân sự | Admin (+ quyền) | Form Select2 + upload MediaUpload | File lưu `folder/Y/m/slug.ext` |
| CMS-04 | Thùng rác / khôi phục | Admin | Soft delete + restore / force | Bản ghi xóa mềm không hiện public |

### 4.4. UC-LMS — Đào tạo

| Mã | Use case | Mô tả | Tiêu chí chấp nhận |
|----|----------|--------|-------------------|
| LMS-01 | Quản lý khóa học | Tiêu đề, slug, lessons JSON, objectives, delivery, access, taxonomy | Public CTA / gate học đúng `delivery` + `access` |
| LMS-02 | Quản lý lớp | Gắn khóa, GV, HV (pivot) | Teacher chỉ thấy lớp được phân |
| LMS-03 | Điểm danh buổi học | `class_sessions` + attendance | Lưu trạng thái có mặt / vắng |
| LMS-04 | Đăng ký → xếp lớp | Inbox registrations → enroll vào lớp | Có thể tạo/gắn HV |
| LMS-05 | Học bài (player) | `/hoc/{course}/{lesson?}` | `CourseAccess` chặn khi không đủ quyền; ghi tiến độ khi HV login |

**Ma trận delivery × access**

| delivery \ access | `cong-khai` | `can-dang-nhap` | `theo-lop` |
|-------------------|-------------|-----------------|------------|
| Tự học online | Học không login | Bắt login | (không dùng) |
| Xếp lớp | — | — | Phải thuộc lớp / đăng ký |

### 4.5. UC-PORTAL — Cổng GV / HV

| Mã | Use case | Actor | Mô tả |
|----|----------|-------|--------|
| POR-01 | Dashboard GV | Teacher | Tổng quan lớp / lịch |
| POR-02 | Điểm danh / HV scoped | Teacher | Chỉ dữ liệu lớp mình |
| POR-03 | Dashboard HV | Student | Học tiếp, khóa của tôi |
| POR-04 | Lịch học HV | Student | Buổi học của lớp đang tham gia |

### 4.6. UC-SYS — Hệ thống

| Mã | Use case | Mô tả | Tiêu chí chấp nhận |
|----|----------|--------|-------------------|
| SYS-01 | Cấu hình website | Tên đơn vị, nhãn địa bàn, logo, SEO, SMTP, reCAPTCHA, map | Public/admin đọc từ `site_settings` |
| SYS-02 | Phân quyền menu | Theo role admin/reviewer | Menu/route ẩn khi không có quyền |
| SYS-03 | Backup CSDL | Admin tải / artisan backup | Chỉ admin |
| SYS-04 | Người dùng | CRUD user gắn role / teacher / student | Đồng bộ portal account |

## 5. Ràng buộc & quy tắc nghiệp vụ

1. HTML nội dung làm sạch bằng `HtmlSanitizer` trước khi render (`@safeHtml`).  
2. Đăng nhập sai bị throttle.  
3. Upload ảnh có thể crop (CropperJS) theo field admin.  
4. Teacher **không** vào `/quan-tri`.  
5. Nhãn “Xã/Phường…”, “Thôn/Tổ…” cấu hình được — không hardcode một loại đơn vị.  

## 6. Yêu cầu phi chức năng (tóm tắt kiểm chứng)

| Nhóm | Yêu cầu | Cách kiểm |
|------|---------|-----------|
| Hiệu năng | Trang list phân trang | Mở danh sách tin/khóa > 10 bản ghi |
| Bảo mật | Role middleware + permission | User sai role bị 403 |
| Tương thích | Desktop + mobile menu | Viewport hẹp vẫn điều hướng được |
| Vận hành | Docker Compose / migrate --seed | Theo README / AGENTS.md |

## 7. Ma trận truy vết tài liệu

| Hạng mục hợp đồng | Tài liệu Bên B |
|-------------------|----------------|
| Tài liệu kiến trúc hệ thống | `02-thiet-ke-kien-truc.md` |
| Wireframe / Prototype | `05-wireframe-prototype.html` (+ ảnh prototype thực tế `docs/huong-dan/images/`) |
| Phân tích đặc tả chức năng | **Tài liệu này** + `01-dac-ta-yeu-cau.md` |

## 8. Cam kết nguồn gốc

Toàn bộ phân tích, thiết kế chức năng và hiện thực mã nghiệp vụ nêu trên do **TPT SOFTWARE** tự nghiên cứu và xây dựng trên nền tảng mã nguồn mở Laravel (giấy phép MIT) và các thư viện liệt kê trong hồ sơ Excel bàn giao.
