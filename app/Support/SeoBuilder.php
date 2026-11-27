<?php

namespace App\Support;

use App\Models\Course;
use App\Models\ExemplaryPerson;
use App\Models\HeritageSite;
use App\Models\LibraryItem;
use App\Models\OfficialDocument;
use App\Models\Post;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class SeoBuilder
{
    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromViewData(array $data, SiteSetting $setting, ?Request $request = null): SeoDocument
    {
        $request ??= request();
        $route = $request->route()?->getName() ?: '';

        // Chỉ nhận diện entity theo route show — tránh biến $post/$item sót từ @foreach trên trang list/home.
        if (in_array($route, ['posts.show', 'notices.show'], true) && ($data['post'] ?? null) instanceof Post) {
            return self::forPost($data['post'], $setting);
        }
        if ($route === 'courses.show' && ($data['course'] ?? null) instanceof Course) {
            return self::forCourse($data['course'], $setting);
        }
        if ($route === 'documents.show' && ($data['document'] ?? null) instanceof OfficialDocument) {
            return self::forDocument($data['document'], $setting);
        }
        if ($route === 'heritage.show' && ($data['site'] ?? null) instanceof HeritageSite) {
            return self::forHeritage($data['site'], $setting);
        }
        if ($route === 'library.show' && ($data['item'] ?? null) instanceof LibraryItem) {
            return self::forLibraryItem($data['item'], $setting);
        }
        if ($route === 'exemplary.show' && ($data['item'] ?? null) instanceof ExemplaryPerson) {
            return self::forExemplary($data['item'], $setting);
        }

        return self::forRoute($route, $setting, $request);
    }

    public static function forRoute(string $route, SiteSetting $setting, ?Request $request = null): SeoDocument
    {
        $request ??= request();
        $pages = self::pageCatalog($setting);
        $page = $pages[$route] ?? [
            'title' => $setting->short_name ?: $setting->center_name,
            'description' => $setting->seo_description ?: $setting->center_name,
            'og' => 'website',
        ];

        $canonical = $request->url();
        $crumbs = [
            ['name' => 'Trang chủ', 'url' => route('home')],
        ];
        if ($route !== 'home' && ! empty($page['title'])) {
            $crumbs[] = ['name' => $page['title'], 'url' => $canonical];
        }

        $jsonLd = [
            self::organizationNode($setting),
            self::websiteNode($setting),
            self::webPageNode($page['title'], $page['description'], $canonical, $setting),
            self::breadcrumbNode($crumbs),
        ];

        if ($route === 'home') {
            $jsonLd[] = self::educationalOrgNode($setting);
        }

        if ($route === 'contact') {
            $jsonLd[] = [
                '@type' => 'ContactPage',
                '@id' => $canonical.'#contact',
                'url' => $canonical,
                'name' => $page['title'],
                'isPartOf' => ['@id' => url('/').'#website'],
            ];
        }

        return new SeoDocument(
            title: $page['title'],
            description: self::plain($page['description'], 160),
            canonical: $canonical,
            ogType: $page['og'] ?? 'website',
            image: self::defaultImage($setting),
            imageAlt: $setting->center_name,
            breadcrumbs: $crumbs,
            jsonLd: array_values(array_filter($jsonLd)),
        );
    }

    public static function forPost(Post $post, SiteSetting $setting): SeoDocument
    {
        $url = $post->publicUrl();
        $desc = self::plain($post->summary ?: $post->content, 160)
            ?: self::plain($setting->seo_description, 160);
        $image = MediaUpload::url($post->image) ?: self::defaultImage($setting);
        $crumbs = [
            ['name' => 'Trang chủ', 'url' => route('home')],
            ['name' => $post->isNotice() ? 'Thông báo' : 'Tin tức', 'url' => $post->publicIndexUrl()],
            ['name' => $post->title, 'url' => $url],
        ];

        $article = [
            '@type' => 'NewsArticle',
            '@id' => $url.'#article',
            'headline' => $post->title,
            'description' => $desc,
            'url' => $url,
            'mainEntityOfPage' => $url,
            'isPartOf' => ['@id' => url('/').'#website'],
            'publisher' => ['@id' => url('/').'#organization'],
            'image' => $image ? [$image] : null,
            'datePublished' => optional($post->published_date)->toAtomString() ?: optional($post->created_at)?->toAtomString(),
            'dateModified' => optional($post->updated_at)?->toAtomString(),
            'author' => [
                '@type' => 'Person',
                'name' => $post->author ?: $setting->center_name,
            ],
            'articleSection' => $post->categoryLabel(),
        ];

        return new SeoDocument(
            title: $post->title,
            description: $desc,
            canonical: $url,
            ogType: 'article',
            image: $image,
            imageAlt: $post->title,
            breadcrumbs: $crumbs,
            jsonLd: [
                self::organizationNode($setting),
                self::websiteNode($setting),
                array_filter($article),
                self::breadcrumbNode($crumbs),
            ],
            publishedTime: optional($post->published_date)?->toAtomString() ?: optional($post->created_at)?->toAtomString(),
            modifiedTime: optional($post->updated_at)?->toAtomString(),
            author: $post->author ?: $setting->center_name,
        );
    }

    public static function forCourse(Course $course, SiteSetting $setting): SeoDocument
    {
        $url = route('courses.show', $course);
        $desc = self::plain($course->summary, 160) ?: self::plain($setting->seo_description, 160);
        $image = MediaUpload::url($course->cover) ?: self::defaultImage($setting);
        $crumbs = [
            ['name' => 'Trang chủ', 'url' => route('home')],
            ['name' => 'Khóa học', 'url' => route('courses.index')],
            ['name' => $course->title, 'url' => $url],
        ];

        $courseNode = [
            '@type' => 'Course',
            '@id' => $url.'#course',
            'name' => $course->title,
            'description' => $desc,
            'url' => $url,
            'provider' => ['@id' => url('/').'#organization'],
            'image' => $image,
            'educationalLevel' => $course->level,
            'timeRequired' => $course->hours ? 'PT'.((int) $course->hours).'H' : null,
            'hasCourseInstance' => [
                '@type' => 'CourseInstance',
                'courseMode' => match ($course->mode) {
                    'truc-tuyen' => 'online',
                    'truc-tiep' => 'onsite',
                    default => 'blended',
                },
            ],
        ];

        return new SeoDocument(
            title: $course->title,
            description: $desc,
            canonical: $url,
            ogType: 'website',
            image: $image,
            imageAlt: $course->title,
            breadcrumbs: $crumbs,
            jsonLd: [
                self::organizationNode($setting),
                self::websiteNode($setting),
                array_filter($courseNode),
                self::breadcrumbNode($crumbs),
            ],
        );
    }

    public static function forDocument(OfficialDocument $document, SiteSetting $setting): SeoDocument
    {
        $url = route('documents.show', $document);
        $desc = self::plain($document->summary, 160) ?: self::plain($setting->seo_description, 160);
        $crumbs = [
            ['name' => 'Trang chủ', 'url' => route('home')],
            ['name' => 'Văn bản', 'url' => route('documents.public')],
            ['name' => $document->title, 'url' => $url],
        ];

        $node = [
            '@type' => 'DigitalDocument',
            '@id' => $url.'#document',
            'name' => $document->title,
            'description' => $desc,
            'url' => $url,
            'identifier' => $document->code,
            'datePublished' => optional($document->issue_date)?->toAtomString(),
            'publisher' => [
                '@type' => 'Organization',
                'name' => $document->issuer ?: $setting->agency ?: $setting->center_name,
            ],
            'isPartOf' => ['@id' => url('/').'#website'],
        ];

        return new SeoDocument(
            title: $document->title,
            description: $desc,
            canonical: $url,
            ogType: 'article',
            image: self::defaultImage($setting),
            imageAlt: $document->title,
            breadcrumbs: $crumbs,
            jsonLd: [
                self::organizationNode($setting),
                self::websiteNode($setting),
                array_filter($node),
                self::breadcrumbNode($crumbs),
            ],
            publishedTime: optional($document->issue_date)?->toAtomString(),
            author: $document->issuer,
        );
    }

    public static function forLibraryItem(LibraryItem $item, SiteSetting $setting): SeoDocument
    {
        $url = route('library.show', $item);
        $desc = self::plain($item->description, 160) ?: self::plain($setting->seo_description, 160);
        $crumbs = [
            ['name' => 'Trang chủ', 'url' => route('home')],
            ['name' => 'Thư viện số', 'url' => route('library.public')],
            ['name' => $item->title, 'url' => $url],
        ];

        $type = match ($item->type) {
            'sach', 'book' => 'Book',
            'video' => 'VideoObject',
            'audio' => 'AudioObject',
            default => 'CreativeWork',
        };

        $node = [
            '@type' => $type,
            '@id' => $url.'#work',
            'name' => $item->title,
            'description' => $desc,
            'url' => $url,
            'author' => $item->author ? ['@type' => 'Person', 'name' => $item->author] : null,
            'isPartOf' => ['@id' => url('/').'#website'],
        ];

        return new SeoDocument(
            title: $item->title,
            description: $desc,
            canonical: $url,
            ogType: 'article',
            image: self::defaultImage($setting),
            imageAlt: $item->title,
            breadcrumbs: $crumbs,
            jsonLd: [
                self::organizationNode($setting),
                self::websiteNode($setting),
                array_filter($node),
                self::breadcrumbNode($crumbs),
            ],
            author: $item->author,
        );
    }

    public static function forHeritage(HeritageSite $site, SiteSetting $setting): SeoDocument
    {
        $url = route('heritage.show', $site);
        $desc = self::plain($site->summary ?: $site->note, 160) ?: self::plain($setting->seo_description, 160);
        $crumbs = [
            ['name' => 'Trang chủ', 'url' => route('home')],
            ['name' => 'Lịch sử địa phương', 'url' => route('heritage.index')],
            ['name' => $site->name, 'url' => $url],
        ];

        $node = [
            '@type' => 'LandmarksOrHistoricalBuildings',
            '@id' => $url.'#place',
            'name' => $site->name,
            'description' => $desc,
            'url' => $url,
            'address' => $site->location ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $site->location,
                'addressLocality' => $setting->commune,
                'addressRegion' => $setting->province,
                'addressCountry' => 'VN',
            ] : null,
            'isPartOf' => ['@id' => url('/').'#website'],
        ];

        $image = $site->cover_image
            ? (str_starts_with($site->cover_image, 'http') ? $site->cover_image : asset('storage/'.$site->cover_image))
            : self::defaultImage($setting);

        return new SeoDocument(
            title: $site->name,
            description: $desc,
            canonical: $url,
            ogType: 'place',
            image: $image,
            imageAlt: $site->name,
            breadcrumbs: $crumbs,
            jsonLd: [
                self::organizationNode($setting),
                self::websiteNode($setting),
                array_filter($node),
                self::breadcrumbNode($crumbs),
            ],
        );
    }

    public static function forExemplary(ExemplaryPerson $person, SiteSetting $setting): SeoDocument
    {
        $url = route('exemplary.show', $person);
        $desc = self::plain($person->headline ?: $person->story, 160) ?: self::plain($setting->seo_description, 160);
        $image = MediaUpload::url($person->avatar) ?: self::defaultImage($setting);
        $crumbs = [
            ['name' => 'Trang chủ', 'url' => route('home')],
            ['name' => 'Gương học tập', 'url' => route('exemplary.public')],
            ['name' => $person->name, 'url' => $url],
        ];

        $node = [
            '@type' => 'Person',
            '@id' => $url.'#person',
            'name' => $person->name,
            'description' => $desc,
            'url' => $url,
            'image' => $image,
            'homeLocation' => $person->village ? [
                '@type' => 'Place',
                'name' => $person->village,
            ] : null,
            'knowsAbout' => $person->category,
        ];

        return new SeoDocument(
            title: $person->name,
            description: $desc,
            canonical: $url,
            ogType: 'profile',
            image: $image,
            imageAlt: $person->name,
            breadcrumbs: $crumbs,
            jsonLd: [
                self::organizationNode($setting),
                self::websiteNode($setting),
                array_filter($node),
                self::breadcrumbNode($crumbs),
            ],
        );
    }

    /** @return array<string, array{title: string, description: string, og?: string}> */
    private static function pageCatalog(SiteSetting $setting): array
    {
        $base = self::plain($setting->seo_description ?: $setting->hero_subtitle ?: $setting->center_name, 160);
        $center = $setting->center_name;

        return [
            'home' => ['title' => $center, 'description' => $base],
            'about' => ['title' => 'Giới thiệu', 'description' => 'Giới thiệu chức năng, nhiệm vụ của '.$center],
            'staff.public' => ['title' => 'Tổ chức – nhân sự', 'description' => 'Ban giám đốc, cán bộ và báo cáo viên của '.$center],
            'plan' => ['title' => 'Kế hoạch – chương trình học tập', 'description' => 'Kế hoạch năm và chương trình học tập tại '.$center],
            'posts.index' => ['title' => 'Tin tức – hoạt động', 'description' => 'Tin bài của '.$center],
            'notices.index' => ['title' => 'Thông báo', 'description' => 'Thông báo của '.$center],
            'courses.index' => ['title' => 'Khóa học', 'description' => 'Danh mục khóa học tại '.$center],
            'events.index' => ['title' => 'Lịch học – lịch hoạt động', 'description' => 'Lịch học và hoạt động của '.$center],
            'documents.public' => ['title' => 'Văn bản – tài liệu', 'description' => 'Văn bản chỉ đạo, quy chế, hướng dẫn'],
            'library.public' => ['title' => 'Thư viện số', 'description' => 'Học liệu số, sách, video của '.$center],
            'lifelong' => ['title' => 'Học tập suốt đời', 'description' => 'Mô hình gia đình, dòng họ, cộng đồng học tập'],
            'exemplary.public' => ['title' => 'Gương học tập', 'description' => 'Những tấm gương học tập tiêu biểu'],
            'gallery.public' => ['title' => 'Hình ảnh – video', 'description' => 'Album ảnh, phóng sự, video hoạt động'],
            'heritage.index' => ['title' => 'Lịch sử địa phương', 'description' => 'Di tích lịch sử – văn hóa trên địa bàn '.$setting->commune],
            'register.form' => ['title' => 'Đăng ký học', 'description' => 'Đăng ký nhu cầu học tại '.$center],
            'survey.form' => ['title' => 'Khảo sát nhu cầu', 'description' => 'Khảo sát nhu cầu học tập cộng đồng'],
            'feedback.form' => ['title' => 'Phản ánh – góp ý', 'description' => 'Góp ý, phản ánh tới '.$center],
            'links' => ['title' => 'Liên kết nhanh', 'description' => 'Liên kết cổng thông tin, dịch vụ công'],
            'contact' => ['title' => 'Liên hệ', 'description' => 'Địa chỉ, điện thoại, bản đồ '.$center],
        ];
    }

    /** @return array<string, mixed> */
    private static function organizationNode(SiteSetting $setting): array
    {
        $logo = $setting->logoUrl();

        return array_filter([
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => $setting->center_name,
            'alternateName' => $setting->short_name,
            'url' => url('/'),
            'logo' => $logo ? [
                '@type' => 'ImageObject',
                'url' => $logo,
            ] : null,
            'email' => $setting->email,
            'telephone' => $setting->hotline,
            'address' => $setting->address ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $setting->address,
                'addressLocality' => $setting->commune,
                'addressRegion' => $setting->province,
                'addressCountry' => 'VN',
            ] : null,
            'parentOrganization' => $setting->agency ? [
                '@type' => 'Organization',
                'name' => $setting->agency,
            ] : null,
        ]);
    }

    /** @return array<string, mixed> */
    private static function educationalOrgNode(SiteSetting $setting): array
    {
        return array_filter([
            '@type' => 'EducationalOrganization',
            '@id' => url('/').'#school',
            'name' => $setting->center_name,
            'url' => url('/'),
            'parentOrganization' => ['@id' => url('/').'#organization'],
        ]);
    }

    /** @return array<string, mixed> */
    private static function websiteNode(SiteSetting $setting): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'url' => url('/'),
            'name' => $setting->center_name,
            'description' => self::plain($setting->seo_description ?: $setting->center_name, 160),
            'publisher' => ['@id' => url('/').'#organization'],
            'inLanguage' => 'vi-VN',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => route('courses.index').'?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /** @return array<string, mixed> */
    private static function webPageNode(string $title, string $description, string $url, SiteSetting $setting): array
    {
        return [
            '@type' => 'WebPage',
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $title,
            'description' => self::plain($description, 160),
            'isPartOf' => ['@id' => url('/').'#website'],
            'about' => ['@id' => url('/').'#organization'],
            'inLanguage' => 'vi-VN',
        ];
    }

    /**
     * @param  array<int, array{name: string, url: string}>  $crumbs
     * @return array<string, mixed>
     */
    private static function breadcrumbNode(array $crumbs): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $c['name'],
                'item' => $c['url'],
            ])->all(),
        ];
    }

    private static function defaultImage(SiteSetting $setting): ?string
    {
        return $setting->logoUrl()
            ?: $setting->heroImageUrl()
            ?: null;
    }

    private static function plain(?string $html, int $limit = 160): string
    {
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text) ?? '';
        $text = trim($text);

        return Str::limit($text, $limit, '…');
    }
}
