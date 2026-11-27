<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class MediaUpload
{
    /** @var array<string, list<string>> */
    private const EXT_MIME = [
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'gif' => ['image/gif'],
        'webp' => ['image/webp'],
        'svg' => ['image/svg+xml', 'text/plain', 'text/html', 'application/xml', 'text/xml'],
        'ico' => ['image/x-icon', 'image/vnd.microsoft.icon', 'image/ico', 'application/octet-stream'],
        'pdf' => ['application/pdf'],
        'doc' => ['application/msword'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'xls' => ['application/vnd.ms-excel'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        'ppt' => ['application/vnd.ms-powerpoint'],
        'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation'],
        'zip' => ['application/zip', 'application/x-zip-compressed'],
        'mp4' => ['video/mp4'],
        'webm' => ['video/webm'],
        'mp3' => ['audio/mpeg', 'audio/mp3'],
    ];

    /**
     * Lưu file theo kiểu WordPress: {folder}/{Y}/{m}/{slug}.{ext}
     * Tên file lấy từ $name (title/slug), transliterate + slug hóa.
     */
    public static function store(
        Request $request,
        string $field,
        string $folder,
        ?string $current = null,
        ?string $name = null,
    ): ?string {
        if (! $request->hasFile($field)) {
            return $current;
        }

        /** @var UploadedFile $file */
        $file = $request->file($field);
        $path = self::storeFile($file, $folder, $name);

        if ($current && $current !== $path && Storage::disk('public')->exists($current)) {
            Storage::disk('public')->delete($current);
        }

        return $path;
    }

    public static function storeFile(UploadedFile $file, string $folder, ?string $name = null): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $ext = preg_replace('/[^a-z0-9]+/', '', $ext) ?: 'bin';

        if (! array_key_exists($ext, self::EXT_MIME)) {
            throw ValidationException::withMessages([
                'file' => 'Định dạng file không được phép (.'.$ext.').',
            ]);
        }

        $mime = (string) ($file->getMimeType() ?: '');
        $allowed = self::EXT_MIME[$ext];
        if ($mime !== '' && ! in_array($mime, $allowed, true) && ! str_starts_with($mime, 'image/') && $ext !== 'svg') {
            // finfo đôi khi lệch — chỉ từ chối khi rõ ràng nguy hiểm
            if (in_array($mime, ['text/html', 'application/x-php', 'text/x-php', 'application/javascript'], true)) {
                throw ValidationException::withMessages([
                    'file' => 'Nội dung file không hợp lệ.',
                ]);
            }
        }

        // Chặn PHP/polyglot trong tên + nội dung đầu file
        $head = (string) @file_get_contents($file->getRealPath(), false, null, 0, 256);
        if (preg_match('/<\?php|<\?=|<script/i', $head)) {
            throw ValidationException::withMessages([
                'file' => 'File chứa mã không an toàn.',
            ]);
        }

        $slug = self::slugify($name);
        if ($slug === '') {
            $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $slug = self::slugify($original) ?: 'file';
        }

        $directory = trim($folder, '/').'/'.now()->format('Y').'/'.now()->format('m');
        $filename = self::uniqueFilename($directory, $slug, $ext);
        $path = $directory.'/'.$filename;

        Storage::disk('public')->putFileAs($directory, $file, $filename);

        return $path;
    }

    public static function slugify(?string $name): string
    {
        $name = trim((string) $name);
        if ($name === '') {
            return '';
        }

        $slug = Str::slug($name, '-', 'vi');
        if ($slug === '') {
            $slug = Str::slug($name);
        }

        return Str::limit($slug, 120, '');
    }

    public static function uniqueFilename(string $directory, string $slug, string $ext): string
    {
        $disk = Storage::disk('public');
        $candidate = $slug.'.'.$ext;
        $i = 2;
        while ($disk->exists($directory.'/'.$candidate)) {
            $candidate = $slug.'-'.$i.'.'.$ext;
            $i++;
            if ($i > 500) {
                $candidate = $slug.'-'.Str::lower(Str::random(6)).'.'.$ext;
                break;
            }
        }

        return $candidate;
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        if (str_starts_with($path, 'images/') || str_starts_with($path, '/images/')) {
            return asset(ltrim($path, '/'));
        }

        return asset('storage/'.$path);
    }
}
