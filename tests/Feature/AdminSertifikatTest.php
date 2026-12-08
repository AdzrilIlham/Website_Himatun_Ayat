<?php

namespace Tests\Feature;

use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminSertifikatTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_non_admin_cannot_access_sertifikat_admin(): void
    {
        $this->get(route('admin.sertifikat.index'))->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->create(['role' => 'user']));
        $this->get(route('admin.sertifikat.index'))->assertForbidden();
    }

    public function test_admin_can_create_sertifikat_with_uploaded_image_and_it_appears_on_tentang_kami(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $reference = $this->cloudinaryImageReference('sertifikat');

        $response = $this->post(route('admin.sertifikat.store'), [
            'judul' => 'Izin Operasional Lembaga Kesejahteraan Sosial',
            'nomor' => 'Nomor: 460/1234/Dinsos/2026',
            'deskripsi' => 'Sertifikat izin operasional resmi dari Dinas Sosial.',
            'badge_text' => 'Dinsos Terdaftar',
            'badge_variant' => 'success',
            'icon' => 'shield',
            'footer_text' => 'Diterbitkan di Bandung, 2026',
            'urutan' => 1,
            'is_active' => '1',
            'sertifikat' => $reference,
        ]);

        $response->assertRedirect(route('admin.sertifikat.index'));
        $this->assertDatabaseHas('sertifikats', [
            'judul' => 'Izin Operasional Lembaga Kesejahteraan Sosial',
            'nomor' => 'Nomor: 460/1234/Dinsos/2026',
            'is_active' => true,
        ]);

        $sertifikat = Sertifikat::firstOrFail();
        $this->assertNotNull($sertifikat->sertifikat_path);
        $this->assertIsArray($sertifikat->sertifikat_cloudinary);

        $publicResponse = $this->get(route('tentang-kami'));
        $publicResponse->assertOk();
        $publicResponse->assertSee('Izin Operasional Lembaga Kesejahteraan Sosial');
        $publicResponse->assertSee('Nomor: 460/1234/Dinsos/2026');
        $publicResponse->assertSee('Dinsos Terdaftar');
        $publicResponse->assertSee($sertifikat->gambar_url, false);
    }

    public function test_admin_can_update_and_hide_sertifikat_from_public_page(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $sertifikat = Sertifikat::create([
            'judul' => 'Sertifikat Lama',
            'nomor' => 'NO-001',
            'badge_text' => 'Resmi',
            'badge_variant' => 'sage',
            'icon' => 'notary',
            'urutan' => 1,
            'is_active' => true,
        ]);

        $reference = $this->cloudinaryImageReference('sertifikat', $sertifikat->id);

        $response = $this->put(route('admin.sertifikat.update', $sertifikat), [
            'judul' => 'Sertifikat Diperbarui',
            'nomor' => 'NO-002',
            'deskripsi' => 'Deskripsi terbaru.',
            'badge_text' => 'Terverifikasi',
            'badge_variant' => 'success',
            'icon' => 'tax',
            'footer_text' => 'Footer baru',
            'urutan' => 2,
            'sertifikat' => $reference,
            // is_active omitted => hidden
        ]);

        $response->assertRedirect(route('admin.sertifikat.index'));
        $sertifikat->refresh();

        $this->assertSame('Sertifikat Diperbarui', $sertifikat->judul);
        $this->assertFalse($sertifikat->is_active);
        $this->assertNotNull($sertifikat->sertifikat_path);

        $publicResponse = $this->get(route('tentang-kami'));
        $publicResponse->assertOk();
        $publicResponse->assertDontSee('Sertifikat Diperbarui');
        $publicResponse->assertSee('Dokumen legalitas &amp; sertifikat sedang dalam proses pembaruan.', false);
    }

    public function test_admin_can_delete_sertifikat_and_cleanup_cloudinary_asset(): void
    {
        $this->configureCloudinary();
        Http::fake(['https://api.cloudinary.com/v1_1/test-cloud/image/destroy' => Http::response(['result' => 'ok'], 200)]);

        $admin = User::factory()->create();
        $this->actingAs($admin);

        $sertifikat = new Sertifikat;
        $sertifikat->forceFill([
            'judul' => 'Sertifikat Akan Dihapus',
            'badge_text' => 'Resmi',
            'badge_variant' => 'success',
            'icon' => 'document',
            'sertifikat_path' => 'https://res.cloudinary.com/test-cloud/image/upload/v1/himatun-ayat/sertifikat/abc.png',
            'sertifikat_cloudinary' => [
                'public_id' => 'himatun-ayat/sertifikat/abc',
                'type' => 'upload',
            ],
            'urutan' => 1,
            'is_active' => true,
        ])->save();

        $response = $this->delete(route('admin.sertifikat.destroy', $sertifikat));

        $response->assertRedirect(route('admin.sertifikat.index'));
        $this->assertDatabaseMissing('sertifikats', ['id' => $sertifikat->id]);
        Http::assertSent(fn ($request) => str_contains($request->url(), '/image/destroy'));
    }

    public function test_admin_can_search_and_filter_sertifikat(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        Sertifikat::create([
            'judul' => 'SK Kemenkumham RI',
            'badge_text' => 'Sah',
            'badge_variant' => 'success',
            'icon' => 'notary',
            'is_active' => true,
        ]);

        Sertifikat::create([
            'judul' => 'NPWP Yayasan',
            'badge_text' => 'Pajak',
            'badge_variant' => 'sage',
            'icon' => 'tax',
            'is_active' => false,
        ]);

        $this->get(route('admin.sertifikat.index', ['search' => 'Kemenkumham']))
            ->assertOk()
            ->assertSee('SK Kemenkumham RI')
            ->assertDontSee('NPWP Yayasan');

        $this->get(route('admin.sertifikat.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee('NPWP Yayasan')
            ->assertDontSee('SK Kemenkumham RI');
    }

    public function test_tentang_kami_uses_slider_when_active_sertifikats_exceed_five(): void
    {
        for ($i = 1; $i <= 7; $i++) {
            Sertifikat::create([
                'judul' => "Sertifikat Resmi {$i}",
                'badge_text' => 'Resmi',
                'badge_variant' => 'success',
                'icon' => 'notary',
                'urutan' => $i,
                'is_active' => true,
            ]);
        }

        $response = $this->get(route('tentang-kami'));

        $response->assertOk();
        $response->assertSee('totalSlides: 2', false);
        $response->assertSee('(7 total dokumen)', false);
        $response->assertSee('Sertifikat Resmi 1');
        $response->assertSee('Sertifikat Resmi 7');
    }
}
