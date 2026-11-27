<?php

namespace App\Support;

final class SeoDocument
{
    /**
     * @param  array<int, array<string, mixed>>  $jsonLd
     * @param  array<int, array{name: string, url: string}>  $breadcrumbs
     */
    public function __construct(
        public string $title,
        public string $description,
        public string $canonical,
        public string $ogType = 'website',
        public ?string $image = null,
        public ?string $imageAlt = null,
        public ?int $imageWidth = 1200,
        public ?int $imageHeight = 630,
        public bool $noindex = false,
        public array $breadcrumbs = [],
        public array $jsonLd = [],
        public ?string $publishedTime = null,
        public ?string $modifiedTime = null,
        public ?string $author = null,
    ) {}
}
