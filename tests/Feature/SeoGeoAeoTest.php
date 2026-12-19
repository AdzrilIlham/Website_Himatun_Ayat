<?php

namespace Tests\Feature;

use App\Models\BeritaKegiatan;
use App\Models\Kampanye;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoGeoAeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_robots_txt_allows_search_and_ai_crawlers_and_links_sitemap(): void
    {
        config(['seo.site_url' => 'https://himatunayatbandung.my.id']);

        $response = $this->get('/robots.txt');

        $response->assertOk();
        $this->assertStringContainsString('text/plain', (string) $response->headers->get('Content-Type'));
        $response->assertSee('User-agent: *', false);
        $response->assertSee('Disallow: /admin', false);
        $response->assertSee('User-agent: GPTBot', false);
        $response->assertSee('User-agent: PerplexityBot', false);
        $response->assertSee('User-agent: Google-Extended', false);
        $response->assertSee('User-agent: ClaudeBot', false);
        $response->assertSee('Sitemap: https://himatunayatbandung.my.id/sitemap.xml', false);
    }

    public function test_sitemap_xml_lists_canonical_public_pages_and_published_articles_only(): void
    {
        config(['seo.site_url' => 'https://himatunayatbandung.my.id']);

        BeritaKegiatan::create([
            'tipe' => 'berita',
            'status' => 'tayang',
            'kategori' => 'Pendidikan',
            'judul' => 'Santunan Pendidikan Yatim',
            'slug' => 'santunan-pendidikan-yatim',
            'ringkasan' => 'Ringkasan kegiatan santunan pendidikan.',
            'tanggal' => today(),
            'terjadwal_di_kalender' => false,
        ]);

        BeritaKegiatan::create([
            'tipe' => 'berita',
            'status' => 'draf',
            'kategori' => 'Pendidikan',
            'judul' => 'Artikel Draf Tidak Tayang',
            'slug' => 'artikel-draf-tidak-tayang',
            'ringkasan' => 'Tidak boleh muncul di sitemap.',
            'tanggal' => today(),
            'terjadwal_di_kalender' => false,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee('<loc>https://himatunayatbandung.my.id/</loc>', false);
        $response->assertSee('<loc>https://himatunayatbandung.my.id/kampanye</loc>', false);
        $response->assertSee('<loc>https://himatunayatbandung.my.id/tentang-kami</loc>', false);
        $response->assertSee('<loc>https://himatunayatbandung.my.id/berita-kegiatan</loc>', false);
        $response->assertSee('<loc>https://himatunayatbandung.my.id/berita-kegiatan/santunan-pendidikan-yatim</loc>', false);
        $response->assertDontSee('artikel-draf-tidak-tayang', false);
        $response->assertDontSee('/donasi</loc>', false);
        $response->assertDontSee('/profile</loc>', false);
    }

    public function test_llms_txt_and_llms_full_txt_provide_structured_geo_context(): void
    {
        config(['seo.site_url' => 'https://himatunayatbandung.my.id']);

        Kampanye::create([
            'judul' => 'Beasiswa Santri Yatim 2026',
            'slug' => 'beasiswa-santri-yatim-2026',
            'kategori' => 'Pendidikan',
            'deskripsi' => 'Program bantuan biaya sekolah untuk anak asuh.',
            'target_dana' => 25000000,
            'dana_terkumpul' => 5000000,
            'status' => 'aktif',
        ]);

        $llms = $this->get('/llms.txt');
        $llms->assertOk();
        $llms->assertSee('# Yayasan Himatun Ayat Bandung', false);
        $llms->assertSee('Yayasan Himmatun Ayat Bandung', false);
        $llms->assertSee('https://himatunayatbandung.my.id/kampanye', false);
        $llms->assertSee('## Pertanyaan Umum (FAQ)', false);

        $llmsFull = $this->get('/llms-full.txt');
        $llmsFull->assertOk();
        $llmsFull->assertSee('## Program Donasi Aktif', false);
        $llmsFull->assertSee('Beasiswa Santri Yatim 2026', false);
    }

    public function test_public_pages_render_seo_meta_canonical_and_json_ld(): void
    {
        config([
            'seo.site_url' => 'https://himatunayatbandung.my.id',
            'seo.google_site_verification' => 'test-gsc-token-123',
        ]);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('<html lang="id"', false);
        $home->assertSee('<link rel="canonical" href="https://himatunayatbandung.my.id/">', false);
        $home->assertSee('<meta name="google-site-verification" content="test-gsc-token-123">', false);
        $home->assertSee('"@type":["NGO","Organization"]', false);
        $home->assertSee('"@type":"FAQPage"', false);
        $home->assertSee('property="og:title"', false);
        $home->assertSee('name="twitter:card"', false);

        // Alias routes canonicalize to their primary URLs to prevent duplicate indexing
        $this->get('/profile')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://himatunayatbandung.my.id/tentang-kami">', false);

        $this->get('/donasi')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://himatunayatbandung.my.id/kampanye">', false)
            ->assertSee('"@type":"DonateAction"', false);
    }

    public function test_article_detail_renders_news_article_and_breadcrumb_schema(): void
    {
        config(['seo.site_url' => 'https://himatunayatbandung.my.id']);

        BeritaKegiatan::create([
            'tipe' => 'berita',
            'status' => 'tayang',
            'kategori' => 'Tahfidz',
            'judul' => 'Wisuda Tahfidz Santri Cibiru',
            'slug' => 'wisuda-tahfidz-santri-cibiru',
            'ringkasan' => 'Para santri mengikuti wisuda tahfidz tahunan di asrama Cibiru.',
            'tanggal' => today(),
            'terjadwal_di_kalender' => false,
        ]);

        $response = $this->get('/berita-kegiatan/wisuda-tahfidz-santri-cibiru');

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="https://himatunayatbandung.my.id/berita-kegiatan/wisuda-tahfidz-santri-cibiru">', false);
        $response->assertSee('<meta property="og:type" content="article">', false);
        $response->assertSee('"@type":"NewsArticle"', false);
        $response->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_admin_login_page_is_marked_noindex_nofollow(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }
}
