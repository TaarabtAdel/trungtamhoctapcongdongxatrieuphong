# TTHTCĐ Laravel — bộ nhớ dự án (đọc khi mở chat mới)

## Đây là gì

Backend **Laravel 10 / PHP 8.1** cho **Trung tâm Học tập cộng đồng (TTHTCĐ)**. Seed mặc định: xã **Triệu Phong**, tỉnh Quảng Trị — nhưng **không hardcode** loại đơn vị: cấu hình `unit_label` (Xã/Phường/Thị trấn) + `locality_label` (Thôn/Tổ dân phố/Khu phố…) trong **Quản trị → Cấu hình → Địa bàn**.

Song song với các demo frontend React/Vite (hash router, GitHub Pages):

| Thư mục | Đơn vị demo |
|---------|-----|
| `../demo-hoc-tap-cong-dong-trieu-phong` | Triệu Phong |
| `../demo-hoc-tap-cong-dong` | Cửa Tùng |
| `../demo-hoc-tap-cong-dong-nam-cua-viet` | Nam Cửa Việt |
| `../demo-hoc-tap-cong-dong-cam-lo` | Cam Lộ |
| `../demo-hoc-tap-cong-dong-trieu-co` | Triệu Cơ |

Demo FE chỉ là UI tĩnh + `localStorage`. **Repo này** là CMS/LMS thật: DB, admin, upload, duyệt tin.

Tham khảo giao diện admin: `../ManhLinh/khgplx/laravel-moto` (Bootstrap 4, Select2, menu tab).

---

## Chạy dự án

Máy host **không có PHP** — dùng Docker Compose (app PHP 8.1 + MySQL 8):

```bash
cd /Users/tpt/CODE/tthtcd-laravel
docker compose up -d --build
docker compose exec app php artisan migrate --seed --force
```

- Website: http://localhost:8085  
- Đăng nhập chung: http://localhost:8085/dang-nhap  
- Admin: http://localhost:8085/quan-tri  
- Giáo viên: http://localhost:8085/giao-vien  
- Học viên: http://localhost:8085/hoc-vien  
- MySQL host: `127.0.0.1:3308` (trong container: host `db`, DB/user/pass `tthtcd`)

`.env`: `DB_CONNECTION=mysql`, `DB_HOST=db`, `DB_DATABASE=tthtcd`, `DB_USERNAME=tthtcd`, `DB_PASSWORD=tthtcd`.

Reset DB + seed:

```bash
docker compose exec app php artisan migrate:fresh --seed --force
```

`php artisan storage:link` → `public/storage` → `storage/app/public`.

---

## Tài khoản seed

| Email | Role | Mật khẩu | Vào |
|-------|------|----------|-----|
| `admin@tthtcd.local` | admin | `Tthtcd@2026` | `/quan-tri` |
| `reviewer@tthtcd.local` | reviewer | `Tthtcd@2026` | `/quan-tri` |
| `teacher@tthtcd.local` | teacher | `Tthtcd@2026` | `/giao-vien` |
| `student@tthtcd.local` | student | `Tthtcd@2026` | `/hoc-vien` |

Middleware `role:admin,reviewer` cho admin; `role:teacher` / `role:student` cho portal.  
Teacher **không** còn vào `/quan-tri`.

Đăng nhập bằng **email hoặc SĐT** (`/dang-nhap`). Quên mật khẩu: `/quen-mat-khau`. HV/GV dùng `email`+`phone` (không còn `username`); đồng bộ User qua `App\Support\PortalAccount`.

Cấu hình đơn vị / tên trung tâm / nhãn địa bàn / bản đồ / logo+favicon / **SMTP email** / **reCAPTCHA**: **Quản trị → Cấu hình website** (tab Email, Bảo mật). SEO public (meta/OG/JSON-LD) tự gắn qua `App\Support\SeoBuilder` + layout `public.layouts.site` — không áp dụng trang học bài (`student/learn`). Backup CSDL: **Hệ thống → Backup CSDL** hoặc `php artisan tthtcd:backup-db` (chỉ admin). HTML CMS làm sạch bằng `HtmlSanitizer` / `@safeHtml`. `config/tthtcd_map.php` chỉ là fallback. `config/tthtcd.php` chỉ còn danh sách `roles`.

---

## Kiến trúc nhanh

```
app/Http/Controllers/Auth/*      Login chung
app/Http/Controllers/Admin/*     CRUD quản trị (admin + reviewer)
app/Http/Controllers/Teacher/*   Portal giáo viên (scoped)
app/Http/Controllers/Student/*   Portal học viên + lesson player
app/Http/Controllers/Public/*    Website công khai
app/Support/CourseProgressTracker.php  Ghi tiến độ học
app/Support/PortalScope.php            Scope lớp/HV theo role
config/admin_menu.php / teacher_menu.php / student_menu.php
resources/views/portal/**        Layout sidebar chung
resources/views/teacher|student/**
routes/web.php                   Public + auth
routes/admin.php                 /quan-tri
routes/teacher.php               /giao-vien
routes/student.php               /hoc-vien + /hoc/{course}/{lesson?}
```

Layout admin: `resources/views/admin/layouts/app.blade.php`  
- TinyMCE 6 CDN → `tthtcdInitEditor()`  
- Select2 + bootstrap4 theme → `tthtcdInitSelect2()` / class `.select2` / `.rich-editor`

---

## Module (đã làm đủ)

### Công khai (`routes/web.php`)

| URL | Việc |
|-----|------|
| `/` | Trang chủ |
| `/gioi-thieu`, `/to-chuc-nhan-su`, `/lien-he` | Giới thiệu / nhân sự / liên hệ |
| `/tin-tuc`, `/tin-tuc/{slug}` | Tin |
| `/khoa-hoc`, `/khoa-hoc/{course:slug}` | Khóa học LMS |
| `/lich` | Lịch hoạt động |
| `/van-ban`, `/thu-vien`, `/hinh-anh-video`, `/guong-hoc-tap` | Tài liệu / media / gương |
| `/lich-su-dia-phuong`, `/lich-su-dia-phuong/{id}` | Di tích + bài chi tiết |
| `/dang-ky`, `/khao-sat`, `/gop-y` | Form gửi vào DB |

### Quản trị (`/quan-tri`, prefix `admin.*`) — admin + reviewer

CRUD: posts, heritage, courses, classes, sessions (điểm danh), teachers, students, staff, documents (upload), library, events, gallery (upload), exemplary, users.  
Inbox: registrations, surveys, feedback (trả lời TinyMCE).  
Hệ thống: statistics, settings.

### Giáo viên (`/giao-vien`) / Học viên (`/hoc-vien`)

Teacher: tổng quan, lịch, lớp, điểm danh, HV scoped, khóa của mình, thống kê.  
Student: tổng quan (Học tiếp), khóa của tôi, lịch; player `/hoc/{course:slug}/{lesson?}`.

### Duyệt tin (kiểu WordPress)

Trạng thái: `nhap` → `cho-duyet` → `da-dang` | `tu-choi`  
Route: `admin.posts.submit` / `approve` / `reject` (admin + reviewer).

---

## Mapping FE → DB (quan trọng)

Nguồn type: `demo-hoc-tap-cong-dong-trieu-phong/src/types.ts`.

| FE | Bảng Laravel |
|----|----------------|
| Course + lessons JSON | `courses` (`lessons`, `objectives` JSON) |
| ClassRoom | `classes` (model `ClassRoom`) |
| ClassSession + attendance | `class_sessions` |
| Post | `posts` |
| OfficialDocument | `documents` |
| LibraryItem | `library_items` |
| CalendarEvent | `calendar_events` |
| HeritageSite | `heritage_sites` (`article`, `visit_tips` JSON) |
| Registration / Survey / Feedback | `registrations`, `survey_responses`, `feedback_messages` |
| SiteConfig | `site_settings` |

---

## Quy ước khi sửa code

1. Admin UI: Bootstrap **4** + jQuery + Select2 + TinyMCE — **không** đổi sang Tailwind/Vite SPA trừ khi được yêu cầu.  
2. Form chọn: class `select2`; nội dung dài: `rich-editor`.  
3. Upload: `App\Support\MediaUpload::store($request, $field, $folder, $current, $titleOrSlug)` — lưu `folder/Y/m/slug.ext` (kiểu WordPress), tên file slug hóa từ tiêu đề.  
4. Route admin nằm trong `middleware(['auth','staff'])`.  
5. Redirect login chưa auth → `route('login')`.  
6. Seed di tích: sửa JSON `database/seeders/data/heritage_trieu_phong.json` hoặc import lại từ `heritage.ts` của demo.  
7. Demo FE push GitHub chỉ thư mục `dist/` — **không** nhầm với repo Laravel này.

---

## Việc có thể làm tiếp (nếu được hỏi)

- Import đầy đủ `seed.ts` FE (nhiều khóa/lớp/tin hơn)  
- Multi-tenant / cấu hình theo từng xã (1 DB nhiều xã)  
- API JSON cho React FE thay localStorage  
- Phân quyền chi tiết theo menu (như `CayChucNang` laravel-moto)  
- MySQL production + deploy  

---

## Lịch sử ngữ cảnh chat gốc

- Làm 5 demo React TTHTCĐ theo báo giá LMS.  
- Thư viện số lấy sách từ sachweb.com (Referer chặn đọc thẳng → link `product.aspx`).  
- Module **Tìm hiểu lịch sử địa phương** + bài chi tiết; sửa bug menu `/lich` active nhầm với `/lich-su-dia-phuong` (`pathActive`).  
- User yêu cầu bản Laravel chuyên nghiệp (editor, select2, admin kiểu WordPress) → tạo repo này và hoàn thiện CRUD + public + seed.
