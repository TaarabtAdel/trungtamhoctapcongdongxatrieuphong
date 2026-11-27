#!/usr/bin/env python3
"""Fetch news + images from trieuphong.quangtri.gov.vn and build labeled placeholders."""

from __future__ import annotations

import html as html_lib
import json
import re
import ssl
import unicodedata
import urllib.parse
import urllib.request
from datetime import datetime
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont

SSL_CTX = ssl._create_unverified_context()

ROOT = Path(__file__).resolve().parents[3]
OUT_JSON = ROOT / "database/seeders/data/posts_trieu_phong.json"
STORAGE = ROOT / "storage/app/public"
PUBLIC_IMAGES = ROOT / "public/images"
BASE = "https://trieuphong.quangtri.gov.vn"
UA = "Mozilla/5.0 (compatible; TTHTCD-Seeder/1.0; +local-dev)"

# Upload targets shown as overlay text (display CSS → recommended upload)
PLACEHOLDERS = [
    ("placeholders/hero-1920x900.jpg", 1920, 900, "HERO trang chủ", "1920×900", "#1c5236"),
    ("placeholders/post-featured-1200x800.jpg", 1200, 800, "Tin nổi bật", "1200×800", "#245c3d"),
    ("placeholders/post-card-800x600.jpg", 800, 600, "Ảnh tin (thẻ)", "800×600", "#2f6b48"),
    ("placeholders/course-cover-800x450.jpg", 800, 450, "Cover khóa học", "800×450", "#1a4730"),
    ("placeholders/gallery-800x600.jpg", 800, 600, "Thư viện ảnh", "800×600", "#3a5a40"),
    ("placeholders/gallery-lg-1200x800.jpg", 1200, 800, "Ảnh lớn gallery", "1200×800", "#2d4a34"),
    ("placeholders/avatar-400x400.jpg", 400, 400, "Avatar gương", "400×400", "#4a6741"),
    ("placeholders/heritage-1200x800.jpg", 1200, 800, "Di tích / LSĐP", "1200×800", "#5c4a32"),
]


def fetch(url: str) -> str:
    req = urllib.request.Request(url, headers={"User-Agent": UA, "Accept-Language": "vi"})
    with urllib.request.urlopen(req, timeout=45, context=SSL_CTX) as res:
        return res.read().decode("utf-8", errors="ignore")


def download(url: str, dest: Path) -> bool:
    dest.parent.mkdir(parents=True, exist_ok=True)
    parts = urllib.parse.urlsplit(url)
    url = urllib.parse.urlunsplit(
        (parts.scheme, parts.netloc, parts.path, urllib.parse.quote(parts.query, safe="=&%"), parts.fragment)
    )
    req = urllib.request.Request(url, headers={"User-Agent": UA})
    try:
        with urllib.request.urlopen(req, timeout=60, context=SSL_CTX) as res:
            data = res.read()
        if len(data) < 800:
            return False
        dest.write_bytes(data)
        return True
    except Exception as exc:  # noqa: BLE001
        print(f"  ! download fail {url}: {exc}")
        return False


def slugify(text: str) -> str:
    text = unicodedata.normalize("NFD", text)
    text = "".join(c for c in text if unicodedata.category(c) != "Mn")
    text = text.lower()
    text = re.sub(r"[^a-z0-9]+", "-", text).strip("-")
    return text[:80] or "tin"


def strip_tags(raw: str) -> str:
    raw = re.sub(r"(?is)<script[^>]*>.*?</script>", "", raw)
    raw = re.sub(r"(?is)<style[^>]*>.*?</style>", "", raw)
    raw = re.sub(r"(?i)<br\s*/?>", "\n", raw)
    raw = re.sub(r"(?i)</p>", "\n\n", raw)
    raw = re.sub(r"<[^>]+>", "", raw)
    raw = html_lib.unescape(raw)
    raw = re.sub(r"[ \t]+\n", "\n", raw)
    raw = re.sub(r"\n{3,}", "\n\n", raw)
    return raw.strip()


def paragraphs_to_html(text: str) -> str:
    parts = [p.strip() for p in re.split(r"\n\s*\n", text) if p.strip()]
    return "".join(f"<p>{html_lib.escape(p)}</p>" for p in parts[:12])


def meta(html: str, prop: str) -> str | None:
    m = re.search(
        rf'<meta[^>]+(?:property|name)=["\']{re.escape(prop)}["\'][^>]+content=["\']([^"\']+)["\']',
        html,
        re.I,
    )
    if not m:
        m = re.search(
            rf'<meta[^>]+content=["\']([^"\']+)["\'][^>]+(?:property|name)=["\']{re.escape(prop)}["\']',
            html,
            re.I,
        )
    return html_lib.unescape(m.group(1)).strip() if m else None


def parse_article(url: str, html: str) -> dict | None:
    title = meta(html, "og:title") or meta(html, "DC.Title")
    if not title:
        m = re.search(r'<h1[^>]*class="[^"]*title[^"]*"[^>]*>(.*?)</h1>', html, re.I | re.S)
        title = strip_tags(m.group(1)) if m else None
    if not title or len(title) < 12:
        return None

    summary = meta(html, "og:description") or ""
    category = meta(html, "DC.Subject") or "Tin tức"
    image = meta(html, "og:image") or ""
    if image and image.endswith("imagename="):
        image = ""
    if image and image.startswith("/"):
        image = urllib.parse.urljoin(BASE, image)

    date_s = None
    m = re.search(r'<i class="fa fa-clock-o"[^>]*></i>\s*(\d{2}/\d{2}/\d{4})', html)
    if m:
        date_s = datetime.strptime(m.group(1), "%d/%m/%Y").date().isoformat()

    body = ""
    m = re.search(r'id="news-bodyhtml"[^>]*>(.*?)</div>\s*</div>\s*</div>\s*<div class="news_column', html, re.I | re.S)
    if not m:
        m = re.search(r'id="news-bodyhtml"[^>]*>(.*?)</div>', html, re.I | re.S)
    if m:
        body = paragraphs_to_html(strip_tags(m.group(1)))
    if not body and summary:
        body = f"<p>{html_lib.escape(summary)}</p>"

    if not summary and body:
        summary = strip_tags(body)[:220]

    art_id = url.rstrip("/").split("/")[-1]
    return {
        "source_url": url,
        "article_id": art_id,
        "title": title,
        "summary": summary[:320],
        "category": category,
        "published_date": date_s or datetime.now().date().isoformat(),
        "image_url": image,
        "content": body,
        "author": "Cổng TTĐT xã Triệu Phong",
    }


def collect_article_urls(home_html: str) -> list[str]:
    ids = []
    seen = set()
    for m in re.finditer(r"/chi-tiet-tin/-/view-article/1/(\d+)/(\d+)", home_html):
        key = (m.group(1), m.group(2))
        if key in seen:
            continue
        seen.add(key)
        ids.append(f"{BASE}/chi-tiet-tin/-/view-article/1/{key[0]}/{key[1]}")
    return ids


def make_placeholder(path: Path, w: int, h: int, label: str, size: str, color: str) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    img = Image.new("RGB", (w, h), color)
    draw = ImageDraw.Draw(img)
    # subtle grid
    for x in range(0, w, 80):
        draw.line([(x, 0), (x, h)], fill="#ffffff18", width=1)
    for y in range(0, h, 80):
        draw.line([(0, y), (w, y)], fill="#ffffff18", width=1)
    try:
        font_lg = ImageFont.truetype("/System/Library/Fonts/Supplemental/Arial Bold.ttf", max(28, w // 28))
        font_sm = ImageFont.truetype("/System/Library/Fonts/Supplemental/Arial.ttf", max(20, w // 40))
    except OSError:
        font_lg = ImageFont.load_default()
        font_sm = font_lg
    text1 = label
    text2 = size
    # center text
    bbox1 = draw.textbbox((0, 0), text1, font=font_lg)
    bbox2 = draw.textbbox((0, 0), text2, font=font_sm)
    x1 = (w - (bbox1[2] - bbox1[0])) // 2
    y1 = h // 2 - 40
    x2 = (w - (bbox2[2] - bbox2[0])) // 2
    y2 = h // 2 + 20
    # dark plate
    pad = 24
    plate = [
        min(x1, x2) - pad,
        y1 - pad,
        max(x1 + (bbox1[2] - bbox1[0]), x2 + (bbox2[2] - bbox2[0])) + pad,
        y2 + (bbox2[3] - bbox2[1]) + pad,
    ]
    draw.rounded_rectangle(plate, radius=16, fill="#0e2e1fcc")
    draw.text((x1, y1), text1, fill="#fbf8f1", font=font_lg)
    draw.text((x2, y2), text2, fill="#e8b23f", font=font_sm)
    img.save(path, "JPEG", quality=88, optimize=True)


def main() -> None:
    print("→ placeholders…")
    for rel, w, h, label, size, color in PLACEHOLDERS:
        make_placeholder(STORAGE / rel, w, h, label, size, color)
        print(f"  {rel} ({w}x{h})")

    # also mirror hero into public/images for static hero bg
    hero_src = STORAGE / "placeholders/hero-1920x900.jpg"
    PUBLIC_IMAGES.mkdir(parents=True, exist_ok=True)
    (PUBLIC_IMAGES / "hero-size.jpg").write_bytes(hero_src.read_bytes())

    print("→ scrape homepage…")
    home = fetch(f"{BASE}/vi/")
    urls = collect_article_urls(home)[:12]
    print(f"  {len(urls)} articles")

    posts = []
    posts_dir = STORAGE / "posts"
    posts_dir.mkdir(parents=True, exist_ok=True)

    for i, url in enumerate(urls):
        print(f"→ [{i+1}/{len(urls)}] {url}")
        try:
            html = fetch(url)
        except Exception as exc:  # noqa: BLE001
            print(f"  ! fetch fail: {exc}")
            continue
        art = parse_article(url, html)
        if not art:
            print("  ! parse fail")
            continue

        slug = slugify(art["title"])
        image_path = None
        if art["image_url"]:
            ext = ".jpg"
            dest = posts_dir / f"{slug}{ext}"
            if download(art["image_url"], dest):
                image_path = f"posts/{slug}{ext}"
                print(f"  img → {image_path}")
        if not image_path:
            # fallback labeled placeholder
            image_path = "placeholders/post-card-800x600.jpg"

        kind = "tin-tuc"
        posts.append(
            {
                "slug": slug,
                "kind": kind,
                "category": art["category"],
                "featured": i < 3,
                "title": art["title"],
                "summary": art["summary"],
                "content": art["content"]
                + f'<p><em>Nguồn: <a href="{art["source_url"]}" target="_blank" rel="noopener">Cổng TTĐT xã Triệu Phong</a></em></p>',
                "image": image_path,
                "published_date": art["published_date"],
                "author": art["author"],
                "status": "da-dang",
                "views": 100 + (12 - i) * 37,
                "source_url": art["source_url"],
            }
        )

    OUT_JSON.parent.mkdir(parents=True, exist_ok=True)
    OUT_JSON.write_text(json.dumps(posts, ensure_ascii=False, indent=2), encoding="utf-8")
    print(f"✓ wrote {len(posts)} posts → {OUT_JSON.relative_to(ROOT)}")

    # size guide markdown for admin reference
    guide = ROOT / "database/seeders/data/IMAGE_SIZES.md"
    guide.write_text(
        "\n".join(
            [
                "# Gợi ý kích thước ảnh upload",
                "",
                "| Mục | File placeholder | Size khuyến nghị | CSS hiển thị |",
                "|-----|------------------|------------------|--------------|",
                "| Hero trang chủ | `placeholders/hero-1920x900.jpg` | **1920×900** | `.home-hero` full-bleed |",
                "| Tin nổi bật | `placeholders/post-featured-1200x800.jpg` | **1200×800** | `.featured-news` min-height 280px |",
                "| Ảnh tin / thẻ ngang | `placeholders/post-card-800x600.jpg` | **800×600** | `.post-card-h__img` 7×5.5rem |",
                "| Cover khóa học | `placeholders/course-cover-800x450.jpg` | **800×450** | `.course-card__cover` height 9rem |",
                "| Gallery thường | `placeholders/gallery-800x600.jpg` | **800×600** | `.gallery-tile` |",
                "| Gallery lớn | `placeholders/gallery-lg-1200x800.jpg` | **1200×800** | `.gallery-tile--lg` |",
                "| Avatar gương HT | `placeholders/avatar-400x400.jpg` | **400×400** | vuông |",
                "| Di tích / LSĐP | `placeholders/heritage-1200x800.jpg` | **1200×800** | card cover |",
                "",
                "Ảnh tin thật lấy từ `trieuphong.quangtri.gov.vn` lưu tại `storage/app/public/posts/`.",
                "",
            ]
        ),
        encoding="utf-8",
    )
    print(f"✓ {guide.relative_to(ROOT)}")


if __name__ == "__main__":
    main()
