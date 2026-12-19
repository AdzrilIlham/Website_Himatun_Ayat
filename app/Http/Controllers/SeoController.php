<?php

namespace App\Http\Controllers;

use App\Models\AnakAsuh;
use App\Models\BeritaKegiatan;
use App\Models\Kampanye;
use App\Models\Sertifikat;
use App\Services\SeoService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoController extends Controller
{
    public function __construct(
        private readonly SeoService $seo,
    ) {}

    /**
     * Sajikan robots.txt dinamis yang ramah Search Engine (SEO) & AI Crawler (GEO/AEO).
     */
    public function robots(): Response
    {
        $sitemapUrl = $this->seo->canonicalUrl('/sitemap.xml');
        $llmsUrl = $this->seo->canonicalUrl('/llms.txt');

        $lines = [
            '# Robots.txt - '.config('seo.site_name'),
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /login',
            'Disallow: /realtime/',
            'Disallow: /design-system',
            '',
            '# AI Search & Generative Engine Crawlers (GEO / AEO)',
            'User-agent: GPTBot',
            'Allow: /',
            'Disallow: /admin',
            '',
            'User-agent: OAI-SearchBot',
            'Allow: /',
            'Disallow: /admin',
            '',
            'User-agent: ChatGPT-User',
            'Allow: /',
            'Disallow: /admin',
            '',
            'User-agent: PerplexityBot',
            'Allow: /',
            'Disallow: /admin',
            '',
            'User-agent: Google-Extended',
            'Allow: /',
            'Disallow: /admin',
            '',
            'User-agent: ClaudeBot',
            'Allow: /',
            'Disallow: /admin',
            '',
            'User-agent: Applebot-Extended',
            'Allow: /',
            'Disallow: /admin',
            '',
            'Sitemap: '.$sitemapUrl,
            '# LLMs Index: '.$llmsUrl,
            '',
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Sajikan sitemap.xml dinamis untuk Google Search Console & mesin pencari.
     */
    public function sitemap(): Response
    {
        $today = now()->toDateString();

        $urls = [
            [
                'loc' => $this->seo->canonicalUrl('/'),
                'lastmod' => $today,
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'loc' => $this->seo->canonicalUrl('/kampanye'),
                'lastmod' => $today,
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            [
                'loc' => $this->seo->canonicalUrl('/tentang-kami'),
                'lastmod' => $today,
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            [
                'loc' => $this->seo->canonicalUrl('/berita-kegiatan'),
                'lastmod' => $today,
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
        ];

        if (Schema::hasTable('berita_kegiatans')) {
            $articles = BeritaKegiatan::query()
                ->dipublikasikan()
                ->terbaru()
                ->get(['slug', 'tanggal', 'updated_at']);

            foreach ($articles as $article) {
                if (blank($article->slug)) {
                    continue;
                }

                $lastmod = $article->updated_at?->toDateString()
                    ?? $article->tanggal?->toDateString()
                    ?? $today;

                $urls[] = [
                    'loc' => $this->seo->canonicalUrl('/berita-kegiatan/'.$article->slug),
                    'lastmod' => $lastmod,
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        $xml = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $item) {
            $xml[] = '  <url>';
            $xml[] = '    <loc>'.e($item['loc']).'</loc>';
            $xml[] = '    <lastmod>'.e($item['lastmod']).'</lastmod>';
            $xml[] = '    <changefreq>'.e($item['changefreq']).'</changefreq>';
            $xml[] = '    <priority>'.e($item['priority']).'</priority>';
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return response(implode("\n", $xml)."\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }

    /**
     * Sajikan /llms.txt ringkas untuk AI Answer Engines & Generative Engines (GEO/AEO).
     */
    public function llms(): Response
    {
        $siteUrl = $this->seo->siteUrl();
        $siteName = (string) config('seo.site_name');
        $alternates = implode(', ', config('seo.alternate_names', []));
        $org = config('seo.organization', []);
        $address = $org['address'] ?? [];
        $fullAddress = trim(implode(', ', array_filter([
            $address['street'] ?? null,
            $address['locality'] ?? null,
            $address['region'] ?? null,
            $address['postal_code'] ?? null,
            'Indonesia',
        ])));

        $lines = [
            '# '.$siteName,
            '',
            '> '.config('seo.default_description'),
            '',
            '- Nama Resmi: '.$siteName,
            '- Nama Alternatif / Pencarian Populer: '.$alternates,
            '- Situs Resmi: '.$siteUrl.'/',
            '- Alamat: '.$fullAddress,
            '- WhatsApp Resmi: '.($org['phone'] ?? '+62-858-6203-3063').' ('.($org['whatsapp_url'] ?? '').')',
            '- Instagram Resmi: '.($org['instagram_url'] ?? ''),
            '- Google Maps: '.($org['maps_url'] ?? ''),
            '- Rekening Donasi Resmi: '.($org['bank_account'] ?? ''),
            '',
            '## Halaman Utama',
            '- [Beranda & Laporan Transparansi]('.$this->seo->canonicalUrl('/').'): Ringkasan dampak yayasan, program donasi unggulan, transparansi dana real-time, berita terbaru, dan kalender kegiatan.',
            '- [Program Donasi & Kampanye]('.$this->seo->canonicalUrl('/kampanye').'): Daftar kampanye donasi aktif dengan metode pembayaran QRIS Dinamis dan Transfer Bank BSI.',
            '- [Tentang Kami & Legalitas Resmi]('.$this->seo->canonicalUrl('/tentang-kami').'): Profil yayasan, visi & misi, struktur kepengurusan, serta sertifikat dan dokumen legalitas resmi.',
            '- [Berita & Kalender Kegiatan]('.$this->seo->canonicalUrl('/berita-kegiatan').'): Dokumentasi kegiatan anak asuh, jadwal agenda yayasan, dan formulir pengajuan kegiatan santunan/kunjungan.',
            '- [Laporan Keuangan PDF]('.$this->seo->canonicalUrl('/laporan-keuangan/pdf').'): Unduh laporan donasi terverifikasi secara publik.',
            '',
            '## Pertanyaan Umum (FAQ)',
        ];

        foreach (config('seo.faqs', []) as $faq) {
            $lines[] = '- **'.$faq['question'].'** '.$faq['answer'];
        }

        $lines[] = '';
        $lines[] = '## Referensi Lengkap';
        $lines[] = '- [Versi Lengkap untuk LLM]('.$this->seo->canonicalUrl('/llms-full.txt').')';
        $lines[] = '- [Sitemap XML]('.$this->seo->canonicalUrl('/sitemap.xml').')';
        $lines[] = '';

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }

    /**
     * Sajikan /llms-full.txt lengkap dengan data kampanye aktif, berita terbaru, dan legalitas.
     */
    public function llmsFull(): Response
    {
        $base = rtrim($this->llms()->getContent() ?: '');
        $sections = [$base, ''];

        if (Schema::hasTable('anak_asuh')) {
            $totalAnakAsuh = AnakAsuh::query()->count();
            $sections[] = '## Ringkasan Dampak Terkini';
            $sections[] = '- Total Anak Asuh Binaan Terdaftar: '.$totalAnakAsuh.' santri/anak asuh.';
            $sections[] = '';
        }

        if (Schema::hasTable('kampanye')) {
            $kampanyes = Kampanye::query()
                ->where('status', 'aktif')
                ->orderByDesc('id')
                ->take(10)
                ->get();

            if ($kampanyes->isNotEmpty()) {
                $sections[] = '## Program Donasi Aktif';
                foreach ($kampanyes as $kampanye) {
                    $target = number_format((float) $kampanye->target_dana, 0, ',', '.');
                    $terkumpul = number_format((float) $kampanye->total_terkumpul, 0, ',', '.');
                    $desc = Str::limit(trim(strip_tags((string) $kampanye->deskripsi)), 220, '...');
                    $url = $this->seo->canonicalUrl('/kampanye').'?program='.$kampanye->id;
                    $sections[] = "### {$kampanye->judul}";
                    $sections[] = "- Kategori: {$kampanye->kategori}";
                    $sections[] = "- Target Dana: Rp {$target} | Terkumpul: Rp {$terkumpul} ({$kampanye->persentase_tercapai}%)";
                    $sections[] = "- Tautan Donasi: {$url}";
                    $sections[] = "- Deskripsi: {$desc}";
                    $sections[] = '';
                }
            }
        }

        if (Schema::hasTable('berita_kegiatans')) {
            $articles = BeritaKegiatan::query()
                ->dipublikasikan()
                ->terbaru()
                ->take(10)
                ->get();

            if ($articles->isNotEmpty()) {
                $sections[] = '## Berita & Kegiatan Terbaru';
                foreach ($articles as $article) {
                    $url = $this->seo->canonicalUrl('/berita-kegiatan/'.$article->slug);
                    $date = $article->tanggal?->toDateString() ?? '';
                    $excerpt = Str::limit(trim(strip_tags((string) $article->ringkasan)), 220, '...');
                    $sections[] = "- [{$article->judul}]({$url}) ({$date} · {$article->kategori}): {$excerpt}";
                }
                $sections[] = '';
            }
        }

        if (Schema::hasTable('sertifikats')) {
            $sertifikats = Sertifikat::aktif()->urut()->get();

            if ($sertifikats->isNotEmpty()) {
                $sections[] = '## Dokumen Legalitas & Sertifikat Resmi';
                foreach ($sertifikats as $sertifikat) {
                    $sections[] = '- '.$sertifikat->judul.($sertifikat->nomor ? ' (No: '.$sertifikat->nomor.')' : '');
                }
                $sections[] = '';
            }
        }

        return response(implode("\n", $sections), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }
}
