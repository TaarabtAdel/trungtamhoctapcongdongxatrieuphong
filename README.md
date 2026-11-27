# TTHTCĐ Laravel — CMS + LMS đầy đủ (PHP 8.1 / Laravel 10)

Backend Laravel cho **Trung tâm Học tập cộng đồng xã Triệu Phong**: website công khai + quản trị `/quan-tri` (TinyMCE, Select2, layout kiểu laravel-moto).

## Chạy nhanh (Docker, không cần PHP local)

```bash
cd /Users/tpt/CODE/tthtcd-laravel

# DB SQLite đã seed sẵn sau lần migrate:fresh --seed
docker run --rm -v "$(pwd):/app" -w /app -p 8085:8000 \
  -e DB_CONNECTION=sqlite -e DB_DATABASE=/app/database/database.sqlite \
  composer:2 php artisan serve --host=0.0.0.0 --port=8000
```

Mở: http://localhost:8085

### Tài khoản

| Vai trò | Email | Mật khẩu |
|---------|-------|----------|
| Admin | `admin@tthtcd.local` | `Tthtcd@2026` |
| Reviewer | `reviewer@tthtcd.local` | `Tthtcd@2026` |
| Teacher | `teacher@tthtcd.local` | `Tthtcd@2026` |

Đăng nhập: `/quan-tri/dang-nhap`

## Module công khai

- Trang chủ, giới thiệu, tổ chức – nhân sự, liên hệ  
- Tin tức / thông báo (HTML)  
- Khóa học LMS + chi tiết bài học  
- Lịch hoạt động, văn bản, thư viện số, gallery, gương học tập  
- **Lịch sử địa phương** + bài chi tiết di tích (10 điểm Triệu Phong)  
- Form: đăng ký học, khảo sát, góp ý  

## Module quản trị (CRUD)

| Nhóm | Module |
|------|--------|
| Nội dung | Tin bài (workflow duyệt), di tích, khóa học, lớp học, điểm danh, văn bản (upload), thư viện, lịch, gallery (upload), gương học tập |
| Nhân sự | Giáo viên, học viên, tổ chức – nhân sự, người dùng |
| Hộp thư | Đăng ký học, khảo sát, phản ánh – góp ý (trả lời TinyMCE) |
| Hệ thống | Thống kê, cấu hình website |

### Editor & Select2

- TinyMCE 6 (CDN) trên tin bài, khóa học, di tích, góp ý, …  
- Select2 + theme Bootstrap 4 trên mọi form chọn  

### Duyệt tin (kiểu WordPress)

Trạng thái: `nhap` → `cho-duyet` → `da-dang` / `tu-choi`  
Nút Gửi duyệt / Duyệt / Từ chối trên form tin bài (admin & reviewer).

## Seed dữ liệu

`php artisan migrate:fresh --seed` nạp:

- Cấu hình website Triệu Phong  
- 6 nhóm chương trình, giáo viên/học viên, 2 khóa học, 1 lớp  
- 2 tin bài, 10 di tích (JSON từ demo React), văn bản, thư viện, lịch, gallery, gương, nhân sự, đăng ký, khảo sát, góp ý, thống kê tháng  

## MySQL (production)

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=tthtcd
DB_USERNAME=root
DB_PASSWORD=...
```

```bash
php artisan migrate --seed
php artisan storage:link
```

Cấu hình xã / tên trung tâm: **Quản trị → Cấu hình website**. Upload lưu tại `storage/app/public` (posts, documents, gallery, exemplary).

## Cấu trúc chính

```
app/Http/Controllers/Admin/*     # CRUD quản trị
app/Http/Controllers/Public/*    # Website công khai
app/Models/*                     # Eloquent
app/Support/MediaUpload.php      # Upload file
config/admin_menu.php            # Menu tab quản trị
database/seeders/data/heritage_trieu_phong.json
resources/views/admin|public/*
```
