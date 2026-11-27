#!/usr/bin/env python3
"""Build polished heritage JSON + cover images from Cổng TTĐT xã Triệu Phong catalog."""

from __future__ import annotations

import json
import re
import textwrap
from pathlib import Path

from PIL import Image, ImageDraw, ImageEnhance, ImageFilter, ImageFont

ROOT = Path(__file__).resolve().parents[3]
OUT_JSON = ROOT / "database/seeders/data/heritage_trieu_phong.json"
COVER_DIR = ROOT / "storage/app/public/heritage/2026/11"
PHOTO_DIR = Path("/tmp/heritage-covers")
SOURCE = "https://trieuphong.quangtri.gov.vn/vi/di-tich-lich-su"

# TT, name, location, rank_raw, decision, managed_by
RAW = [
    (1, "Chốt thép Long Quang", "Thôn Long Quang, Triệu Trạch", "Di tích quốc gia đặc biệt (nằm trong hồ sơ di tích lịch sử Thành Cổ Quảng Trị và những địa điểm lưu niệm sự kiện 81 ngày đêm năm 1972)", "Số 2383/QĐ-TTg ngày 09/12/2013", "UBND huyện"),
    (2, "Địa điểm Chốt Ngô Xá Tây", "Thôn Ngô Xá Tây, xã Triệu Trung", "Di tích quốc gia đặc biệt (nằm trong hồ sơ di tích lịch sử Thành Cổ Quảng Trị và những địa điểm lưu niệm sự kiện 81 ngày đêm năm 1972)", "Số 2383/QĐ-TTg ngày 09/12/2013", "UBND huyện"),
    (3, "Khu lưu niệm Tổng Bí thư Lê Duẩn", "Thôn Hậu Kiên, xã Triệu Thành", "Di tích quốc gia", "Số 3810/QĐ-BVHTTDL ngày 29/10/2010", "UBND tỉnh"),
    (4, "Chùa Sắc Tứ", "Thị trấn Ái Tử", "Di tích quốc gia", "2009/QĐ-BVHTT ngày 15/11/1991", "UBND huyện"),
    (5, "Các địa điểm liên quan đến dinh Chúa Nguyễn (1558–1626)", "Xã Triệu Ái, Triệu Giang, thị trấn Ái Tử", "Di tích quốc gia", "2328/QĐ-BVHTTDL ngày 20/6/2018", "UBND huyện"),
    (6, "Miếu Nghè Phường Sơn", "Thôn Phường Sơn, xã Triệu Sơn", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (7, "Địa điểm Nhà thờ Họ Lê Bá", "Thôn Lưỡng Kim, xã Triệu Phước", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (8, "Địa điểm trận chống càn ở thôn Hà La", "Thôn Hà La, xã Triệu Phước", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (9, "Địa điểm Miếu Lôi Chấn Cồn Khoai", "Thôn Tường Vân, xã Triệu An", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (10, "Địa điểm Nhà thờ Họ Đoàn", "Xã Triệu Lăng", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (11, "Địa điểm Đình làng Thôn II", "Thôn II, xã Triệu Lăng", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (12, "Địa điểm Nhà thờ Ngô Xá Đông", "Xã Triệu Trung", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (13, "Địa điểm Chùa Ngô Xá", "Thôn Ngô Xá, xã Triệu Trung", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (14, "Địa điểm Miếu Bà Vệ Nghĩa", "Thôn Vệ Nghĩa, xã Triệu Long", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (15, "Địa điểm Nhà thờ Họ Võ", "Thôn Đâu Kênh, xã Triệu Long", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (16, "Địa điểm Chợ Sãi", "Thôn Hậu Kiên, xã Triệu Thành", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (17, "Đài tưởng niệm Anh hùng Kiều Ngọc Luân", "Xã Triệu Đông", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (18, "Địa điểm Đình làng Nại Cửu", "Thôn Nại Cửu, xã Triệu Đông", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (19, "Địa điểm Quận lỵ Triệu Phong", "Thôn Nại Cửu, xã Triệu Đông", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (20, "Địa điểm Cồn Mụ Bạt", "Thôn Dương Lê Đông, xã Triệu Thuận", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (21, "Địa điểm Bãi sa Gia Độ", "Thôn Gia Độ, xã Triệu Độ", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (22, "Địa điểm Nhà thờ Họ Lê", "Thôn An Lợi, xã Triệu Độ", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (23, "Địa điểm Đình làng An Lợi", "Thôn An Lợi, xã Triệu Độ", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (24, "Địa điểm Đình làng Nhan Biều", "Thôn Nhan Biều, xã Triệu Thượng", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (25, "Địa điểm Ngõ nhà ông Phan Tường (Đền thờ Bác Hồ)", "Thôn Hà Xá, xã Triệu Ái", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (26, "Địa điểm nhà ông Nguyễn Ngọc Châu", "Thôn Đại Hào, xã Triệu Đại", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (27, "Địa điểm Nghè Thành Hoàng", "Thôn Phú Liêu, xã Triệu Tài", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (28, "Địa điểm chiến thắng Tài Lương", "Thôn Tài Lương, xã Triệu Tài", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (29, "Địa điểm Đình làng An Tiêm", "Làng An Tiêm, xã Triệu Thành", "Di tích cấp tỉnh", "Số 2187/2004/QĐ-UB ngày 16/7/2004", "UBND huyện"),
    (30, "Địa điểm ghi dấu trận chống càn Nại Cửu", "Đội 4, thôn Nại Cửu, xã Triệu Đông", "Di tích cấp tỉnh", "Số 2187/QĐ-UB ngày 16/7/2004", "UBND xã"),
    (31, "Địa điểm nhà ông Bộ Lãnh", "Thôn 8, xã Triệu Vân", "Di tích cấp tỉnh", "Số 2187/QĐ-UB ngày 16/7/2004", "UBND xã"),
    (32, "Lăng mộ cụ Võ Văn Đường", "Làng Đâu Kinh, xã Triệu Long", "Di tích cấp tỉnh", "Số 2187/QĐ-UB ngày 16/7/2004", "UBND xã"),
    (33, "Lăng mộ bà Phạm Thị Tôm (Còng)", "Làng An Mô, xã Triệu Long", "Di tích cấp tỉnh", "Số 2187/QĐ-UB ngày 16/7/2004", "UBND xã"),
    (34, "Quân cảng Cửa Việt", "Xã Triệu An, huyện Triệu Phong", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (35, "Khu đình, miếu và chợ đình làng Bích La", "Xã Triệu Đông, huyện Triệu Phong", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (36, "Chùa Xuân An", "Xã Triệu Thượng, huyện Triệu Phong", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (37, "Vụ thảm sát làng Bích La Đông năm 1948", "Thôn Bích La Đông, xã Triệu Đông", "Di tích cấp tỉnh", "Số 2435/QĐ-UBND ngày 16/12/2010", "UBND xã"),
    (38, "Địa điểm lưu niệm căn cứ Chợ Cạn", "Xã Triệu Sơn", "Di tích cấp tỉnh", "2550/QĐ-UBND ngày 20/11/2014", "UBND xã"),
    (39, "Địa điểm Lùm Đình", "Thôn Linh Yên, xã Triệu Trạch", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (40, "Địa điểm trường cấp I, II Triệu Giang", "Xã Triệu Giang", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (41, "Nhà lưu niệm Trần Hữu Dực", "Thôn Dương Lệ Đông, Triệu Thuận", "Di tích cấp tỉnh", "2630/QĐ-UBND ngày 27/11/2015", "UBND xã"),
    (42, "Địa điểm Cồn Giàng Bích La (Tháp Chăm Bích La)", "Thôn Bích La Trung, xã Triệu Đông", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (43, "Địa điểm Cồn Giàng Trà Liên (Tháp Chăm Trà Liên)", "Thôn Trà Liên, xã Triệu Giang", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (44, "Địa điểm Cồn Giàng Ngô Xá Tây (Tháp Chăm Ngô Xá)", "Thôn Ngô Xá Tây, xã Triệu Trung", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (45, "Miếu Trảo Trảo Phu Nhân", "Thôn Ái Tử, xã Triệu Ái", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (46, "Địa điểm nhà bà Nguyễn Thị Gái (Nhà ông Nguyễn Đình Đăng)", "Thôn Lưỡng Kim, xã Triệu Phước", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (47, "Địa điểm Cồn Muồng", "Thôn Lưỡng Kim, xã Triệu Phước", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (48, "Địa điểm bến đò Dương Xuân", "Xã Triệu Phước", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (49, "Địa điểm bãi cát thôn 8", "Thôn 8, Triệu Vân", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (50, "Địa điểm động Ông Do", "Thôn 8, Triệu Vân", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (51, "Địa điểm trường cấp I, II Triệu Vân", "Thôn 8, Triệu Vân", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (52, "Đồi cát thôn 9", "Thôn 9, xã Triệu Vân", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (53, "Địa điểm Chợ Hà Tây", "Thôn Hà Tây, xã Triệu An", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (54, "Địa điểm đồng muối Tường Vân", "Thôn Tường Vân, xã Triệu An", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (55, "Địa điểm Động Mở", "Thôn Tường Vân, xã Triệu An", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (56, "Địa điểm bãi cát thôn 3", "Thôn 3, xã Triệu Lăng", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (57, "Địa điểm khu chợ Định Cư", "Thôn 1, xã Triệu Lăng", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (58, "Địa điểm Cồn Hàng", "Thôn Văn Phong, xã Triệu Sơn", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (59, "Địa điểm Rú Bời Lời", "Thôn Hà My, xã Triệu Hòa", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (60, "Địa điểm nhà ông Nguyễn Sơ và Lê Táo (Nhà ông Lê Táo)", "Thôn Mỹ Lộc, xã Triệu Hòa", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (61, "Địa điểm nhà ông Lương Khoan", "Xã Triệu Trung", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (62, "Địa điểm đàn Âm Hồn", "Thôn Đạo Đầu", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (63, "Địa điểm nhà ông Lê Quang Sở (Nhà ông Nguyễn Sỏ)", "Thôn Vệ Nghĩa, xã Triệu Long", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (64, "Địa điểm trận chống càn Hà Lộ", "Thôn Phương Ngạn, xã Triệu Long", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (65, "Địa điểm xóm ngoài Bích La Nam", "Thôn Bích La Nam, xã Triệu Đông", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (66, "Cồn Giàng Dương Lệ (Khu đền tháp Chăm Dương Lệ)", "Xã Triệu Thuận", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (67, "Địa điểm ngã ba đi Hà Xá", "Xã Triệu Ái", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (68, "Địa điểm nhà ông Lê Kiếm", "Thôn Xuân An, xã Triệu Thượng", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (69, "Địa điểm Chợ Phong An", "Thôn Hiệp Khế, xã Triệu Ái", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (70, "Sân bay Ái Tử", "Thị trấn Ái Tử", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (71, "Khu chợ Thuận và Thành Thuận Châu", "Xã Triệu Đại và xã Triệu Long", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND huyện"),
    (72, "Địa điểm Bến đò Phú Liêu", "Thôn Phú Liêu, xã Triệu Tài", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (73, "Địa điểm vườn nhà ông Nguyễn Huấn", "Thôn Phú Liêu, xã Triệu Tài", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (74, "Địa điểm phía Đông làng An Hưng", "Thôn An Hưng, xã Triệu Tài", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (75, "Khu mả Chiềng An Hưng", "Thôn An Hưng, xã Triệu Tài", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (76, "Địa điểm nhà ông Lê Quang Xuân", "Thôn Duy Hòa, xã Triệu Hòa", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (77, "Đền thờ và Lăng mộ kỳ vỹ Quận công Nguyễn Văn Tường", "Thôn An Cư, xã Triệu Phước", "Di tích cấp tỉnh", "Số 499/QĐ-UBND ngày 20/3/2017", "UBND xã"),
    (78, "Di tích đồi cây gõ", "Xã Triệu Ái", "Di tích cấp tỉnh", "Số 707/QĐ-UB ngày 12/7/1996", "UBND xã"),
    (79, "Địa điểm lưu niệm sự kiện chống càn của Tiểu đoàn 814 tháng 6–1968", "Xã Triệu Vân", "Di tích cấp tỉnh", "Số 1737/QĐ-UBND ngày 27/6/2017", "UBND xã"),
    (80, "Địa điểm Chùa Cộ", "Thôn Phước Lễ, xã Triệu Phước", "Di tích cấp tỉnh", "1430/QĐ-UBND ngày 27/6/2018", "UBND xã"),
]

PHOTO_MAP = {
    1: "tuong-niem.jpg",
    2: "thanh-co.jpg",
    3: "le-duan.jpg",
    4: "chua-sac-tu.jpg",
    5: "thanh-co.jpg",
    17: "tuong-niem.jpg",
    34: "thanh-co.jpg",
    35: "chua-sac-tu.jpg",
    37: "tuong-niem.jpg",
    70: "thanh-co.jpg",
    77: "tuong-niem.jpg",
}

ENRICHED = {
    1: {
        "kind": "Lịch sử",
        "summary": "Địa điểm lưu niệm thuộc di tích quốc gia đặc biệt Thành cổ Quảng Trị và sự kiện 81 ngày đêm năm 1972 — “lá chắn thép” phía đông Thành cổ.",
        "article": [
            "Chốt thép Long Quang (thôn Long Quang, Triệu Trạch) là một trong các điểm di tích thành phần thuộc di tích lịch sử quốc gia đặc biệt “Thành cổ Quảng Trị và những địa điểm lưu niệm sự kiện 81 ngày đêm năm 1972”, được Thủ tướng Chính phủ xếp hạng theo Quyết định số 2383/QĐ-TTg ngày 09/12/2013.",
            "Trong giai đoạn 1972–1975, chốt nằm ở vị trí tiền tiêu bảo vệ vòng ngoài phía đông Thành cổ; nơi bộ đội chủ lực phối hợp bộ đội địa phương tạo thành “lá chắn thép”, chặn bước tiến của địch. Đây là địa chỉ đỏ để tri ân liệt sĩ và giáo dục truyền thống cách mạng cho thế hệ trẻ.",
            "Công trình tưởng niệm đã được địa phương và các đoàn cựu chiến binh nhiều lần tu bổ (tượng đài, cổng, tường rào, cảnh quan). Khi đến thăm, cần giữ gìn không gian trang nghiêm, tuân thủ hướng dẫn của ban quản lý.",
        ],
    },
    2: {
        "kind": "Lịch sử",
        "summary": "Điểm chốt chiến đấu thuộc hồ sơ di tích quốc gia đặc biệt Thành cổ Quảng Trị – sự kiện 81 ngày đêm năm 1972.",
        "article": [
            "Địa điểm Chốt Ngô Xá Tây (thôn Ngô Xá Tây, xã Triệu Trung) nằm trong hồ sơ di tích lịch sử quốc gia đặc biệt Thành cổ Quảng Trị và những địa điểm lưu niệm sự kiện 81 ngày đêm năm 1972 (Quyết định số 2383/QĐ-TTg ngày 09/12/2013).",
            "Cùng với Chốt thép Long Quang và các điểm thành phần khác, đây là nơi ghi dấu trận địa, tinh thần chiến đấu và hy sinh của bộ đội ta trong cuộc kháng chiến chống Mỹ cứu nước trên địa bàn Triệu Phong – Quảng Trị.",
            "Người học có thể kết hợp tìm hiểu lịch sử Thành cổ, bản đồ chiến sự và các chuyến thực địa do Trung tâm HTCĐ hoặc nhà trường tổ chức (khi điều kiện cho phép).",
        ],
    },
    3: {
        "kind": "Lịch sử",
        "summary": "Nơi gắn với tuổi thơ và cuộc đời hoạt động cách mạng của Tổng Bí thư Lê Duẩn; di tích quốc gia từ năm 2010.",
        "article": [
            "Khu lưu niệm Tổng Bí thư Lê Duẩn tại thôn Hậu Kiên, xã Triệu Thành được Bộ VHTTDL xếp hạng di tích quốc gia theo Quyết định số 3810/QĐ-BVHTTDL ngày 29/10/2010, do UBND tỉnh quản lý.",
            "Khu di tích gồm các hạng mục nhà lưu niệm, nhà trưng bày – tưởng niệm, khu đón tiếp và cảnh quan; lưu giữ kỷ vật, tư liệu gắn với cuộc đời và sự nghiệp của lãnh tụ. Đây là điểm đến giáo dục lịch sử Đảng và truyền thống quê hương Quảng Trị.",
            "Học sinh, đoàn viên có thể tham quan theo lịch mở cửa của ban quản lý; chuẩn bị trước tiểu sử ngắn, câu hỏi tìm hiểu và ghi chép sau chuyến đi.",
        ],
    },
    4: {
        "kind": "Kiến trúc nghệ thuật",
        "summary": "Tổ đình Sắc tứ Tịnh Quang — ngôi chùa cổ danh tiếng xứ Đàng Trong, di tích quốc gia từ năm 1991.",
        "article": [
            "Chùa Sắc Tứ (Sắc tứ Tịnh Quang) tại thị trấn Ái Tử do Hòa thượng Tu Pháp khởi lập năm 1739 (đời Lê Ý Tông). Chúa Nguyễn Phúc Khoát từng ngự bút ban biển “Sắc tứ Tịnh Quang Tự”; từ đó chùa mang tên sắc tứ. Năm 1991, Bộ VHTT xếp hạng di tích quốc gia theo Quyết định số 2009/QĐ-BVHTT ngày 15/11/1991.",
            "Kiến trúc truyền thống mái chồng diêm, cảnh quan hồ sen trước cổng, tượng Phật đồng lớn và bộ tượng khỉ đá mang ý nghĩa răn dạy “nói – nghe – nhìn” chân chính. Chùa là trung tâm Phật giáo và điểm du lịch tâm linh tiêu biểu của Quảng Trị.",
            "Khi tham quan: ăn mặc lịch sự, giữ yên tĩnh trong chính điện; có thể tìm hiểu thêm qua các lễ hội giỗ Tổ đình và hoạt động văn hóa Phật giáo trên địa bàn.",
        ],
    },
    5: {
        "kind": "Lịch sử",
        "summary": "Cụm di tích quốc gia gắn với hành trình Chúa Nguyễn Hoàng vào Nam và dinh phủ thời 1558–1626 trên đất Triệu Phong.",
        "article": [
            "Các địa điểm liên quan đến dinh Chúa Nguyễn (1558–1626) phân bố tại xã Triệu Ái, Triệu Giang và thị trấn Ái Tử; được xếp hạng di tích quốc gia theo Quyết định số 2328/QĐ-BVHTTDL ngày 20/6/2018.",
            "Đây là dấu tích lịch sử – khảo cổ quan trọng về buổi đầu mở mang Đàng Trong, gắn với quá trình định cư, lập dinh và đời sống văn hóa – tín ngưỡng của cộng đồng ven sông Thạch Hãn.",
            "Nên đối chiếu bản đồ địa danh cổ – hiện đại và kết hợp tìm hiểu Miếu Trảo Trảo Phu Nhân cùng các điểm thờ tự liên quan trên cùng địa bàn.",
        ],
    },
    34: {
        "kind": "Lịch sử",
        "summary": "Cảng biển chiến lược cửa sông Thạch Hãn – Cửa Việt trong kháng chiến chống Mỹ; di tích cấp tỉnh.",
        "article": [
            "Quân cảng Cửa Việt (xã Triệu An) được công nhận di tích cấp tỉnh theo Quyết định số 707/QĐ-UB ngày 12/7/1996. Trong chiến tranh, Cửa Việt là cửa ngõ tiếp nhận vũ khí, hàng hóa và là mục tiêu trọng điểm của các trận đánh lớn.",
            "Ngày nay di tích gắn với ký ức chiến tranh và cảnh quan cửa biển; là điểm tìm hiểu lịch sử quân sự – logistics của chiến trường Trị – Thiên.",
        ],
    },
    35: {
        "kind": "Kiến trúc nghệ thuật",
        "summary": "Quần thể đình – miếu – chợ đình làng Bích La, trung tâm văn hóa cộng đồng truyền thống.",
        "article": [
            "Khu đình, miếu và chợ đình làng Bích La (xã Triệu Đông) được xếp hạng di tích cấp tỉnh theo Quyết định số 707/QĐ-UB ngày 12/7/1996. Quần thể phản ánh đời sống tín ngưỡng làng xã và hoạt động chợ phiên gắn với sinh kế nông thôn đồng bằng.",
            "Có thể kết hợp tìm hiểu sự kiện thảm sát làng Bích La Đông năm 1948 (di tích riêng) để thấy chiều sâu lịch sử cách mạng của vùng đất này.",
        ],
    },
    37: {
        "kind": "Lịch sử",
        "summary": "Địa điểm ghi dấu vụ thảm sát dân thường làng Bích La Đông năm 1948 — di tích cấp tỉnh.",
        "article": [
            "Vụ thảm sát làng Bích La Đông năm 1948 tại thôn Bích La Đông, xã Triệu Đông được công nhận di tích cấp tỉnh theo Quyết định số 2435/QĐ-UBND ngày 16/12/2010.",
            "Đây là nơi tưởng niệm đồng bào đã hy sinh; bài học về tội ác chiến tranh và tinh thần bất khuất của nhân dân Triệu Phong trong kháng chiến chống Pháp.",
            "Tham quan trong không khí trang nghiêm; ưu tiên hoạt động tưởng niệm, nghe kể chuyện lịch sử địa phương.",
        ],
    },
    70: {
        "kind": "Lịch sử",
        "summary": "Sân bay quân sự Ái Tử thời chiến — điểm ghi dấu lịch sử hàng không – quân sự trên đất Triệu Phong.",
        "article": [
            "Sân bay Ái Tử (thị trấn Ái Tử) được xếp hạng di tích cấp tỉnh theo Quyết định số 707/QĐ-UB ngày 12/7/1996. Trong kháng chiến chống Mỹ, sân bay là căn cứ quan trọng của phía đối phương và là mục tiêu của nhiều trận đánh.",
            "Di tích giúp học sinh hình dung hệ thống căn cứ quân sự trên địa bàn và biến đổi cảnh quan sau chiến tranh.",
        ],
    },
    77: {
        "kind": "Lịch sử",
        "summary": "Đền thờ và lăng mộ Quận công Nguyễn Văn Tường — danh nhân lịch sử gắn với vùng đất Triệu Phước.",
        "article": [
            "Đền thờ và Lăng mộ kỳ vỹ Quận công Nguyễn Văn Tường tại thôn An Cư, xã Triệu Phước được công nhận di tích cấp tỉnh theo Quyết định số 499/QĐ-UBND ngày 20/3/2017.",
            "Đây là không gian thờ tự – tưởng niệm danh nhân, phản ánh truyền thống tôn sư trọng đạo và lịch sử dòng họ trên địa bàn Triệu Phong.",
        ],
    },
}


def slugify(text: str) -> str:
    table = str.maketrans(
        "áàảãạăắằẳẵặâấầẩẫậéèẻẽẹêếềểễệíìỉĩịóòỏõọôốồổỗộơớờởỡợúùủũụưứừửữựýỳỷỹỵđ"
        "ÁÀẢÃẠĂẮẰẲẴẶÂẤẦẨẪẬÉÈẺẼẸÊẾỀỂỄỆÍÌỈĨỊÓÒỎÕỌÔỐỒỔỖỘƠỚỜỞỠỢÚÙỦŨỤƯỨỪỬỮỰÝỲỶỸỴĐ",
        "aaaaaaaaaaaaaaaaaeeeeeeeeeeeiiiiiooooooooooooooooouuuuuuuuuuuyyyyyd"
        "AAAAAAAAAAAAAAAAAEEEEEEEEEEEIIIIIOOOOOOOOOOOOOOOOOUUUUUUUUUUUYYYYYD",
    )
    s = text.translate(table).lower()
    s = re.sub(r"[^a-z0-9]+", "-", s).strip("-")
    return s[:70] or "di-tich"


def normalize_rank(raw: str) -> str:
    low = raw.lower()
    if "đặc biệt" in low:
        return "Quốc gia đặc biệt"
    if "quốc gia" in low:
        return "Quốc gia"
    return "Cấp tỉnh"


def infer_kind(name: str, rank: str) -> str:
    n = name.lower()
    if any(k in n for k in ["tháp chăm", "cồn giàng", "bãi sa", "khảo cổ"]):
        return "Khảo cổ"
    if any(k in n for k in ["chùa", "đình", "miếu", "nghè", "nhà thờ họ", "lăng mộ", "đền thờ"]):
        if "chùa" in n or "đình" in n or "miếu" in n or "nghè" in n:
            return "Kiến trúc nghệ thuật"
        return "Lịch sử"
    if any(k in n for k in ["chốt", "trận", "thảm sát", "sân bay", "quân cảng", "chống càn", "chiến thắng", "căn cứ", "tiểu đoàn"]):
        return "Lịch sử"
    if "lưu niệm" in n or "đài tưởng" in n:
        return "Lịch sử"
    if rank == "Quốc gia đặc biệt":
        return "Lịch sử"
    return "Lịch sử"


def tips_for(kind: str) -> list[str]:
    base = [
        "Đọc tóm tắt và quyết định xếp hạng trước khi đến thực địa.",
        "Giữ gìn cảnh quan, không khắc vẽ hay di chuyển hiện vật.",
        "Liên hệ Trung tâm HTCĐ hoặc UBND xã khi tổ chức đoàn đông người.",
    ]
    if kind == "Kiến trúc nghệ thuật":
        base.insert(1, "Ăn mặc lịch sự, giữ yên tĩnh tại không gian thờ tự.")
    if kind == "Lịch sử":
        base.insert(1, "Tôn trọng không gian tưởng niệm; chuẩn bị sổ ghi hoặc máy ảnh (nếu được phép).")
    return base


def default_article(name: str, location: str, rank: str, kind: str, decision: str, managed_by: str) -> list[str]:
    return [
        f"{name} nằm tại {location}, được công nhận {rank.lower()} theo {decision}. Đây là di tích thuộc loại hình {kind} trên địa bàn huyện Triệu Phong (nay thuộc địa bàn quản lý theo đơn vị hành chính hiện hành).",
        f"Theo danh mục công bố trên Cổng thông tin điện tử xã Triệu Phong (tính đến tháng 7/2018), di tích do {managed_by} phối hợp quản lý, bảo vệ và phát huy giá trị. Việc tìm hiểu giúp người dân, học sinh nắm rõ hơn lịch sử – văn hóa quê hương.",
        "Trung tâm Học tập cộng đồng xem đây là điểm học tập ngoại khóa: có thể kết hợp tham quan thực tế (khi an toàn), xem tư liệu ảnh – video tại Thư viện số, hoặc tham gia chuyên đề trong Lịch hoạt động.",
        "Thông tin giới thiệu phục vụ học tập cộng đồng; hiện trạng và lịch mở cửa có thể thay đổi theo quy định bảo tồn.",
    ]


def default_summary(name: str, location: str, rank: str, kind: str) -> str:
    return f"Di tích {kind.lower()} xếp hạng {rank.lower()} tại {location} — một trong 80 di tích được công nhận trên địa bàn huyện Triệu Phong."


def font(size: int) -> ImageFont.FreeTypeFont | ImageFont.ImageFont:
    for path in (
        "/System/Library/Fonts/Supplemental/Arial Unicode.ttf",
        "/System/Library/Fonts/Supplemental/Arial.ttf",
        "/Library/Fonts/Arial Unicode.ttf",
        "/System/Library/Fonts/Helvetica.ttc",
    ):
        p = Path(path)
        if p.exists():
            try:
                return ImageFont.truetype(str(p), size=size)
            except Exception:
                continue
    return ImageFont.load_default()


def kind_palette(kind: str) -> tuple[tuple[int, int, int], tuple[int, int, int]]:
    return {
        "Lịch sử": ((28, 58, 48), (90, 120, 70)),
        "Kiến trúc nghệ thuật": ((62, 42, 28), (160, 110, 60)),
        "Khảo cổ": ((45, 45, 55), (110, 100, 80)),
        "Danh thắng": ((25, 55, 70), (70, 130, 120)),
    }.get(kind, ((35, 50, 45), (90, 110, 90)))


def make_cover(path: Path, name: str, rank: str, kind: str, location: str, photo: Path | None) -> None:
    W, H = 1200, 800
    if photo and photo.exists():
        img = Image.open(photo).convert("RGB")
        # cover crop
        ratio = max(W / img.width, H / img.height)
        nw, nh = int(img.width * ratio), int(img.height * ratio)
        img = img.resize((nw, nh), Image.Resampling.LANCZOS)
        left, top = (nw - W) // 2, (nh - H) // 2
        img = img.crop((left, top, left + W, top + H))
        img = ImageEnhance.Brightness(img).enhance(0.72)
        img = ImageEnhance.Contrast(img).enhance(1.05)
    else:
        c1, c2 = kind_palette(kind)
        img = Image.new("RGB", (W, H), c1)
        draw0 = ImageDraw.Draw(img)
        for y in range(H):
            t = y / H
            r = int(c1[0] * (1 - t) + c2[0] * t)
            g = int(c1[1] * (1 - t) + c2[1] * t)
            b = int(c1[2] * (1 - t) + c2[2] * t)
            draw0.line([(0, y), (W, y)], fill=(r, g, b))
        # soft grain
        noise = Image.effect_noise((W, H), 18).convert("L")
        img = Image.blend(img, Image.merge("RGB", (noise, noise, noise)), 0.08)

    overlay = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    od = ImageDraw.Draw(overlay)
    od.rectangle((0, int(H * 0.48), W, H), fill=(12, 22, 18, 175))
    od.rectangle((0, 0, 10, H), fill=(196, 154, 74, 220))
    img = Image.alpha_composite(img.convert("RGBA"), overlay).convert("RGB")
    draw = ImageDraw.Draw(img)

    badge = rank
    bw = max(180, int(draw.textlength(badge, font=font(22)) + 36))
    draw.rounded_rectangle((40, 40, 40 + bw, 84), radius=6, fill=(196, 154, 74))
    draw.text((58, 50), badge, fill=(28, 28, 24), font=font(22))

    title_font = font(44)
    lines = textwrap.wrap(name, width=28)[:3]
    y = 520
    for line in lines:
        draw.text((48, y), line, fill=(255, 252, 245), font=title_font)
        y += 54
    meta = f"{kind}  ·  {location}"
    draw.text((48, min(y + 8, 730)), textwrap.shorten(meta, width=70, placeholder="…"), fill=(220, 230, 210), font=font(24))

    img.save(path, "JPEG", quality=88, optimize=True)


def build() -> None:
    COVER_DIR.mkdir(parents=True, exist_ok=True)
    rows = []
    for tt, name, location, rank_raw, decision, managed_by in RAW:
        rank = normalize_rank(rank_raw)
        enriched = ENRICHED.get(tt, {})
        kind = enriched.get("kind") or infer_kind(name, rank)
        summary = enriched.get("summary") or default_summary(name, location, rank, kind)
        article = enriched.get("article") or default_article(name, location, rank, kind, decision, managed_by)
        code = f"tp-{tt:03d}"
        slug = slugify(name)
        cover_rel = f"heritage/2026/11/{code}-{slug}.jpg"
        photo_name = PHOTO_MAP.get(tt)
        photo = PHOTO_DIR / photo_name if photo_name else None
        make_cover(COVER_DIR / f"{code}-{slug}.jpg", name, rank, kind, location, photo)
        note = None
        if "đặc biệt" in rank_raw.lower() and "(" in rank_raw:
            note = rank_raw
        rows.append(
            {
                "code": code,
                "name": name,
                "location": location,
                "rank": rank,
                "kind": kind,
                "decision": decision,
                "managed_by": managed_by,
                "sort_order": tt,
                "cover_image": cover_rel,
                "summary": summary,
                "note": note,
                "article": article,
                "visit_tips": tips_for(kind),
                "source": SOURCE,
            }
        )

    OUT_JSON.write_text(json.dumps(rows, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    print(f"Wrote {len(rows)} sites → {OUT_JSON}")
    print(f"Covers → {COVER_DIR}")


if __name__ == "__main__":
    build()
