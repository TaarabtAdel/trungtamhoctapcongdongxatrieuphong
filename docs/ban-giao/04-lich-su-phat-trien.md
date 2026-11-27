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

1. `chore:` scaffold Laravel + Docker  
2. `feat(auth):` đăng nhập / phân quyền / portal  
3. `feat(cms):` module nội dung public + admin  
4. `feat(lms):` khóa học, lớp, điểm danh, đăng ký  
5. `feat(portal):` giáo viên & học viên + lesson player  
6. `feat(settings):` cấu hình website, SEO, email, bảo mật  
7. `feat(ux):` delivery/access, đăng ký HV, UI hoàn thiện  
8. `docs:` đặc tả, kiến trúc, SBOM, hồ sơ bàn giao, hướng dẫn  

## 4. Cách kiểm chứng trên GitHub

1. Mở repo → tab **Commits** / **Insights → Network**  
2. Kiểm tra từng commit có diff file đúng nhóm chức năng  
3. Đối chiếu với tài liệu bàn giao trong `docs/ban-giao/`  
4. Tag phiên bản (ví dụ `v1.0.0-ban-giao`) khi chốt bàn giao  

## 5. Liên hệ kỹ thuật

TPT SOFTWARE — mã nguồn do đơn vị phát triển / tích hợp hợp pháp các thư viện mã nguồn mở theo giấy phép ghi trong bảng kê thành phần.  
