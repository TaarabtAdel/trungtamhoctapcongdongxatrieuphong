# Tài liệu kiến trúc hệ thống

**Sản phẩm:** TTHTCĐ Triệu Phong (Laravel CMS/LMS)  
**Đơn vị thiết kế:** TPT SOFTWARE (Bên B) — tự nghiên cứu, xây dựng  
**Phiên bản:** 1.1 · 30/11/2026  

---

## 1. Kiến trúc tổng quan

Hệ thống kiến trúc **monolith có phân tầng** (Laravel MVC + Support), tách cổng theo role, CSDL quan hệ MySQL, lưu file upload trên disk.

```
┌─────────────────────────────────────────────────────────┐
│  Trình duyệt (Public / Admin / GV / HV)                 │
└─────────────┬───────────────────────────────▲───────────┘
              │ HTTPS / HTTP                   │
┌─────────────▼───────────────────────────────┴───────────┐
│  Laravel 10 (PHP 8.1) — app container                   │
│  Routes: web / admin / teacher / student                │
│  Middleware: auth, role, admin.permission, security     │
│  Controllers → Support/Domain → Eloquent → MySQL 8      │
│  Storage: uploads (storage/app/public → public/storage) │
│  Mail (SMTP) · reCAPTCHA (optional) · Backup CSDL       │
└─────────────────────────────────────────────────────────┘
```

## 2. Phân lớp ứng dụng

| Lớp | Thành phần |
|-----|------------|
| Presentation | Blade (`resources/views/...`), CSS `public/css` |
| HTTP | Controllers theo namespace Public / Admin / Teacher / Student / Auth |
| Domain / Support | `App\Support\*` (CourseAccess, PortalAccount, SeoBuilder, HtmlSanitizer…) |
| Persistence | Eloquent Models + migrations |
| Infra | Docker Compose (app + MySQL), `.env` |

## 3. Sơ đồ module nghiệp vụ

```
Public Site          Admin CMS/LMS         Teacher Portal      Student Portal
─────────────        ─────────────         ──────────────      ──────────────
Home, Pages          Posts/Pages           Classes (scoped)    Dashboard
Courses, Learn CTA   Courses/Classes       Attendance          My courses
Calendar             Events                Course edit         Learn player
Docs/Library         Documents/Library     Students (scoped)   Schedule
Forms                Registrations/Inbox
Auth                 Settings/Users/Backup
```

## 4. Mô hình dữ liệu (các bảng chính)

| Nhóm | Bảng |
|------|------|
| Auth | `users`, `password_reset_tokens` |
| LMS | `courses`, `classes`, `class_sessions`, `course_progress`, `teachers`, `students`, `registrations`, `course_taxonomies`, `program_groups` |
| CMS | `posts`, `post_categories`, `pages`, `documents`, `library_items`, `library_categories`, `calendar_events`, `gallery_items`, `gallery_photos`, `heritage_sites`, `exemplary_people`, `staff_members`, `study_plans` |
| Hộp thư | `survey_responses`, `feedback_messages` |
| Hệ thống | `site_settings`, `role_permissions`, `visit_days`, `monthly_stats` |

Quan hệ chính:

- `courses` 1–N `classes`; `classes` N–N `students` (pivot); `class_sessions` thuộc `classes`  
- `users.teacher_id` / `users.student_id` gắn portal  
- `course_progress` theo `(student_id, course_id)`  
- `posts.kind` phân tin tức / thông báo; `status` duyệt  

## 5. Luồng nghiệp vụ tiêu biểu

### 5.1. Duyệt tin

`nhap` → (Gửi duyệt) → `cho-duyet` → (Duyệt) → `da-dang` | (Từ chối) → `tu-choi`

### 5.2. Học khóa tự phục vụ

Public course (`access=cong-khai|can-dang-nhap`) → `/hoc/{slug}` → `CourseAccess` gate → ghi `course_progress` nếu có HV đăng nhập  

### 5.3. Xếp lớp

Form `/dang-ky` → `registrations` → Admin xếp vào `classes` → HV học / điểm danh  

## 6. Giao diện

- Public: CSS tùy biến (`site.css`), font Be Vietnam Pro  
- Admin / Portal: Bootstrap 4, jQuery, Select2, TinyMCE 6, CropperJS (CDN)  
- Responsive + menu mobile  

## 7. Triển khai

- Dev: `docker compose up` — web `:8085`, MySQL `:3308`  
- Production: PHP-FPM/Apache + MySQL; `storage:link`; cấu hình SMTP/reCAPTCHA trong admin  
- Mã nguồn GitHub: nhánh `main` / tag phiên bản bàn giao  

## 8. Sơ đồ quan hệ dữ liệu (ER rút gọn)

```
users ──┬── teachers
        └── students ────┬── class_student (pivot) ── classes ── class_sessions
                         └── course_progress ── courses ── classes
courses ── course_taxonomies / program_groups
posts ── post_categories          registrations → (enroll) classes
site_settings · role_permissions · documents · library_items · …
```

## 9. Tài liệu liên quan (bộ hợp đồng)

| Hạng mục | File |
|----------|------|
| Phân tích đặc tả chức năng | `03-phan-tich-dac-ta-chuc-nang.md`, `01-dac-ta-yeu-cau.md` |
| Wireframe / Prototype | `05-wireframe-prototype.html` |
| Thư viện bên thứ ba | `Ho-so-ban-giao-TTHTCD-TrieuPhong.xlsx` |
| Hướng dẫn vận hành | `docs/huong-dan/` |
| Lịch sử phát triển | `04-lich-su-phat-trien.md` |
