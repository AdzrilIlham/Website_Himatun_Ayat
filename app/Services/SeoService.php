<?php

namespace App\Services;

use Illuminate\Support\Str;

class SeoService
{
    /**
     * Ambil base URL kanonis situs (tanpa trailing slash).
     */
    public function siteUrl(): string
    {
        $configured = trim((string) config('seo.site_url', ''));

        if ($configured !== '') {
            return rtrim($configured, '/');
        }

        return rtrim((string) config('app.url', 'https://himatunayatbandung.my.id'), '/');
    }

    /**
     * Bangun URL kanonis absolut untuk path tertentu.
     */
    public function canonicalUrl(string $path = '/'): string
    {
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $normalized = '/'.ltrim($path, '/');

        return $normalized === '/'
            ? $this->siteUrl().'/'
            : $this->siteUrl().$normalized;
    }

    /**
     * Bangun URL aset absolut (gambar/logo) untuk Open Graph & Schema.org.
     */
    public function assetUrl(?string $path): string
    {
        $target = trim((string) ($path ?: config('seo.default_image', '/images/User/potopalingatas.png')));

        if (Str::startsWith($target, ['http://', 'https://'])) {
            return $target;
        }

        return $this->siteUrl().'/'.ltrim($target, '/');
    }

    /**
     * Bangun metadata SEO standar untuk sebuah halaman publik.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    public function make(array $overrides = []): array
    {
        $keywords = $overrides['keywords'] ?? config('seo.default_keywords', []);
        if (is_array($keywords)) {
            $keywords = implode(', ', array_filter($keywords));
        }

        $defaultSchemas = [
            $this->organizationSchema(),
            $this->websiteSchema(),
        ];

        $extraSchemas = $overrides['schemas'] ?? [];

        return [
            'title' => (string) ($overrides['title'] ?? config('seo.default_title')),
            'description' => Str::limit(
                trim(strip_tags((string) ($overrides['description'] ?? config('seo.default_description')))),
                160,
                '...'
            ),
            'keywords' => (string) $keywords,
            'canonical' => $this->canonicalUrl((string) ($overrides['canonical'] ?? '/')),
            'robots' => (string) ($overrides['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'),
            'og_type' => (string) ($overrides['og_type'] ?? 'website'),
            'image' => $this->assetUrl($overrides['image'] ?? null),
            'image_alt' => (string) ($overrides['image_alt'] ?? ($overrides['title'] ?? config('seo.site_name'))),
            'published_time' => $overrides['published_time'] ?? null,
            'modified_time' => $overrides['modified_time'] ?? null,
            'section' => $overrides['section'] ?? null,
            'tags' => is_array($overrides['tags'] ?? null) ? $overrides['tags'] : [],
            'schemas' => array_values(array_merge($defaultSchemas, is_array($extraSchemas) ? $extraSchemas : [])),
        ];
    }

    /**
     * Schema.org NGO + Organization untuk identitas entitas SEO & GEO.
     *
     * @return array<string, mixed>
     */
    public function organizationSchema(): array
    {
        $org = config('seo.organization', []);
        $address = $org['address'] ?? [];
        $siteUrl = $this->siteUrl();

        return [
            '@context' => 'https://schema.org',
            '@type' => ['NGO', 'Organization'],
            '@id' => $siteUrl.'/#organization',
            'name' => config('seo.site_name'),
            'alternateName' => config('seo.alternate_names', []),
            'url' => $siteUrl.'/',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $this->assetUrl((string) config('seo.logo', '/favicon.png')),
            ],
            'image' => $this->assetUrl((string) config('seo.default_image')),
            'description' => config('seo.default_description'),
            'telephone' => $org['phone'] ?? '+62-858-6203-3063',
            'hasMap' => $org['maps_url'] ?? 'https://maps.app.goo.gl/5j7UoZBBhcgF8DQVA',
            'sameAs' => array_values(array_filter([
                $org['instagram_url'] ?? null,
                $org['maps_url'] ?? null,
            ])),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $address['street'] ?? '',
                'addressLocality' => $address['locality'] ?? 'Bandung',
                'addressRegion' => $address['region'] ?? 'Jawa Barat',
                'postalCode' => $address['postal_code'] ?? '40625',
                'addressCountry' => $address['country'] ?? 'ID',
            ],
            'areaServed' => [
                [
                    '@type' => 'City',
                    'name' => 'Bandung',
                ],
                [
                    '@type' => 'AdministrativeArea',
                    'name' => 'Jawa Barat',
                ],
                [
                    '@type' => 'Country',
                    'name' => 'Indonesia',
                ],
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => $org['phone'] ?? '+62-858-6203-3063',
                    'contactType' => 'customer service',
                    'areaServed' => 'ID',
                    'availableLanguage' => ['Indonesian'],
                ],
            ],
        ];
    }

    /**
     * Schema.org WebSite untuk sitelinks & entitas situs utama.
     *
     * @return array<string, mixed>
     */
    public function websiteSchema(): array
    {
        $siteUrl = $this->siteUrl();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $siteUrl.'/#website',
            'url' => $siteUrl.'/',
            'name' => config('seo.site_name'),
            'alternateName' => config('seo.alternate_names', []),
            'inLanguage' => 'id-ID',
            'publisher' => [
                '@id' => $siteUrl.'/#organization',
            ],
        ];
    }

    /**
     * Schema.org BreadcrumbList untuk navigasi hasil pencarian Google.
     *
     * @param  array<int, array{name: string, url: string}>  $items
     * @return array<string, mixed>
     */
    public function breadcrumbSchema(array $items): array
    {
        $elements = [];
        foreach (array_values($items) as $index => $item) {
            $elements[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $this->canonicalUrl($item['url']),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $elements,
        ];
    }

    /**
     * Schema.org FAQPage untuk AEO (People Also Ask, Featured Snippets, & AI Answers).
     *
     * @param  array<int, array{question: string, answer: string}>|null  $faqs
     * @return array<string, mixed>
     */
    public function faqSchema(?array $faqs = null): array
    {
        $items = $faqs ?? config('seo.faqs', []);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(
                fn (array $faq): array => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['answer'],
                    ],
                ],
                $items
            ),
        ];
    }

    /**
     * Schema.org NewsArticle untuk halaman detail berita & kegiatan.
     *
     * @param  array<string, mixed>  $article
     * @return array<string, mixed>
     */
    public function articleSchema(array $article, string $canonicalPath): array
    {
        $siteUrl = $this->siteUrl();
        $canonicalUrl = $this->canonicalUrl($canonicalPath);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $canonicalUrl,
            ],
            'headline' => Str::limit((string) ($article['title'] ?? ''), 110, ''),
            'description' => trim(strip_tags((string) ($article['excerpt'] ?? ''))),
            'image' => [$this->assetUrl($article['image'] ?? null)],
            'datePublished' => (string) ($article['date_iso'] ?? now()->toDateString()),
            'dateModified' => (string) ($article['updated_iso'] ?? ($article['date_iso'] ?? now()->toDateString())),
            'inLanguage' => 'id-ID',
            'articleSection' => (string) ($article['category'] ?? 'Berita & Kegiatan'),
            'keywords' => is_array($article['tags'] ?? null) ? implode(', ', $article['tags']) : '',
            'author' => [
                '@type' => 'Organization',
                '@id' => $siteUrl.'/#organization',
                'name' => config('seo.site_name'),
                'url' => $siteUrl.'/',
            ],
            'publisher' => [
                '@id' => $siteUrl.'/#organization',
            ],
        ];
    }

    /**
     * Schema.org ItemList + DonateAction untuk halaman Program Donasi & Kampanye.
     *
     * @param  iterable<int, mixed>  $campaigns
     * @return array<string, mixed>
     */
    public function campaignListSchema(iterable $campaigns, string $canonicalPath = '/kampanye'): array
    {
        $canonicalUrl = $this->canonicalUrl($canonicalPath);
        $listItems = [];
        $position = 1;

        foreach ($campaigns as $campaign) {
            $judul = is_array($campaign) ? ($campaign['judul'] ?? '') : ($campaign->judul ?? '');
            $deskripsi = is_array($campaign) ? ($campaign['deskripsi'] ?? '') : ($campaign->deskripsi ?? '');
            $id = is_array($campaign) ? ($campaign['id'] ?? null) : ($campaign->id ?? null);

            if ($judul === '') {
                continue;
            }

            $listItems[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $judul,
                'description' => Str::limit(trim(strip_tags((string) $deskripsi)), 160, '...'),
                'url' => $id ? $canonicalUrl.'?program='.$id : $canonicalUrl,
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Program Donasi & Kampanye Kebaikan - '.config('seo.site_name'),
            'url' => $canonicalUrl,
            'inLanguage' => 'id-ID',
            'potentialAction' => [
                '@type' => 'DonateAction',
                'target' => $canonicalUrl,
                'recipient' => [
                    '@id' => $this->siteUrl().'/#organization',
                ],
            ],
            'mainEntity' => [
                '@type' => 'ItemList',
                'itemListElement' => $listItems,
            ],
        ];
    }
}
