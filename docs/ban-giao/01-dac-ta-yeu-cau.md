# Đặc tả yêu cầu phần mềm

**Sản phẩm:** Website / CMS–LMS Trung tâm Học tập cộng đồng xã Triệu Phong  
**Đơn vị triển khai:** TPT SOFTWARE  
**Mã nguồn:** https://github.com/TaarabtAdel/trungtamhoctapcongdongxatrieuphong  
**Phiên bản tài liệu:** 1.0 · Ngày: 27/11/2026  

---

## 1. Mục tiêu

Xây dựng cổng thông tin và hệ thống học tập (LMS) cho Trung tâm Học tập cộng đồng, phục vụ:

- Người dân: xem tin, lịch, văn bản, thư viện, đăng ký học, khảo sát, góp ý  
- Học viên: đăng ký tài khoản, học khóa online, theo dõi tiến độ  
- Giáo viên: quản lý lớp được phân công, điểm danh, biên soạn bài giảng  
- Quản trị / người duyệt: CMS nội dung, LMS khóa–lớp, cấu hình website  

## 2. Phạm vi chức năng

### 2.1. Website công khai

| Module | Mô tả |
|--------|--------|
| Trang chủ | Hero, tin/thông báo, khóa học, lịch tuần, thư viện, văn bản, gương học tập |
| Giới thiệu / Tổ chức / Kế hoạch / Học tập suốt đời / Liên kết | Trang nội dung |
| Tin tức & Thông báo | Danh sách + chi tiết, chỉ bài đã duyệt đăng |
| Khóa học | Danh mục, chi tiết, CTA Học ngay / Đăng ký / Link ngoài |
| Lịch | Lọc tuần/tháng/quý/khoảng ngày |
| Văn bản, Thư viện số, Gallery, Di tích, Gương học tập | CRUD công khai tương ứng |
| Form | Đăng ký học, khảo sát, góp ý (+ reCAPTCHA tùy cấu hình) |
| Auth | Đăng nhập, đăng ký HV, quên mật khẩu |

### 2.2. Quản trị (`/quan-tri`)

- CMS: tin, thông báo, trang, kế hoạch, văn bản, thư viện, lịch, gallery, di tích, gương, nhân sự  
- LMS: khóa học (delivery/access), lớp, đăng ký, điểm danh, GV, HV  
- Hộp thư: khảo sát, góp ý  
- Hệ thống: cấu hình, phân quyền, backup, người dùng  
- Duyệt tin: nháp → chờ duyệt → đã đăng / từ chối  

### 2.3. Cổng giáo viên / học viên

- GV: lớp scoped, điểm danh, bài giảng, lịch, thống kê  
- HV: khóa của tôi, học bài `/hoc/{slug}`, lịch lớp  

### 2.4. Phân quyền truy cập khóa học

| Cách vận hành | Chế độ truy cập | Ý nghĩa |
|---------------|-----------------|--------|
| Tự học online | Không cần đăng nhập / Cần đăng nhập | Không bắt buộc lớp |
| Đăng ký rồi xếp lớp | Theo lớp | Form đăng ký → admin xếp lớp |

## 3. Yêu cầu phi chức năng

- Stack: Laravel 10, PHP 8.1, MySQL 8, Docker Compose (dev)  
- UI admin: Bootstrap 4 + Select2 + TinyMCE  
- Bảo mật: HTML sanitize, role middleware, optional reCAPTCHA/SMTP  
- Đa địa bàn cấu hình được (không hardcode “xã”) qua Cấu hình website  

## 4. Tài khoản / luồng vận hành (tóm tắt)

- Đăng nhập chung `/dang-nhap` (email hoặc SĐT)  
- Admin → `/quan-tri`; Teacher → `/giao-vien`; Student → `/hoc-vien`  
- Chi tiết vận hành: `docs/huong-dan/`  

## 5. Ngoài phạm vi (nếu chưa thỏa thuận thêm)

- App mobile native  
- Thanh toán học phí online  
- Multi-tenant nhiều xã trên một instance (có thể mở rộng sau)  
