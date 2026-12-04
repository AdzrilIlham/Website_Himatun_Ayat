<?php

namespace Tests\Feature;

use App\Livewire\User\KampanyeDonasi;
use App\Mail\DonasiDiterimaMail;
use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\User;
use App\Services\QrisDinamisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class KampanyeDonasiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_kampanye_page_can_be_rendered(): void
    {
        $response = $this->get('/kampanye');

        $response->assertStatus(200);
        $response->assertSee('Formulir Donatur');
        $response->assertSee('Donasi Anda');
        $response->assertSee('Membantu Kami');
        $response->assertSee('Hasil Donasi Yang Anda Berikan');
    }

    public function test_user_can_submit_donation_through_livewire(): void
    {
        $kampanye = Kampanye::first();

        Livewire::test(KampanyeDonasi::class)
            ->set('selectedKampanyeId', $kampanye?->id)
            ->set('selectedNominal', 50000)
            ->set('namaDonatur', 'Ahmad Sahroni')
            ->set('noTelepon', '081234567890')
            ->set('email', 'ahmad@example.com')
            ->set('doaHarapan', 'Semoga berkah untuk adik-adik santri.')
            ->call('confirmDonasi')
            ->assertSet('showPaymentModal', true)
            ->assertHasNoErrors();

        $this->assertDatabaseHas('donasi', [
            'nama_donatur' => 'Ahmad Sahroni',
            'nominal' => 50000,
            'no_whatsapp' => '081234567890',
        ]);
    }

    public function test_anonymous_donation_saves_as_orang_baik(): void
    {
        Livewire::test(KampanyeDonasi::class)
            ->assertSee('Rahasiakan Nama Anda Menjadi Orang Baik')
            ->set('isAnonim', true)
            ->assertSet('namaDonatur', 'Orang Baik')
            ->set('selectedNominal', 100000)
            ->set('noTelepon', '081987654321')
            ->set('email', 'hamba@example.com')
            ->call('confirmDonasi')
            ->assertSet('showPaymentModal', true);

        $this->assertDatabaseHas('donasi', [
            'nama_donatur' => 'Orang Baik',
            'nominal' => 100000,
        ]);
    }

    public function test_payment_modal_matches_mockup_and_can_proceed_to_payment_step(): void
    {
        $test = Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Siti Aminah')
            ->set('noTelepon', '081234567890')
            ->set('email', 'siti@example.com')
            ->set('selectedNominal', 50000)
            ->call('confirmDonasi')
            ->assertSet('showPaymentModal', true)
            ->assertSet('paymentStep', 1)
            ->assertSee('Yayasan Himatun')
            ->assertSee('Selesaikan pembayaran anda')
            ->assertSee('ID Pembayaran:')
            ->assertSee('QRIS')
            ->assertSee('Transfer Bank')
            ->assertSee('Rincian Pembayaran')
            ->assertSee('Biaya Donasi')
            ->assertSee('Biaya Admin')
            ->assertSee('Bayar Sekarang');

        // Select Transfer Bank
        $test->call('selectMetodePembayaran', 'Transfer Bank')
            ->assertSet('metodePembayaran', 'Transfer Bank');

        // Click Bayar Sekarang -> Step 2
        $test->call('payNow')
            ->assertSet('paymentStep', 2)
            ->assertSee('Instruksi Pembayaran')
            ->assertSee('Bank BSI')
            ->assertSee('721.919.9827')
            ->assertSee('Yayasan Himatun Ayat Bandung')
            ->assertSee('Nomor Rekening Resmi:')
            ->assertSee('Kembali');

        // Back to step 1
        $test->call('backToStepOne')
            ->assertSet('paymentStep', 1);

        // Close modal
        $test->call('closePaymentModal')
            ->assertSet('showPaymentModal', false);

        $firstPaymentId = $test->get('paymentId');
        $this->assertMatchesRegularExpression('/^DNS-\d{8}-\d{3}$/', $firstPaymentId);

        // Second transaction generates a different payment ID
        $test->call('confirmDonasi')
            ->assertSet('showPaymentModal', true);

        $secondPaymentId = $test->get('paymentId');
        $this->assertMatchesRegularExpression('/^DNS-\d{8}-\d{3}$/', $secondPaymentId);
        $this->assertNotSame($firstPaymentId, $secondPaymentId);
    }

    public function test_active_payment_modal_is_restored_after_page_refresh(): void
    {
        $first = Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Rina Refresh')
            ->set('noTelepon', '081234567890')
            ->set('email', 'rina@example.com')
            ->set('selectedNominal', 60000)
            ->call('confirmDonasi')
            ->call('selectMetodePembayaran', 'Transfer Bank')
            ->call('payNow');

        $paymentId = $first->get('paymentId');
        $expiresAt = $first->get('paymentExpiresAt');
        $donasiId = $first->get('currentDonasi')->id;

        // Simulasi refresh: komponen baru di-mount dengan session yang sama
        Livewire::test(KampanyeDonasi::class)
            ->assertSet('showPaymentModal', true)
            ->assertSet('paymentStep', 2)
            ->assertSet('paymentId', $paymentId)
            ->assertSet('paymentExpiresAt', $expiresAt)
            ->assertSet('metodePembayaran', 'Transfer Bank')
            ->assertSee('721.919.9827');

        $this->assertSame(1, Donasi::where('nama_donatur', 'Rina Refresh')->count());

        // Menutup modal menghapus sesi aktif
        Livewire::test(KampanyeDonasi::class)->call('closePaymentModal');
        Livewire::test(KampanyeDonasi::class)->assertSet('showPaymentModal', false);

        Donasi::whereKey($donasiId)->delete();
    }

    public function test_expired_active_payment_shows_failed_modal_after_refresh(): void
    {
        $component = Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Eko Expired')
            ->set('noTelepon', '081234567890')
            ->set('email', 'eko@example.com')
            ->set('selectedNominal', 20000)
            ->call('confirmDonasi');

        $donasiId = $component->get('currentDonasi')->id;

        session()->put(KampanyeDonasi::ACTIVE_PAYMENT_SESSION_KEY, array_merge(
            session(KampanyeDonasi::ACTIVE_PAYMENT_SESSION_KEY),
            ['expires_at' => now()->subMinute()->timestamp]
        ));

        Livewire::test(KampanyeDonasi::class)
            ->assertSet('showPaymentModal', false)
            ->assertSet('showFailedModal', true);

        $this->assertSame('rejected', Donasi::find($donasiId)->status);
        $this->assertNull(session(KampanyeDonasi::ACTIVE_PAYMENT_SESSION_KEY));

        Donasi::whereKey($donasiId)->delete();
    }

    public function test_qris_dinamis_generates_valid_emvco_payload_and_svg_qr_code(): void
    {
        $service = app(QrisDinamisService::class);

        // Static QRIS CRC16 verification (must match D1A6 from original image)
        $staticWithoutCrc = substr(QrisDinamisService::DEFAULT_STATIC_QRIS, 0, -4);
        $this->assertSame('D1A6', $service->calculateCrc16($staticWithoutCrc));

        // Convert to Dynamic QRIS with nominal Rp 75.000 (Tag 540575000)
        $dynamicPayload = $service->generateDynamicPayload(75000);
        $this->assertStringStartsWith('000201010212', $dynamicPayload);
        $this->assertStringContainsString('5405750005802ID', $dynamicPayload);
        $this->assertStringContainsString('ID1026518070838', $dynamicPayload);
        $this->assertStringContainsString('YAYASAN HIMATUN AYAT BAND', $dynamicPayload);

        // Verify the dynamic CRC16 matches the last 4 chars
        $expectedCrc = $service->calculateCrc16(substr($dynamicPayload, 0, -4));
        $this->assertSame($expectedCrc, substr($dynamicPayload, -4));

        // Verify Step 2 of payment modal renders Dynamic QRIS SVG
        Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Budi Santoso')
            ->set('noTelepon', '081234567890')
            ->set('email', 'budi@example.com')
            ->set('selectedNominal', 75000)
            ->call('confirmDonasi')
            ->call('selectMetodePembayaran', 'QRIS')
            ->call('payNow')
            ->assertSet('paymentStep', 2)
            ->assertSee('YAYASAN HIMATUN AYAT BANDUNG')
            ->assertSee('ID1026518070838')
            ->assertSee('data:image/svg+xml;base64,');
    }

    public function test_dana_terkumpul_does_not_double_count_on_upload_verify_and_reject(): void
    {
        Mail::fake();
        $this->configureCloudinary();

        $kampanye = Kampanye::create([
            'judul' => 'Program Anti Double Count',
            'slug' => 'program-anti-double-count',
            'kategori' => 'Pendidikan & Tahfidz',
            'deskripsi' => 'Deskripsi program pengujian dana terkumpul',
            'target_dana' => 10000000,
            'dana_terkumpul' => 0,
            'status' => 'aktif',
        ]);

        // 1. User konfirmasi donasi & upload bukti transfer (status masih pending)
        Livewire::test(KampanyeDonasi::class)
            ->set('selectedKampanyeId', $kampanye->id)
            ->set('namaDonatur', 'Donatur Satu')
            ->set('noTelepon', '081234567890')
            ->set('email', 'donatur.satu@example.com')
            ->set('selectedNominal', 100000)
            ->call('confirmDonasi')
            ->call('selectMetodePembayaran', 'Transfer Bank')
            ->call('payNow');

        $donasi = Donasi::where('nama_donatur', 'Donatur Satu')->firstOrFail();
        $authorization = $this->postJson(route('donasi.bukti-transfer.upload', $donasi), [
            'bytes' => 1234,
            'mime' => 'image/jpeg',
        ])->assertOk()->json();

        $reference = [
            'id' => $authorization['id'],
            'public_id' => $authorization['parameters']['public_id'],
        ];
        $this->fakeCloudinaryAsset($reference, 'authenticated', [
            'secure_url' => 'https://res.cloudinary.com/test-cloud/image/authenticated/s--bm_APlM0--/v123/'.$reference['public_id'].'.jpg',
        ]);

        Livewire::test(KampanyeDonasi::class)
            ->call('uploadBuktiTransfer', $reference)
            ->assertHasNoErrors();

        // Pastikan saat upload bukti transfer (masih pending), dana_terkumpul TIDAK bertambah
        $this->assertSame('pending', $donasi->fresh()->status);
        $this->assertEquals(0.0, (float) $kampanye->fresh()->dana_terkumpul);

        // 2. Admin memverifikasi donasi -> dana_terkumpul naik tepat 1x (100.000)
        $admin = User::factory()->withTwoFactor()->create();
        $this->actingAs($admin);

        $this->post(route('admin.donasi.verifikasi', $donasi))->assertRedirect();
        $this->assertSame('verified', $donasi->fresh()->status);
        $this->assertEquals(100000.0, (float) $kampanye->fresh()->dana_terkumpul);

        // 3. Jika verifikasi dipanggil dua kali, tidak boleh double increment
        $this->post(route('admin.donasi.verifikasi', $donasi))->assertRedirect();
        $this->assertEquals(100000.0, (float) $kampanye->fresh()->dana_terkumpul);

        // 4. Jika donasi terverifikasi ditolak, dana_terkumpul dikurangi kembali ke 0
        $this->post(route('admin.donasi.tolak', $donasi))->assertRedirect();
        $this->assertSame('rejected', $donasi->fresh()->status);
        $this->assertEquals(0.0, (float) $kampanye->fresh()->dana_terkumpul);
    }

    public function test_email_is_required_and_must_be_valid_on_donation_form(): void
    {
        Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Donatur Tanpa Email')
            ->set('noTelepon', '081234567890')
            ->set('selectedNominal', 50000)
            ->set('email', '')
            ->call('confirmDonasi')
            ->assertHasErrors(['email' => 'required'])
            ->assertSet('showPaymentModal', false);

        $this->assertDatabaseCount('donasi', 0);

        Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Donatur Email Salah')
            ->set('noTelepon', '081234567890')
            ->set('selectedNominal', 50000)
            ->set('email', 'bukan-email')
            ->call('confirmDonasi')
            ->assertHasErrors(['email' => 'email'])
            ->assertSet('showPaymentModal', false);

        $this->assertDatabaseCount('donasi', 0);
    }

    public function test_donation_confirmation_email_is_sent_after_uploading_receipt(): void
    {
        Mail::fake();
        $this->configureCloudinary();

        $kampanye = Kampanye::create([
            'judul' => 'Program Beasiswa Yatim',
            'slug' => 'program-beasiswa-yatim',
            'kategori' => 'Pendidikan',
            'deskripsi' => 'Deskripsi program beasiswa yatim',
            'target_dana' => 10000000,
            'dana_terkumpul' => 0,
            'status' => 'aktif',
        ]);

        $component = Livewire::test(KampanyeDonasi::class)
            ->set('selectedKampanyeId', $kampanye->id)
            ->set('namaDonatur', 'Donatur Konfirmasi')
            ->set('noTelepon', '081234567890')
            ->set('email', '  Donatur.Konfirmasi@Example.COM  ')
            ->set('selectedNominal', 125000)
            ->set('doaHarapan', 'Semoga bermanfaat bagi para santri.')
            ->call('confirmDonasi')
            ->call('selectMetodePembayaran', 'Transfer Bank')
            ->call('payNow');

        Mail::assertNothingSent();

        $donasi = Donasi::where('nama_donatur', 'Donatur Konfirmasi')->firstOrFail();
        $this->assertSame('donatur.konfirmasi@example.com', $donasi->email);

        $authorization = $this->postJson(route('donasi.bukti-transfer.upload', $donasi), [
            'bytes' => 1234,
            'mime' => 'image/jpeg',
        ])->assertOk()->json();

        $reference = [
            'id' => $authorization['id'],
            'public_id' => $authorization['parameters']['public_id'],
        ];
        $this->fakeCloudinaryAsset($reference, 'authenticated', [
            'secure_url' => 'https://res.cloudinary.com/test-cloud/image/authenticated/s--bm_APlM0--/v123/'.$reference['public_id'].'.jpg',
        ]);

        $component->call('uploadBuktiTransfer', $reference)
            ->assertHasNoErrors()
            ->assertSet('showSuccessModal', true)
            ->assertSet('emailNotificationSent', true)
            ->assertSee('donatur.konfirmasi@example.com');

        Mail::assertSent(DonasiDiterimaMail::class, function (DonasiDiterimaMail $mail) use ($donasi): bool {
            return $mail->hasTo('donatur.konfirmasi@example.com')
                && $mail->donasi->is($donasi);
        });
        Mail::assertSentCount(1);
    }

    public function test_donation_confirmation_email_renders_expected_donation_details(): void
    {
        $kampanye = Kampanye::create([
            'judul' => 'Program Nutrisi Santri',
            'slug' => 'program-nutrisi-santri',
            'kategori' => 'Nutrisi',
            'deskripsi' => 'Deskripsi program nutrisi santri',
            'target_dana' => 5000000,
            'dana_terkumpul' => 0,
            'status' => 'aktif',
        ]);

        $donasi = Donasi::create([
            'kode_donasi' => 'DNS-20261129-777',
            'kampanye_id' => $kampanye->id,
            'nama_donatur' => 'Siti Rahmawati',
            'no_whatsapp' => '081234567890',
            'email' => 'siti.rahma@example.com',
            'nominal' => 150000,
            'metode_pembayaran' => 'QRIS',
            'bukti_transfer_path' => 'HimatunAyat/transactions/sample',
            'pesan_doa' => 'Semoga sehat selalu untuk anak-anak asuh.',
            'status' => 'pending',
        ]);

        $mailable = new DonasiDiterimaMail($donasi);
        $mailable->assertHasSubject('Konfirmasi Donasi #DNS-20261129-777 — Yayasan Himatun Ayat Bandung');

        $mailable->assertSeeInHtml('DNS-20261129-777');
        $mailable->assertSeeInHtml('Siti Rahmawati');
        $mailable->assertSeeInHtml('Program Nutrisi Santri');
        $mailable->assertSeeInHtml('Rp 150.000');
        $mailable->assertSeeInHtml('QRIS');
        $mailable->assertSeeInHtml('Semoga sehat selalu untuk anak-anak asuh.');

        $mailable->assertSeeInText('DNS-20261129-777');
        $mailable->assertSeeInText('Siti Rahmawati');
        $mailable->assertSeeInText('Program Nutrisi Santri');
        $mailable->assertSeeInText('Rp 150.000');
        $mailable->assertSeeInText('QRIS');
        $mailable->assertSeeInText('Semoga sehat selalu untuk anak-anak asuh.');
    }

    public function test_receipt_upload_still_succeeds_when_mail_delivery_fails(): void
    {
        $this->configureCloudinary();

        $component = Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Donatur Mail Error')
            ->set('noTelepon', '081234567890')
            ->set('email', 'gagal.kirim@example.com')
            ->set('selectedNominal', 50000)
            ->call('confirmDonasi')
            ->call('selectMetodePembayaran', 'QRIS')
            ->call('payNow');

        $donasi = Donasi::where('nama_donatur', 'Donatur Mail Error')->firstOrFail();

        $authorization = $this->postJson(route('donasi.bukti-transfer.upload', $donasi), [
            'bytes' => 1234,
            'mime' => 'image/jpeg',
        ])->assertOk()->json();

        $reference = [
            'id' => $authorization['id'],
            'public_id' => $authorization['parameters']['public_id'],
        ];
        $this->fakeCloudinaryAsset($reference, 'authenticated', [
            'secure_url' => 'https://res.cloudinary.com/test-cloud/image/authenticated/s--bm_APlM0--/v123/'.$reference['public_id'].'.jpg',
        ]);

        Mail::shouldReceive('to')
            ->once()
            ->with('gagal.kirim@example.com')
            ->andThrow(new \RuntimeException('SMTP unavailable'));

        $component->call('uploadBuktiTransfer', $reference)
            ->assertHasNoErrors()
            ->assertSet('showSuccessModal', true)
            ->assertSet('emailNotificationSent', false);

        $this->assertSame($reference['public_id'], $donasi->fresh()->bukti_transfer_path);
    }

    public function test_doa_harapan_is_limited_to_250_characters(): void
    {
        Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Donatur Doa Panjang')
            ->set('noTelepon', '081234567890')
            ->set('email', 'doa.panjang@example.com')
            ->set('selectedNominal', 50000)
            ->set('doaHarapan', str_repeat('a', 251))
            ->call('confirmDonasi')
            ->assertHasErrors(['doaHarapan' => 'max'])
            ->assertSet('showPaymentModal', false);

        Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Donatur Doa Pas')
            ->set('noTelepon', '081234567890')
            ->set('email', 'doa.pas@example.com')
            ->set('selectedNominal', 50000)
            ->set('doaHarapan', str_repeat('a', 250))
            ->call('confirmDonasi')
            ->assertHasNoErrors()
            ->assertSet('showPaymentModal', true);
    }

    public function test_donation_nominal_exceeding_maximum_is_rejected(): void
    {
        Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Donatur Ekstrem')
            ->set('noTelepon', '081234567890')
            ->set('email', 'ekstrem@example.com')
            ->set('selectedNominal', KampanyeDonasi::MAX_NOMINAL + 1)
            ->call('confirmDonasi')
            ->assertHasErrors(['selectedNominal' => 'max'])
            ->assertSet('showPaymentModal', false);
    }

    public function test_donation_to_non_active_kampanye_is_rejected(): void
    {
        $draft = Kampanye::create([
            'judul' => 'Kampanye Draft',
            'slug' => 'kampanye-draft-sec08',
            'kategori' => 'Kemanusiaan',
            'deskripsi' => 'Deskripsi',
            'target_dana' => 1000000,
            'dana_terkumpul' => 0,
            'status' => 'draft',
        ]);

        Livewire::test(KampanyeDonasi::class)
            ->set('selectedKampanyeId', $draft->id)
            ->set('namaDonatur', 'Donatur Draft')
            ->set('noTelepon', '081234567890')
            ->set('email', 'draft@example.com')
            ->set('selectedNominal', 50000)
            ->call('confirmDonasi')
            ->assertHasErrors(['selectedKampanyeId' => 'exists'])
            ->assertSet('showPaymentModal', false);
    }

    public function test_invalid_payment_method_is_rejected_and_ignored(): void
    {
        Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Donatur Metode Ilegal')
            ->set('noTelepon', '081234567890')
            ->set('email', 'ilegal@example.com')
            ->set('selectedNominal', 50000)
            ->set('metodePembayaran', 'Crypto')
            ->call('confirmDonasi')
            ->assertHasErrors(['metodePembayaran' => 'in'])
            ->assertSet('showPaymentModal', false);

        Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Donatur Valid')
            ->set('noTelepon', '081234567890')
            ->set('email', 'valid@example.com')
            ->set('selectedNominal', 50000)
            ->call('confirmDonasi')
            ->call('selectMetodePembayaran', 'Crypto')
            ->assertSet('metodePembayaran', 'QRIS');
    }

    public function test_program_donasi_dropdown_defaults_to_placeholder_and_styles_donasi_umum_like_other_options(): void
    {
        $kampanye = Kampanye::create([
            'judul' => 'Program Pendidikan Santri',
            'slug' => 'program-pendidikan-santri',
            'kategori' => 'Pendidikan',
            'deskripsi' => 'Deskripsi program pendidikan santri',
            'target_dana' => 5000000,
            'dana_terkumpul' => 0,
            'status' => 'aktif',
        ]);

        // 1. Default mount without query params: unselected with placeholder
        $component = Livewire::test(KampanyeDonasi::class)
            ->assertSet('selectedKampanyeId', null)
            ->assertSet('hasSelectedProgram', false);

        $initialHtml = $component->html();
        $this->assertStringContainsString('Pilih Program Donasi', $initialHtml);
        $this->assertMatchesRegularExpression(
            '/<span class="truncate text-muted-foreground font-normal">\s*Pilih Program Donasi\s*<\/span>/',
            $initialHtml,
        );
        $this->assertStringNotContainsString('aria-selected="true"', $initialHtml);

        // 2. Selecting "Donasi Umum" sets hasSelectedProgram=true and uses dark semibold style (not gray/muted)
        $component->call('selectProgram', null)
            ->assertSet('selectedKampanyeId', null)
            ->assertSet('hasSelectedProgram', true);

        $umumHtml = $component->html();
        $this->assertMatchesRegularExpression(
            '/<span class="truncate text-foreground font-semibold">\s*Donasi Umum\s*<\/span>/',
            $umumHtml,
        );
        $this->assertStringContainsString('aria-selected="true"', $umumHtml);

        // 3. Selecting an active campaign via selectProgram
        $component->call('selectProgram', $kampanye->id)
            ->assertSet('selectedKampanyeId', $kampanye->id)
            ->assertSet('hasSelectedProgram', true);

        $kampanyeHtml = $component->html();
        $this->assertMatchesRegularExpression(
            '/<span class="truncate text-foreground font-semibold">\s*Program Pendidikan Santri\s*<\/span>/',
            $kampanyeHtml,
        );

        // 4. Resetting form clears selection back to placeholder state
        $component->call('resetForm')
            ->assertSet('selectedKampanyeId', null)
            ->assertSet('hasSelectedProgram', false);

        // 5. Deep link ?program=<slug> pre-selects the matching active campaign
        $deepLinkComponent = Livewire::withQueryParams(['program' => $kampanye->slug])
            ->test(KampanyeDonasi::class)
            ->assertSet('selectedKampanyeId', $kampanye->id)
            ->assertSet('hasSelectedProgram', true);

        $this->assertMatchesRegularExpression(
            '/<span class="truncate text-foreground font-semibold">\s*Program Pendidikan Santri\s*<\/span>/',
            $deepLinkComponent->html(),
        );
    }

    public function test_donation_submission_is_rate_limited(): void
    {
        $component = Livewire::test(KampanyeDonasi::class)
            ->set('namaDonatur', 'Donatur Flood')
            ->set('noTelepon', '081234567890')
            ->set('email', 'flood@example.com')
            ->set('selectedNominal', 50000);

        for ($i = 0; $i < 10; $i++) {
            $component->call('confirmDonasi')->assertHasNoErrors();
        }

        $component->call('confirmDonasi')
            ->assertHasErrors(['selectedNominal']);
    }
}
