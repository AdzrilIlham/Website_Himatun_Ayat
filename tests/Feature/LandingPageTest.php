<?php

namespace Tests\Feature;

use App\Models\AnakAsuh;
use App\Models\BeritaKegiatan;
use App\Models\Donasi;
use App\Models\Kampanye;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_displays_impact_statistics_from_database(): void
    {
        $this->travelTo('2026-11-23 09:00:00');

        $aktifCampaigns = collect(range(1, 5))->map(fn (int $index): Kampanye => $this->createKampanye([
            'judul' => 'Program Aktif '.$index,
            'slug' => 'program-aktif-'.$index,
            'status' => 'aktif',
        ]));

        $this->createKampanye([
            'judul' => 'Program Selesai',
            'slug' => 'program-selesai',
            'status' => 'selesai',
        ]);

        $this->createKampanye([
            'judul' => 'Program Draft',
            'slug' => 'program-draft',
            'status' => 'draft',
        ]);

        Donasi::create([
            'kampanye_id' => $aktifCampaigns[0]->id,
            'nama_donatur' => 'Donatur Pertama',
            'nominal' => 250000000,
            'metode_pembayaran' => 'Transfer Bank (BSI)',
            'status' => 'verified',
        ]);

        Donasi::create([
            'kampanye_id' => $aktifCampaigns[1]->id,
            'nama_donatur' => 'Donatur Kedua',
            'nominal' => 175200000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'verified',
        ]);

        Donasi::create([
            'kampanye_id' => $aktifCampaigns[0]->id,
            'nama_donatur' => 'Donatur Pending',
            'nominal' => 50000000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'pending',
        ]);

        Donasi::create([
            'kampanye_id' => $aktifCampaigns[0]->id,
            'nama_donatur' => 'Donatur Ditolak',
            'nominal' => 25000000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'rejected',
        ]);

        foreach (range(1, 3) as $index) {
            AnakAsuh::create([
                'nama_lengkap' => 'Santri Aktif '.$index,
                'jenis_kelamin' => $index % 2 === 0 ? 'P' : 'L',
                'status_asuhan' => 'Aktif',
            ]);
        }

        AnakAsuh::create([
            'nama_lengkap' => 'Santri Alumni',
            'jenis_kelamin' => 'L',
            'status_asuhan' => 'Alumni',
        ]);

        AnakAsuh::create([
            'nama_lengkap' => 'Santri Non Aktif',
            'jenis_kelamin' => 'P',
            'status_asuhan' => 'Non-Aktif',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertViewHas('impactStats', [
                'tahun_akumulasi' => 2026,
                'total_dana_nominal' => 425200000.0,
                'total_dana_formatted' => 'Rp 425,2 Juta',
                'anak_asuh_aktif' => 3,
                'anak_asuh_formatted' => '3',
                'program_aktif' => 5,
                'program_aktif_formatted' => '5',
            ])
            ->assertSee('Akumulasi s.d. 2026')
            ->assertSee('Total Dana Amanah Terhimpun')
            ->assertSee('data-impact-stat="total-dana">Rp 425,2 Juta</h3>', false)
            ->assertSee('data-impact-stat="anak-asuh">3</h3>', false)
            ->assertSee('data-impact-stat="program-aktif">5</h3>', false)
            ->assertDontSee('Rp. 400 Juta+')
            ->assertDontSee('250+')
            ->assertDontSee('Akumulasi 2025');
    }

    public function test_landing_page_formats_compact_currency_across_thresholds(): void
    {
        $kampanye = $this->createKampanye();

        Donasi::create([
            'kampanye_id' => $kampanye->id,
            'nama_donatur' => 'Donatur Ribuan',
            'nominal' => 750000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'verified',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-impact-stat="total-dana">Rp 750.000</h3>', false);

        Donasi::create([
            'kampanye_id' => $kampanye->id,
            'nama_donatur' => 'Donatur Jutaan Bulat',
            'nominal' => 1250000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'verified',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-impact-stat="total-dana">Rp 2 Juta</h3>', false);

        Donasi::create([
            'kampanye_id' => $kampanye->id,
            'nama_donatur' => 'Donatur Miliar',
            'nominal' => 1498000000,
            'metode_pembayaran' => 'Transfer Bank (BSI)',
            'status' => 'verified',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-impact-stat="total-dana">Rp 1,5 Miliar</h3>', false);
    }

    public function test_landing_page_shows_only_verified_donations_in_the_ticker(): void
    {
        $kampanye = $this->createKampanye();

        Donasi::create([
            'kampanye_id' => $kampanye->id,
            'nama_donatur' => 'Donatur Terverifikasi',
            'nominal' => 50000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'verified',
        ]);

        Donasi::create([
            'kampanye_id' => $kampanye->id,
            'nama_donatur' => 'Donatur Pending',
            'nominal' => 25000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'pending',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Donatur Terverifikasi')
            ->assertSee('Rp50.000')
            ->assertSee('Informasi donasi diperbarui secara berkala setelah proses verifikasi')
            ->assertDontSee('Donatur Pending');
    }

    public function test_landing_page_renders_active_campaigns_with_real_progress_and_links(): void
    {
        $kampanye = $this->createKampanye([
            'judul' => 'Renovasi Ruang Belajar',
            'slug' => 'renovasi-ruang-belajar',
            'target_dana' => 1000000,
            'dana_terkumpul' => 250000,
        ]);

        Donasi::create([
            'kampanye_id' => $kampanye->id,
            'nama_donatur' => 'Hamba Allah',
            'nominal' => 250000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'verified',
        ]);

        $draft = $this->createKampanye([
            'judul' => 'Kampanye Masih Draft',
            'slug' => 'kampanye-masih-draft',
            'status' => 'draft',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Renovasi Ruang Belajar')
            ->assertSee('Rp 250.000')
            ->assertSee('Rp 1.000.000')
            ->assertSee('25%')
            ->assertSee('1 Donatur')
            ->assertSee(route('kampanye.index', ['program' => 'renovasi-ruang-belajar']))
            ->assertDontSee($draft->judul);
    }

    public function test_landing_page_shows_latest_four_published_news_with_their_own_links(): void
    {
        $terbaru = collect(range(0, 4))->map(fn (int $index): BeritaKegiatan => BeritaKegiatan::factory()->create([
            'judul' => 'Kabar Nomor '.$index,
            'tanggal' => today()->subDays($index),
        ]));

        $draft = BeritaKegiatan::factory()->create([
            'judul' => 'Kabar Draft',
            'status' => 'draft',
        ]);

        $mendatang = BeritaKegiatan::factory()->create([
            'judul' => 'Kabar Mendatang',
            'tanggal' => today()->addDay(),
        ]);

        $response = $this->get(route('home'))->assertOk();

        foreach ($terbaru->take(4) as $berita) {
            $response->assertSee($berita->judul);
            $response->assertSee(route('berita-kegiatan.show', $berita->slug));
        }

        $response
            ->assertDontSee($terbaru->last()->judul)
            ->assertDontSee($draft->judul)
            ->assertDontSee($mendatang->judul);
    }

    public function test_landing_page_hero_slides_prioritize_featured_and_latest_published_news_with_cover_images(): void
    {
        $unggulan = BeritaKegiatan::factory()->create([
            'judul' => 'Berita Unggulan Hero',
            'kategori' => 'Pendidikan',
            'lokasi' => 'Cibiru, Bandung',
            'gambar' => 'https://res.cloudinary.com/demo/image/upload/v1/unggulan.jpg',
            'tanggal' => today()->subDays(10),
            'unggulan' => true,
        ]);

        $terbaru1 = BeritaKegiatan::factory()->create([
            'judul' => 'Berita Hero Terbaru Satu',
            'kategori' => 'Gizi & Sembako',
            'lokasi' => 'Bandung',
            'gambar' => 'WisudaKhotmilQuran.png',
            'tanggal' => today(),
            'unggulan' => false,
        ]);

        $terbaru2 = BeritaKegiatan::factory()->create([
            'judul' => 'Berita Hero Terbaru Dua',
            'kategori' => 'Kesehatan',
            'lokasi' => 'Cikutra',
            'gambar' => 'Paket SedekahKilat.png',
            'tanggal' => today()->subDay(),
            'unggulan' => false,
        ]);

        $terbaru3 = BeritaKegiatan::factory()->create([
            'judul' => 'Berita Hero Terbaru Tiga',
            'kategori' => 'Sosial & Kemanusiaan',
            'lokasi' => 'Bandung',
            'gambar' => 'Lomba Balap Makan Kerupuk.png',
            'tanggal' => today()->subDays(2),
            'unggulan' => false,
        ]);

        $terlempar = BeritaKegiatan::factory()->create([
            'judul' => 'Berita Hero Keempat Terlempar',
            'gambar' => 'Renovasi Ruang Belajar.png',
            'tanggal' => today()->subDays(3),
            'unggulan' => false,
        ]);

        $tanpaGambar = BeritaKegiatan::factory()->create([
            'judul' => 'Berita Tanpa Gambar',
            'gambar' => null,
            'tanggal' => today(),
            'unggulan' => true,
        ]);

        $gambarSpasi = BeritaKegiatan::factory()->create([
            'judul' => 'Berita Gambar Spasi',
            'gambar' => '   ',
            'tanggal' => today(),
            'unggulan' => true,
        ]);

        $draft = BeritaKegiatan::factory()->create([
            'judul' => 'Berita Draft Hero',
            'gambar' => 'WisudaKhotmilQuran.png',
            'status' => 'draft',
            'tanggal' => today(),
            'unggulan' => true,
        ]);

        $masaDepan = BeritaKegiatan::factory()->create([
            'judul' => 'Berita Masa Depan Hero',
            'gambar' => 'WisudaKhotmilQuran.png',
            'tanggal' => today()->addDay(),
            'unggulan' => true,
        ]);

        $kalender = BeritaKegiatan::factory()->create([
            'judul' => 'Agenda Kalender Hero',
            'tipe' => 'kegiatan',
            'gambar' => 'WisudaKhotmilQuran.png',
            'tanggal' => today(),
            'unggulan' => true,
            'terjadwal_di_kalender' => true,
        ]);

        $response = $this->get(route('home'))->assertOk();

        $heroSlides = $response->viewData('heroSlides');
        $this->assertCount(4, $heroSlides);

        $this->assertSame([
            [
                'image' => 'https://res.cloudinary.com/demo/image/upload/v1/unggulan.jpg',
                'alt' => $unggulan->judul,
                'eyebrow' => 'Pendidikan • Cibiru, Bandung',
                'caption' => $unggulan->judul,
            ],
            [
                'image' => asset('images/User/WisudaKhotmilQuran.png'),
                'alt' => $terbaru1->judul,
                'eyebrow' => 'Gizi & Sembako • Bandung',
                'caption' => $terbaru1->judul,
            ],
            [
                'image' => asset('images/User/Paket SedekahKilat.png'),
                'alt' => $terbaru2->judul,
                'eyebrow' => 'Kesehatan • Cikutra',
                'caption' => $terbaru2->judul,
            ],
            [
                'image' => asset('images/User/Lomba Balap Makan Kerupuk.png'),
                'alt' => $terbaru3->judul,
                'eyebrow' => 'Sosial & Kemanusiaan • Bandung',
                'caption' => $terbaru3->judul,
            ],
        ], $heroSlides->values()->all());

        $captions = $heroSlides->pluck('caption')->all();
        foreach ([$terlempar, $tanpaGambar, $gambarSpasi, $draft, $masaDepan, $kalender] as $excluded) {
            $this->assertNotContains($excluded->judul, $captions);
        }

        $html = $response->getContent();
        $this->assertStringContainsString('src="https://res.cloudinary.com/demo/image/upload/v1/unggulan.jpg"', $html);
        $this->assertStringContainsString('Pendidikan • Cibiru, Bandung', $html);
        $this->assertStringContainsString($unggulan->judul, $html);

        $this->assertMatchesRegularExpression(
            '/<div class="hero-image-swiper[^>]*>.*?<div class="swiper-wrapper">(.*?)<\/div>\s*<\/div>\s*<\/div>\s*<\/div>/s',
            $html
        );
        preg_match('/<div class="hero-image-swiper[^>]*>(.*?)<!-- Soft subtle sunlit/s', $html, $heroMatch);
        $this->assertNotEmpty($heroMatch);
        $this->assertStringNotContainsString('<a ', $heroMatch[1]);
    }

    public function test_landing_page_hero_slides_render_exact_count_when_fewer_than_four_news_have_images(): void
    {
        BeritaKegiatan::factory()->create([
            'judul' => 'Berita Berfoto Pertama',
            'gambar' => 'WisudaKhotmilQuran.png',
            'tanggal' => today(),
        ]);

        BeritaKegiatan::factory()->create([
            'judul' => 'Berita Berfoto Kedua',
            'gambar' => 'Paket SedekahKilat.png',
            'tanggal' => today()->subDay(),
        ]);

        $response = $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('RUANG BELAJAR CERIA • ASRAMA BANDUNG');

        $heroSlides = $response->viewData('heroSlides');
        $this->assertCount(2, $heroSlides);
        $this->assertSame(['Berita Berfoto Pertama', 'Berita Berfoto Kedua'], $heroSlides->pluck('caption')->all());
    }

    public function test_landing_page_hero_slides_fallback_to_default_images_when_no_published_news_has_image(): void
    {
        BeritaKegiatan::factory()->create([
            'judul' => 'Berita Tayang Tanpa Foto',
            'gambar' => null,
            'tanggal' => today(),
        ]);

        BeritaKegiatan::factory()->create([
            'judul' => 'Berita Draft Berfoto',
            'gambar' => 'WisudaKhotmilQuran.png',
            'status' => 'draft',
            'tanggal' => today(),
        ]);

        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('RUANG BELAJAR CERIA • ASRAMA BANDUNG');

        $heroSlides = $response->viewData('heroSlides');
        $this->assertCount(4, $heroSlides);
        $this->assertSame([
            asset('images/User/WisudaKhotmilQuran.png'),
            asset('images/User/Paket SedekahKilat.png'),
            asset('images/User/Lomba Balap Makan Kerupuk.png'),
            asset('images/User/Renovasi Ruang Belajar.png'),
        ], $heroSlides->pluck('image')->all());
    }

    public function test_landing_page_handles_empty_data_without_errors(): void
    {
        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('Belum ada kabar terbaru')
            ->assertSee('Belum ada agenda kegiatan terjadwal')
            ->assertSee('Belum Ada Data')
            ->assertSee('Belum ada data alokasi penyaluran dana terverifikasi.')
            ->assertDontSee('Paket Donasi Cepat Terarah')
            ->assertDontSee('Ruang Belajar Cikutra')
            ->assertDontSee('Contoh data')
            ->assertSee('data-impact-stat="total-dana">Rp 0</h3>', false)
            ->assertSee('data-impact-stat="anak-asuh">0</h3>', false)
            ->assertSee('data-impact-stat="program-aktif">0</h3>', false)
            ->assertDontSee('Rp. 400 Juta+')
            ->assertDontSee('250+');

        $this->assertCount(0, $response->viewData('kegiatanMendatang'));
        $this->assertSame([
            'badge' => 'Belum Ada Data',
            'center_label' => '0%',
            'items' => [],
        ], $response->viewData('alokasiDana'));
    }

    public function test_landing_page_alokasi_dana_shows_real_percentages_with_fewer_than_four_categories(): void
    {
        $pendidikan = $this->createKampanye([
            'judul' => 'Program Pendidikan',
            'slug' => 'program-pendidikan',
            'kategori' => 'Pendidikan & Tahfidz',
        ]);
        $kemanusiaan = $this->createKampanye([
            'judul' => 'Program Kemanusiaan',
            'slug' => 'program-kemanusiaan',
            'kategori' => 'Kemanusiaan',
        ]);

        Donasi::create([
            'kampanye_id' => $pendidikan->id,
            'nama_donatur' => 'Donatur A',
            'nominal' => 750000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'verified',
        ]);
        Donasi::create([
            'kampanye_id' => $kemanusiaan->id,
            'nama_donatur' => 'Donatur B',
            'nominal' => 250000,
            'metode_pembayaran' => 'Transfer Bank (BSI)',
            'status' => 'verified',
        ]);

        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('Data Terverifikasi')
            ->assertDontSee('Contoh data')
            ->assertDontSee('Operasional Amil');

        $alokasi = $response->viewData('alokasiDana');
        $this->assertSame('Data Terverifikasi', $alokasi['badge']);
        $this->assertSame('100%', $alokasi['center_label']);
        $this->assertCount(2, $alokasi['items']);
        $this->assertSame('Pendidikan & Tahfidz', $alokasi['items'][0]['label']);
        $this->assertSame('75%', $alokasi['items'][0]['percentage_label']);
        $this->assertSame('Kemanusiaan', $alokasi['items'][1]['label']);
        $this->assertSame('25%', $alokasi['items'][1]['percentage_label']);
    }

    public function test_download_laporan_pdf_returns_pdf_and_groups_by_campaign_with_totals(): void
    {
        $kampanyeZ = $this->createKampanye([
            'judul' => 'Zakat Pendidikan',
            'slug' => 'zakat-pendidikan',
        ]);

        $kampanyeA = $this->createKampanye([
            'judul' => 'Beasiswa Yatim',
            'slug' => 'beasiswa-yatim',
        ]);

        Donasi::create([
            'kampanye_id' => $kampanyeZ->id,
            'nama_donatur' => 'Donatur Zakat',
            'nominal' => 150000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'verified',
        ]);

        Donasi::create([
            'kampanye_id' => $kampanyeA->id,
            'nama_donatur' => 'Donatur Beasiswa 1',
            'nominal' => 100000,
            'metode_pembayaran' => 'Transfer Bank',
            'status' => 'verified',
        ]);

        Donasi::create([
            'kampanye_id' => $kampanyeA->id,
            'nama_donatur' => 'Donatur Beasiswa 2',
            'nominal' => 200000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'verified',
        ]);

        Donasi::create([
            'kampanye_id' => $kampanyeA->id,
            'nama_donatur' => 'Donatur Pending',
            'nominal' => 999000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'pending',
        ]);

        // Pastikan endpoint benar-benar menghasilkan response PDF valid
        $pdfResponse = $this->get(route('laporan-keuangan.pdf'));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        // Verifikasi struktur HTML yang dirender ke PDF (per kampanye, per tabel, total per kampanye, dan total keseluruhan)
        $capturedView = null;
        $capturedData = [];

        $mockPdf = \Mockery::mock(\Barryvdh\DomPDF\PDF::class);
        $mockPdf->shouldReceive('setPaper')->once()->with('a4', 'portrait')->andReturnSelf();
        $mockPdf->shouldReceive('download')->once()->andReturn(response('pdf-ok', 200));

        Pdf::shouldReceive('loadView')
            ->once()
            ->andReturnUsing(function (string $view, array $data) use (&$capturedView, &$capturedData, $mockPdf) {
                $capturedView = $view;
                $capturedData = $data;

                return $mockPdf;
            });

        $this->get(route('laporan-keuangan.pdf'))->assertOk();

        $this->assertSame('user.landing-page.laporan-pdf', $capturedView);
        $html = view($capturedView, $capturedData)->render();

        $posBeasiswa = strpos($html, '1. Beasiswa Yatim');
        $posZakat = strpos($html, '2. Zakat Pendidikan');
        $this->assertNotFalse($posBeasiswa);
        $this->assertNotFalse($posZakat);
        $this->assertLessThan($posZakat, $posBeasiswa);

        $this->assertSame(2, substr_count($html, '<table class="data-table">'));
        $this->assertSame(1, substr_count($html, '<table class="rekap-table">'));
        $this->assertStringContainsString('REKAPITULASI TOTAL PER KAMPANYE', $html);
        $this->assertStringContainsString('TOTAL BEASISWA YATIM:', $html);
        $this->assertStringContainsString('Rp300.000', $html);
        $this->assertStringContainsString('TOTAL ZAKAT PENDIDIKAN:', $html);
        $this->assertStringContainsString('Rp150.000', $html);
        $this->assertStringContainsString('TOTAL KESELURUHAN:', $html);
        $this->assertStringContainsString('3 Transaksi', $html);
        $this->assertStringContainsString('Rp450.000', $html);
        $this->assertStringContainsString('085862033063', $html);
        $this->assertStringNotContainsString('+62 812-2334-455', $html);
        $this->assertStringNotContainsString('admin@himatunayat.org', $html);
        $this->assertStringNotContainsString('Donatur Pending', $html);
    }

    public function test_download_laporan_pdf_handles_empty_donations(): void
    {
        $response = $this->get(route('laporan-keuangan.pdf'));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createKampanye(array $overrides = []): Kampanye
    {
        return Kampanye::create(array_replace([
            'judul' => 'Paket Makan & Nutrisi Harian',
            'slug' => 'paket-makan-nutrisi-harian',
            'kategori' => 'Nutrisi',
            'deskripsi' => 'Membantu makan siang bergizi untuk santri binaan.',
            'target_dana' => 15000000,
            'dana_terkumpul' => 0,
            'status' => 'aktif',
        ], $overrides));
    }
}
