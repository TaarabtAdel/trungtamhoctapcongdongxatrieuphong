<?php

namespace App\Support;

/**
 * Làm sạch HTML từ TinyMCE trước khi lưu / khi render.
 * Loại script, iframe nguy hiểm, sự kiện on*, javascript: URL.
 */
final class HtmlSanitizer
{
    /** @var list<string> */
    private const ALLOWED_TAGS = [
        'p', 'br', 'hr', 'span', 'div', 'section',
        'strong', 'b', 'em', 'i', 'u', 's', 'sup', 'sub', 'mark',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'ul', 'ol', 'li', 'blockquote', 'pre', 'code',
        'a', 'img', 'figure', 'figcaption',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption',
        'video', 'source',
    ];

    /** @var array<string, list<string>> */
    private const ALLOWED_ATTRS = [
        'a' => ['href', 'title', 'target', 'rel', 'class'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'class'],
        'video' => ['src', 'controls', 'width', 'height', 'poster', 'class'],
        'source' => ['src', 'type'],
        'td' => ['colspan', 'rowspan', 'class'],
        'th' => ['colspan', 'rowspan', 'class', 'scope'],
        'table' => ['class'],
        'p' => ['class'],
        'div' => ['class'],
        'span' => ['class'],
        'h1' => ['class'], 'h2' => ['class'], 'h3' => ['class'],
        'h4' => ['class'], 'h5' => ['class'], 'h6' => ['class'],
        'ul' => ['class'], 'ol' => ['class'], 'li' => ['class'],
        'blockquote' => ['class'],
        'figure' => ['class'], 'figcaption' => ['class'],
        'section' => ['class'],
    ];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        // Chặn PHP/short tags lẫn trong nội dung
        $html = preg_replace('/<\?(?:php|=)?[\s\S]*?\?>/i', '', $html) ?? '';

        $wrapped = '<!DOCTYPE html><html><body><div id="root">'.$html.'</div></body></html>';
        $prev = libxml_use_internal_errors(true);
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML('<?xml encoding="UTF-8">'.$wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $dom->getElementById('root');
        if (! $root) {
            return strip_tags($html);
        }

        self::scrubNode($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return trim($out);
    }

    public static function plain(?string $html, int $limit = 0): string
    {
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text) ?? '';
        $text = trim($text);
        if ($limit > 0) {
            return \Illuminate\Support\Str::limit($text, $limit, '…');
        }

        return $text;
    }

    private static function scrubNode(\DOMNode $node): void
    {
        if ($node instanceof \DOMElement) {
            $tag = strtolower($node->tagName);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                // Giữ text con, bỏ thẻ nguy hiểm
                while ($node->firstChild) {
                    $node->parentNode?->insertBefore($node->firstChild, $node);
                }
                $node->parentNode?->removeChild($node);

                return;
            }

            $allowed = self::ALLOWED_ATTRS[$tag] ?? [];
            $remove = [];
            foreach (iterator_to_array($node->attributes ?? []) as $attr) {
                $name = strtolower($attr->name);
                $value = $attr->value;
                if (str_starts_with($name, 'on') || ! in_array($name, $allowed, true)) {
                    $remove[] = $attr->name;
                    continue;
                }
                if (in_array($name, ['href', 'src'], true) && ! self::safeUrl($value, $name === 'src')) {
                    $remove[] = $attr->name;
                    continue;
                }
                if ($name === 'target' && $value === '_blank') {
                    $node->setAttribute('rel', 'noopener noreferrer');
                }
                if ($name === 'class') {
                    // chỉ giữ class chữ/số/-/_
                    $clean = preg_replace('/[^a-zA-Z0-9_\-\s]/', '', $value) ?? '';
                    $node->setAttribute('class', trim($clean));
                }
            }
            foreach ($remove as $name) {
                $node->removeAttribute($name);
            }
        }

        // Duyệt bản sao danh sách vì DOM có thể thay đổi
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }
        foreach ($children as $child) {
            self::scrubNode($child);
        }
    }

    private static function safeUrl(string $url, bool $allowDataImage = false): bool
    {
        $url = trim($url);
        if ($url === '' || str_starts_with($url, '#')) {
            return true;
        }
        if (str_starts_with($url, '/')) {
            return ! str_starts_with($url, '//');
        }
        $lower = strtolower($url);
        if (str_starts_with($lower, 'javascript:') || str_starts_with($lower, 'vbscript:') || str_starts_with($lower, 'data:text')) {
            return false;
        }
        if ($allowDataImage && str_starts_with($lower, 'data:image/')) {
            return true;
        }
        if (preg_match('#^(https?:)?//#i', $url) || preg_match('#^mailto:#i', $url) || preg_match('#^tel:#i', $url)) {
            return true;
        }

        // relative path without scheme
        return ! preg_match('#^[a-z][a-z0-9+.-]*:#i', $url);
    }
}
