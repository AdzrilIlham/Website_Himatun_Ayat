<?php

namespace Tests\Feature;

use App\Http\Middleware\EnforceIdleTimeout;
use App\Models\AnakAsuh;
use App\Models\BeritaKegiatan;
use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\PengajuanKegiatan;
use App\Models\PengeluaranOperasional;
use App\Models\PenyaluranDana;
use App\Models\User;
use App\Services\LaporanService;
use App\Services\RealtimeVersionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class RealtimeSyncTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
    }

    public function test_realtime_version_service_bumps_revisions_on_model_mutations(): void
    {
        $versions = app(RealtimeVersionService::class);
        $initial = $versions->revisions();

        $kampanye = Kampanye::create([
            'judul' => 'Kampanye Uji Realtime',
            'slug' => 'kampanye-uji-realtime',
            'kategori' => 'Pendidikan',
            'deskripsi' => 'Deskripsi uji realtime',
            'target_dana' => 5000000,
            'dana_terkumpul' => 0,
            'status' => 'aktif',
        ]);
        $this->assertGreaterThan($initial['kampanye'], $versions->revisions()['kampanye']);

        $donasi = Donasi::create([
            'kampanye_id' => $kampanye->id,
            'nama_donatur' => 'Donatur Realtime',
            'nominal' => 100000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'pending',
        ]);
        $this->assertGreaterThan($initial['donasi'], $versions->revisions()['donasi']);

        $donasiRevBeforePenyaluran = $versions->revisions()['donasi'];
        PenyaluranDana::create([
            'klaster_asnaf' => 'pendidikan',
            'keterangan' => 'SPP Santri',
            'nominal' => 50000,
            'tanggal_penyaluran' => today(),
        ]);
        $this->assertGreaterThan($donasiRevBeforePenyaluran, $versions->revisions()['donasi']);

        $donasiRevBeforeOps = $versions->revisions()['donasi'];
        PengeluaranOperasional::create([
            'kategori' => 'Listrik',
            'keterangan' => 'Listrik Asrama',
            'nominal' => 25000,
            'tanggal_pengeluaran' => today(),
        ]);
        $this->assertGreaterThan($donasiRevBeforeOps, $versions->revisions()['donasi']);

        PengajuanKegiatan::create([
            'nama_pemohon' => 'Komunitas Peduli',
            'nomor_whatsapp' => '081234567890',
            'tanggal' => today()->addDays(5),
            'waktu' => '09.00 - 11.00 WIB',
            'jenis_kegiatan' => 'Santunan & Bakti Sosial',
            'rencana_kegiatan' => 'Santunan dan doa bersama anak asuh.',
            'status' => 'menunggu',
        ]);
        $this->assertGreaterThan($initial['pengajuan'], $versions->revisions()['pengajuan']);

        BeritaKegiatan::factory()->create([
            'judul' => 'Berita Realtime Test',
            'status' => 'tayang',
        ]);
        $this->assertGreaterThan($initial['berita'], $versions->revisions()['berita']);

        AnakAsuh::create([
            'nama_lengkap' => 'Santri Realtime',
            'jenis_kelamin' => 'L',
            'status_asuhan' => 'Aktif',
        ]);
        $this->assertGreaterThan($initial['anak_asuh'], $versions->revisions()['anak_asuh']);

        $donasiRevBeforeDelete = $versions->revisions()['donasi'];
        $donasi->delete();
        $this->assertGreaterThan($donasiRevBeforeDelete, $versions->revisions()['donasi']);
    }

    public function test_admin_realtime_pulse_requires_authentication_and_supports_fast_path_and_new_events(): void
    {
        $this->getJson(route('admin.realtime.pulse'))->assertStatus(401);

        $kampanye = Kampanye::create([
            'judul' => 'Program Pulse',
            'slug' => 'program-pulse',
            'kategori' => 'Sosial',
            'deskripsi' => 'Deskripsi program pulse',
            'target_dana' => 1000000,
            'dana_terkumpul' => 0,
            'status' => 'aktif',
        ]);

        $donasiAwal = Donasi::create([
            'kampanye_id' => $kampanye->id,
            'nama_donatur' => 'Donatur Awal',
            'nominal' => 50000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'pending',
        ]);

        $pengajuanAwal = PengajuanKegiatan::create([
            'nama_pemohon' => 'Pemohon Awal',
            'nomor_whatsapp' => '081234567891',
            'tanggal' => today()->addDays(4),
            'waktu' => '09.00 - 11.00 WIB',
            'jenis_kegiatan' => 'Kunjungan / Silaturahmi Komunitas',
            'rencana_kegiatan' => 'Silaturahmi dengan santri asrama.',
            'status' => 'menunggu',
        ]);

        $first = $this->actingAs($this->admin)
            ->getJson(route('admin.realtime.pulse'))
            ->assertOk()
            ->assertJson([
                'changed' => true,
                'notifications' => [
                    'unread_count' => 2,
                    'pending_donasi_count' => 1,
                    'pending_pengajuan_count' => 1,
                    'latest_donasi_id' => $donasiAwal->id,
                    'latest_pengajuan_id' => $pengajuanAwal->id,
                ],
            ]);

        $version = $first->json('version');
        $this->assertNotEmpty($version);

        // Fast-path when version matches
        $this->actingAs($this->admin)
            ->getJson(route('admin.realtime.pulse', ['v' => $version]))
            ->assertOk()
            ->assertExactJson([
                'changed' => false,
                'version' => $version,
            ]);

        // Create new donation & proposal as public visitors (not the polling admin) after baseline
        Auth::logout();

        $donasiBaru = Donasi::create([
            'kampanye_id' => $kampanye->id,
            'nama_donatur' => 'Fulan Baru',
            'nominal' => 150000,
            'metode_pembayaran' => 'Transfer Bank',
            'status' => 'pending',
        ]);

        $pengajuanBaru = PengajuanKegiatan::create([
            'nama_pemohon' => 'Komunitas Baru',
            'nomor_whatsapp' => '081234567892',
            'tanggal' => today()->addDays(7),
            'waktu' => '13.00 - 15.00 WIB',
            'jenis_kegiatan' => 'Santunan & Bakti Sosial',
            'rencana_kegiatan' => 'Bakti sosial dan makan siang bersama.',
            'status' => 'menunggu',
        ]);

        $delta = $this->actingAs($this->admin)
            ->getJson(route('admin.realtime.pulse', [
                'v' => $version,
                'since_donasi_id' => $donasiAwal->id,
                'since_pengajuan_id' => $pengajuanAwal->id,
            ]))
            ->assertOk()
            ->assertJson([
                'changed' => true,
                'notifications' => [
                    'unread_count' => 4,
                    'pending_donasi_count' => 2,
                    'pending_pengajuan_count' => 2,
                    'latest_donasi_id' => $donasiBaru->id,
                    'latest_pengajuan_id' => $pengajuanBaru->id,
                ],
            ]);

        $newEvents = collect($delta->json('new_events'));
        $this->assertCount(2, $newEvents);
        $this->assertTrue($newEvents->contains(fn (array $ev): bool => $ev['key'] === 'donasi-'.$donasiBaru->id && str_contains($ev['message'], 'Fulan Baru')));
        $this->assertTrue($newEvents->contains(fn (array $ev): bool => $ev['key'] === 'pengajuan-'.$pengajuanBaru->id && str_contains($ev['message'], 'Komunitas Baru')));
    }

    public function test_mark_notifications_read_persists_read_timestamp_and_resets_unread_count(): void
    {
        $this->travelTo(now()->startOfMinute());

        Donasi::create([
            'nama_donatur' => 'Donatur Sebelum Dibaca',
            'nominal' => 50000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'pending',
        ]);

        $service = app(LaporanService::class);
        $this->assertSame(1, $service->getNotifications(8, $this->admin)['unread_count']);

        $this->actingAs($this->admin)
            ->postJson(route('admin.realtime.notifications.read'))
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'unread_count' => 0,
            ]);

        $this->admin->refresh();
        $this->assertNotNull($this->admin->notifications_read_at);
        $this->assertSame(0, $service->getNotifications(8, $this->admin)['unread_count']);

        // New donation arriving later makes unread_count 1 again
        $this->travel(5)->seconds();

        Donasi::create([
            'nama_donatur' => 'Donatur Setelah Dibaca',
            'nominal' => 75000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'pending',
        ]);

        $this->assertSame(1, $service->getNotifications(8, $this->admin)['unread_count']);
    }

    public function test_passive_idle_timeout_does_not_refresh_activity_timestamp_and_returns_401_json_when_expired(): void
    {
        $tenMinutesAgo = time() - 600;

        $this->actingAs($this->admin)
            ->withSession(['last_activity_timestamp' => $tenMinutesAgo])
            ->getJson(route('admin.realtime.pulse'))
            ->assertOk();

        $this->assertAuthenticatedAs($this->admin);
        $this->assertSame($tenMinutesAgo, session('last_activity_timestamp'));

        $expiredTime = time() - (EnforceIdleTimeout::TIMEOUT_SECONDS + 60);

        $this->actingAs($this->admin)
            ->withSession(['last_activity_timestamp' => $expiredTime])
            ->getJson(route('admin.realtime.pulse'))
            ->assertStatus(401)
            ->assertJson([
                'expired' => true,
                'redirect' => route('login'),
            ]);

        $this->assertGuest();
    }

    public function test_admin_realtime_dashboard_returns_expected_structure(): void
    {
        $this->actingAs($this->admin)
            ->getJson(route('admin.realtime.dashboard'))
            ->assertOk()
            ->assertJsonStructure([
                'summary' => [
                    'total_donasi_bulan_ini',
                    'total_anak_asuh_aktif',
                    'kampanye_aktif',
                    'total_donasi_pending',
                    'total_donasi_terverifikasi',
                    'total_transaksi_verified',
                ],
                'chartData' => ['6m', '30d', '1y', 'prev_1y'],
                'distribusiData' => ['labels', 'series', 'percentages', 'colors', 'total_nominal', 'total_donasi'],
                'recentActivities',
                'pengajuanMenunggu',
                'pengajuanMenungguCount',
            ]);
    }

    public function test_public_realtime_endpoints_are_stateless_support_fast_path_and_reflect_updates(): void
    {
        $kampanye = Kampanye::create([
            'judul' => 'Beasiswa Santri Realtime',
            'slug' => 'beasiswa-santri-realtime',
            'kategori' => 'Pendidikan',
            'deskripsi' => 'Deskripsi beasiswa santri realtime',
            'target_dana' => 2000000,
            'dana_terkumpul' => 0,
            'status' => 'aktif',
        ]);

        // 1. Landing endpoint
        $landingFirst = $this->getJson(route('realtime.public.landing'))
            ->assertOk()
            ->assertJson(['changed' => true])
            ->assertJsonStructure([
                'changed',
                'version',
                'impactStats',
                'recentDonors',
                'programUtama',
                'paketKilat',
                'kegiatanMendatang',
                'alokasiDana',
            ]);

        $this->assertEmpty($landingFirst->headers->getCookies());
        $landingVersion = $landingFirst->json('version');

        $this->getJson(route('realtime.public.landing', ['v' => $landingVersion]))
            ->assertOk()
            ->assertExactJson(['changed' => false, 'version' => $landingVersion]);

        // 2. Kampanye endpoint
        $kampanyeFirst = $this->getJson(route('realtime.public.kampanye'))
            ->assertOk()
            ->assertJson(['changed' => true])
            ->assertJsonStructure(['changed', 'version', 'scopes', 'recentDoa', 'kampanyeIds']);

        $kampanyeVersion = $kampanyeFirst->json('version');

        $this->getJson(route('realtime.public.kampanye', ['v' => $kampanyeVersion]))
            ->assertOk()
            ->assertExactJson(['changed' => false, 'version' => $kampanyeVersion]);

        // Verify a donation with prayer -> both landing and kampanye payloads update
        $donasi = Donasi::create([
            'kampanye_id' => $kampanye->id,
            'nama_donatur' => 'Hamba Dermawan',
            'nominal' => 500000,
            'metode_pembayaran' => 'QRIS',
            'pesan_doa' => 'Semoga santri selalu sehat dan sukses.',
            'status' => 'pending',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.donasi.verifikasi', $donasi))
            ->assertRedirect();

        $landingUpdated = $this->getJson(route('realtime.public.landing', ['v' => $landingVersion]))
            ->assertOk()
            ->assertJson(['changed' => true]);
        $this->assertSame('Rp 500.000', $landingUpdated->json('impactStats.total_dana_formatted'));

        $kampanyeUpdated = $this->getJson(route('realtime.public.kampanye', ['v' => $kampanyeVersion]))
            ->assertOk()
            ->assertJson(['changed' => true]);
        $this->assertSame('Hamba Dermawan', $kampanyeUpdated->json('recentDoa.0.nama_donatur'));

        // 3. Kalender endpoint
        $kalenderFirst = $this->getJson(route('realtime.public.kalender'))
            ->assertOk()
            ->assertJson(['changed' => true])
            ->assertJsonStructure(['changed', 'version', 'events']);

        $kalenderVersion = $kalenderFirst->json('version');

        $this->getJson(route('realtime.public.kalender', ['v' => $kalenderVersion]))
            ->assertOk()
            ->assertExactJson(['changed' => false, 'version' => $kalenderVersion]);

        $pengajuan = PengajuanKegiatan::create([
            'nama_pemohon' => 'Yayasan Sahabat',
            'nomor_whatsapp' => '081234567895',
            'tanggal' => today()->addDays(10),
            'waktu' => '09.00 - 11.00 WIB',
            'jenis_kegiatan' => 'Santunan & Bakti Sosial',
            'rencana_kegiatan' => 'Kegiatan santunan bulanan bersama.',
            'status' => 'menunggu',
        ]);

        $kalenderPending = $this->getJson(route('realtime.public.kalender', ['v' => $kalenderVersion]))
            ->assertOk()
            ->assertJson(['changed' => true]);
        $this->assertTrue(collect($kalenderPending->json('events'))->contains(
            fn (array $ev): bool => ($ev['id'] ?? null) === 'pending-'.$pengajuan->id
        ));

        $kalenderPendingVersion = $kalenderPending->json('version');

        $this->actingAs($this->admin)
            ->post(route('admin.pengajuan-kegiatan.setujui', $pengajuan))
            ->assertRedirect();

        $kalenderApproved = $this->getJson(route('realtime.public.kalender', ['v' => $kalenderPendingVersion]))
            ->assertOk()
            ->assertJson(['changed' => true]);
        $this->assertTrue(collect($kalenderApproved->json('events'))->contains(
            fn (array $ev): bool => str_contains((string) ($ev['title'] ?? ''), 'Yayasan Sahabat') && empty($ev['is_pending'])
        ));
    }

    public function test_empty_table_baseline_still_triggers_first_donation_and_pengajuan_toast_and_initial_flag_suppresses_it(): void
    {
        $donasi = Donasi::create([
            'nama_donatur' => 'Donatur Pertama',
            'nominal' => 100000,
            'metode_pembayaran' => 'QRIS',
            'status' => 'pending',
        ]);

        $pengajuan = PengajuanKegiatan::create([
            'nama_pemohon' => 'Komunitas Pertama',
            'nomor_whatsapp' => '081234567899',
            'tanggal' => today()->addDays(6),
            'waktu' => '09.00 - 11.00 WIB',
            'jenis_kegiatan' => 'Santunan & Bakti Sosial',
            'rencana_kegiatan' => 'Santunan anak asuh pertama.',
            'status' => 'menunggu',
        ]);

        // Initial hydration must never trigger toasts for pre-existing records
        $this->actingAs($this->admin)
            ->getJson(route('admin.realtime.pulse', [
                'initial' => 1,
                'since_seq' => 0,
                'since_donasi_id' => 0,
                'since_pengajuan_id' => 0,
            ]))
            ->assertOk()
            ->assertJson([
                'changed' => true,
                'new_events' => [],
            ]);

        // Subsequent poll from empty baseline (0) must detect the first records with rich toast fields
        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.realtime.pulse', [
                'since_seq' => 0,
                'since_donasi_id' => 0,
                'since_pengajuan_id' => 0,
            ]))
            ->assertOk()
            ->assertJson(['changed' => true]);

        $events = collect($response->json('new_events'));
        $this->assertCount(2, $events);

        $donasiEvent = $events->firstWhere('key', 'donasi-'.$donasi->id);
        $this->assertNotNull($donasiEvent);
        $this->assertSame('Donasi Baru Masuk', $donasiEvent['title']);
        $this->assertSame('Perlu Verifikasi', $donasiEvent['badge']);
        $this->assertSame('wallet', $donasiEvent['icon']);
        $this->assertStringContainsString('kelola-donasi', $donasiEvent['url']);

        $pengajuanEvent = $events->firstWhere('key', 'pengajuan-'.$pengajuan->id);
        $this->assertNotNull($pengajuanEvent);
        $this->assertSame('Pengajuan Kegiatan Baru', $pengajuanEvent['title']);
        $this->assertSame('Menunggu ACC', $pengajuanEvent['badge']);
        $this->assertSame('calendar', $pengajuanEvent['icon']);
        $this->assertStringContainsString('pengajuan-kegiatan', $pengajuanEvent['url']);
    }

    public function test_uploading_bukti_transfer_triggers_receipt_notification_toast_event(): void
    {
        $donasi = Donasi::create([
            'nama_donatur' => 'Donatur Upload Bukti',
            'nominal' => 250000,
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer_path' => null,
            'status' => 'pending',
        ]);

        $versions = app(RealtimeVersionService::class);
        $sinceSeq = $versions->latestEventSeq();

        $donasi->update([
            'bukti_transfer_path' => 'HimatunAyat/transactions/bukti-test',
        ]);

        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.realtime.pulse', [
                'since_seq' => $sinceSeq,
                'since_donasi_id' => $donasi->id,
                'since_pengajuan_id' => 0,
            ]))
            ->assertOk()
            ->assertJson(['changed' => true]);

        $receiptEvent = collect($response->json('new_events'))
            ->firstWhere('key', 'donasi-receipt-'.$donasi->id);

        $this->assertNotNull($receiptEvent);
        $this->assertSame('Bukti Transfer Diunggah', $receiptEvent['title']);
        $this->assertSame('Siap Diverifikasi', $receiptEvent['badge']);
        $this->assertSame('receipt', $receiptEvent['icon']);
        $this->assertStringContainsString('Donatur Upload Bukti', $receiptEvent['message']);
    }

    public function test_actor_suppression_prevents_self_toast_but_notifies_other_admins(): void
    {
        $otherAdmin = User::factory()->create();
        $versions = app(RealtimeVersionService::class);
        $sinceSeq = $versions->latestEventSeq();

        $this->actingAs($this->admin);
        $donasi = Donasi::create([
            'nama_donatur' => 'Donatur Input Manual Admin',
            'nominal' => 175000,
            'metode_pembayaran' => 'Transfer Bank (BSI)',
            'status' => 'pending',
        ]);

        // Acting admin does not receive a self-toast for their own action
        $selfPulse = $this->actingAs($this->admin)
            ->getJson(route('admin.realtime.pulse', [
                'since_seq' => $sinceSeq,
                'since_donasi_id' => 0,
                'since_pengajuan_id' => 0,
            ]))
            ->assertOk();

        $this->assertNull(collect($selfPulse->json('new_events'))->firstWhere('key', 'donasi-'.$donasi->id));

        // Another admin idle on dashboard receives the live notification toast
        $otherPulse = $this->actingAs($otherAdmin)
            ->getJson(route('admin.realtime.pulse', [
                'since_seq' => $sinceSeq,
                'since_donasi_id' => 0,
                'since_pengajuan_id' => 0,
            ]))
            ->assertOk();

        $otherEvent = collect($otherPulse->json('new_events'))->firstWhere('key', 'donasi-'.$donasi->id);
        $this->assertNotNull($otherEvent);
        $this->assertSame('Donasi Baru Masuk', $otherEvent['title']);
    }

    public function test_admin_layout_renders_notification_toast_container_and_sound_toggle(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('id="admin-notification-toast-container"', false)
            ->assertSee('data-notif-sound-toggle', false);
    }
}
