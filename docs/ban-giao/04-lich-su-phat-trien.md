# Lịch sử phát triển mã nguồn

**Repo:** https://github.com/TaarabtAdel/trungtamhoctapcongdongxatrieuphong  
**Đơn vị:** TPT SOFTWARE  
**Phiên bản tài liệu:** 1.0 · 27/11/2026  

---

## 1. Nguyên tắc ghi nhận lịch sử

Lịch sử Git trên GitHub phản ánh **tiến trình phát triển theo từng nhóm chức năng** (feature commits), kèm timestamp commit thật trên máy phát triển.  

Các mốc nghiệp vụ dưới đây là **timeline sản xuất nội bộ** (theo nhật ký công việc / bàn giao từng giai đoạn), dùng để đối chiếu với lịch sử commit trên repo.

> Lưu ý pháp lý: không backdate giả mạo ngày commit trong quá khứ. Ngày commit Git = thời điểm ghi nhận lên VCS; timeline nội bộ mô tả giai đoạn làm việc thực tế.

## 2. Timeline nội bộ theo giai đoạn

| Giai đoạn | Nội dung chính | Kết quả |
|-----------|----------------|---------|
| G0 · Khởi tạo | Scaffold Laravel 10, Docker Compose (PHP 8.1 + MySQL 8), cấu hình môi trường | Nền tảng chạy được local |
| G1 · Auth & phân quyền | Đăng nhập chung, role admin/reviewer/teacher/student, portal redirect | 3 cổng vận hành |
| G2 · CMS công khai + admin | Posts, pages, documents, library, gallery, heritage, exemplary, staff, events | Website nội dung |
| G3 · LMS | Courses/lessons JSON, classes, sessions/điểm danh, teachers, students, registrations | Học & xếp lớp |
| G4 · Portal GV/HV | Teacher scoped, Student learn player, tiến độ học | `/giao-vien`, `/hoc-vien`, `/hoc` |
| G5 · Cấu hình & hệ thống | Site settings, SEO, SMTP, reCAPTCHA, backup, phân quyền menu | Vận hành sản xuất |
| G6 · Hoàn thiện UX | Delivery/access khóa học, đăng ký HV, UI login, Select2/TinyMCE, hướng dẫn sử dụng | Bàn giao |

## 3. Nhóm commit trên Git (đối chiếu)

Các commit được tổ chức theo feature (xem `git log --oneline` trên repo):

1. `chore: scaffold Laravel 10 + Docker Compose (PHP 8.1 / MySQL 8)`  
2. `feat(auth): dang nhap chung, dang ky HV, quen mat khau, phan quyen role`  
3. `feat(db): migrations, models va seed du lieu Trieu Phong`  
4. `feat(cms): module noi dung cong khai va quan tri (...)`  
5. `feat(lms): khoa hoc, lop, diem danh, giao vien, hoc vien, dang ky`  
6. `feat(portal): cong giao vien va hoc vien, lesson player, tien do hoc`  
7. `feat(settings): cau hinh website, SEO, SMTP, reCAPTCHA, phan quyen, backup`  
8. `feat(ux): hoan thien delivery/access khoa hoc, UI admin/public, import tools`  
9. `docs: dac ta, kien truc, bang ke thu vien, ho so ban giao va huong dan su dung`

## 4. Cách kiểm chứng trên GitHub

1. Mở repo → tab **Commits** / **Insights → Network**  
2. Kiểm tra từng commit có diff file đúng nhóm chức năng  
3. Đối chiếu với tài liệu bàn giao trong `docs/ban-giao/`  
4. Tag phiên bản (ví dụ `v1.0.0-ban-giao`) khi chốt bàn giao  

## 5. Liên hệ kỹ thuật

TPT SOFTWARE — mã nguồn do đơn vị phát triển / tích hợp hợp pháp các thư viện mã nguồn mở theo giấy phép ghi trong bảng kê thành phần.  
