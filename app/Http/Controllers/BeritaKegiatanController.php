<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\PengajuanKegiatanController as AdminPengajuanController;
use App\Models\BeritaKegiatan;
use App\Models\PengajuanKegiatan;
use App\Services\RealtimeVersionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BeritaKegiatanController extends Controller
{
    /**
     * Bangun daftar event kalender (agenda resmi terjadwal + slot booking menunggu ACC).
     *
     * @return array<int, array<string, mixed>>
     */
    public function buildCalendarEvents(): array
    {
        $hasKalenderColumn = Schema::hasColumn('berita_kegiatans', 'terjadwal_di_kalender');
        $startOfCurrentMonth = now()->startOfMonth()->toDateString();

        $kalenderQuery = BeritaKegiatan::query()
            ->where('status', 'tayang')
            ->where('tipe', 'kegiatan')
            ->whereDate('tanggal', '>=', $startOfCurrentMonth);

        if ($hasKalenderColumn) {
            $kalenderQuery->where('terjadwal_di_kalender', true);
        }

        $calendarEvents = $kalenderQuery
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get()
            ->map(fn (BeritaKegiatan $kegiatan) => $this->formatKalenderKegiatan($kegiatan))
            ->values();

        $pendingEvents = collect();
        PengajuanKegiatan::ensureTableExists();
        if (Schema::hasTable('pengajuan_kegiatans')) {
            $pendingEvents = PengajuanKegiatan::query()
                ->where('status', 'menunggu')
                ->whereDate('tanggal', '>=', $startOfCurrentMonth)
                ->orderBy('tanggal')
                ->orderBy('id')
                ->get()
                ->map(fn (PengajuanKegiatan $pengajuan) => $this->formatPendingPengajuanKalender($pengajuan))
                ->values();
        }

        if ($calendarEvents->isEmpty() && $pendingEvents->isEmpty()) {
            $calendarEvents = collect($this->defaultKalenderKegiatan());
        } else {
            $calendarEvents = $calendarEvents->concat($pendingEvents)->values();
        }

        return $calendarEvents->all();
    }

    /**
     * Menampilkan halaman publik Berita & Kegiatan.
     */
    public function index(RealtimeVersionService $versions)
    {
        $hasKalenderColumn = Schema::hasColumn('berita_kegiatans', 'terjadwal_di_kalender');

        $beritaQuery = BeritaKegiatan::query()->dipublikasikan()->terbaru();
        if ($hasKalenderColumn) {
            $beritaQuery->where('terjadwal_di_kalender', false);
        }

        $daftarBerita = $beritaQuery->get();

        $featuredModel = $daftarBerita->firstWhere('unggulan', true) ?? $daftarBerita->first();

        $featured = $featuredModel ? $this->formatBerita($featuredModel) : null;

        $articles = $daftarBerita
            ->reject(fn (BeritaKegiatan $berita) => $featuredModel && $berita->is($featuredModel))
            ->values()
            ->map(fn (BeritaKegiatan $berita) => $this->formatBerita($berita));

        $calendarEvents = collect($this->buildCalendarEvents());
        $events = $calendarEvents;

        $realtimeKalenderConfig = [
            'url' => route('realtime.public.kalender'),
            'version' => $versions->tokenFor(['pengajuan', 'berita'], 'kalender'),
            'page' => 'kalender',
            'intervalMs' => 2000,
        ];

        return view('user.berita-kegiatan.index', compact('featured', 'articles', 'events', 'calendarEvents', 'realtimeKalenderConfig'));
    }

    /**
     * Simpan pengajuan kegiatan baru dari form publik kalender.
     */
    public function storePengajuan(Request $request)
    {
        $validated = $request->validate([
            'nama_pemohon' => ['required', 'string', 'min:3', 'max:100', 'regex:/[a-zA-Z]/'],
            'nomor_whatsapp' => ['required', 'string', 'regex:/^(\+?628|08)[1-9][0-9\s\-]{7,13}$/'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['required', 'string', 'max:100'],
            'jenis_kegiatan' => ['required', 'string', 'max:150'],
            'rencana_kegiatan' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        PengajuanKegiatan::ensureTableExists();

        $newRange = AdminPengajuanController::parseTimeRange($validated['waktu']);
        $tanggalIso = Carbon::parse($validated['tanggal'])->toDateString();

        $result = DB::transaction(function () use ($validated, $newRange, $tanggalIso) {
            // 1. Cek bentrok dengan agenda yang sudah resmi terjadwal di kalender (jeda minimal 1 jam)
            $scheduledQuery = BeritaKegiatan::query()
                ->where('status', 'tayang')
                ->whereDate('tanggal', $tanggalIso);

            if (Schema::hasColumn('berita_kegiatans', 'terjadwal_di_kalender')) {
                $scheduledQuery->where('terjadwal_di_kalender', true);
            }

            foreach ($scheduledQuery->get(['id', 'judul', 'waktu_teks']) as $ev) {
                $evRange = AdminPengajuanController::parseTimeRange($ev->waktu_teks);
                if (! $newRange || ! $evRange || ! $this->hasMinimumOneHourGap($newRange, $evRange)) {
                    return [
                        'conflict' => true,
                        'message' => 'Maaf, rentang waktu tersebut bentrok dengan agenda yang sudah terjadwal (wajib jeda minimal 1 jam). Silakan pilih jam lain yang tersedia.',
                    ];
                }
            }

            // 2. Cek bentrok dengan pengajuan lain yang sedang menunggu ACC admin (first-come, first-served)
            $pendingSameDate = PengajuanKegiatan::query()
                ->where('status', 'menunggu')
                ->whereDate('tanggal', $tanggalIso)
                ->lockForUpdate()
                ->get(['id', 'waktu', 'jenis_kegiatan']);

            foreach ($pendingSameDate as $pending) {
                $pendingRange = AdminPengajuanController::parseTimeRange($pending->waktu);
                if (! $newRange || ! $pendingRange || ! $this->hasMinimumOneHourGap($newRange, $pendingRange)) {
                    return [
                        'conflict' => true,
                        'message' => 'Maaf, slot jam tersebut sudah dibooking oleh pihak lain dan sedang menunggu ACC admin. Silakan pilih jam lain yang tersedia.',
                    ];
                }
            }

            $pengajuan = PengajuanKegiatan::create([
                ...$validated,
                'tanggal' => $tanggalIso,
                'status' => 'menunggu',
            ]);

            return [
                'conflict' => false,
                'pengajuan' => $pengajuan,
            ];
        });

        if ($result['conflict']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
                'errors' => [
                    'waktu' => [$result['message']],
                ],
            ], 422);
        }

        /** @var PengajuanKegiatan $pengajuan */
        $pengajuan = $result['pengajuan'];

        return response()->json([
            'success' => true,
            'id' => $pengajuan->id,
            'message' => 'Pengajuan kegiatan berhasil disimpan dan slot waktu Anda telah dibooking sambil menunggu ACC admin.',
            'event' => $this->formatPendingPengajuanKalender($pengajuan),
        ]);
    }

    /**
     * Pastikan dua rentang waktu memiliki jeda minimal 1 jam (60 menit).
     *
     * @param  array{start: float, end: float}  $rangeA
     * @param  array{start: float, end: float}  $rangeB
     */
    private function hasMinimumOneHourGap(array $rangeA, array $rangeB): bool
    {
        $finishesBefore = $rangeA['end'] <= ($rangeB['start'] - 1);
        $startsAfter = $rangeA['start'] >= ($rangeB['end'] + 1);

        return $finishesBefore || $startsAfter;
    }

    /**
     * Format pengajuan yang berstatus menunggu ACC menjadi slot ter-booking di kalender publik.
     *
     * @return array<string, mixed>
     */
    private function formatPendingPengajuanKalender(PengajuanKegiatan $pengajuan): array
    {
        return [
            'id' => 'pending-'.$pengajuan->id,
            'date_iso' => $pengajuan->tanggal->toDateString(),
            'day' => (int) $pengajuan->tanggal->format('j'),
            'month' => (int) $pengajuan->tanggal->format('n') - 1,
            'year' => (int) $pengajuan->tanggal->format('Y'),
            'date_formatted' => $pengajuan->tanggal->locale('id')->translatedFormat('l, j F Y'),
            'title' => 'Sudah Dibooking • '.$pengajuan->jenis_kegiatan,
            'badge_title' => 'Dibooking (Menunggu ACC)',
            'organizer' => 'Sudah Dibooking (Menunggu ACC Admin)',
            'time' => $pengajuan->waktu ?: '08.00 - 12.00 WIB',
            'location' => 'Asrama Yayasan Himmatun Ayat Bandung',
            'description' => 'Slot waktu ini sudah dibooking oleh pemohon lain dan sedang menunggu persetujuan (ACC) Admin.',
            'category' => $pengajuan->jenis_kegiatan,
            'is_pending' => true,
            'status_label' => 'Menunggu ACC Admin',
        ];
    }

    /**
     * Format satu berita/kegiatan agar siap dikonsumsi view & Alpine.
     *
     * @return array<string, mixed>
     */
    private function formatBerita(BeritaKegiatan $berita): array
    {
        return [
            'id' => $berita->id,
            'type' => ucfirst($berita->tipe),
            'category' => $berita->kategori,
            'title' => $berita->judul,
            'excerpt' => $berita->ringkasan,
            'date' => $berita->tanggal->locale('id')->translatedFormat('j F Y'),
            'date_iso' => $berita->tanggal->toDateString(),
            'location' => $berita->lokasi,
            'image' => $berita->gambar_url,
            'youtube_url' => $berita->youtube_url,
            'youtube_embed_url' => $berita->youtube_embed_url,
            'has_video' => filled($berita->youtube_embed_url),
            'url' => route('berita-kegiatan.show', $berita->slug),
        ];
    }

    /**
     * Format satu berita/kegiatan untuk halaman detail.
     *
     * @return array<string, mixed>
     */
    private function formatDetail(BeritaKegiatan $berita): array
    {
        return [
            ...$this->formatBerita($berita),
            'slug' => $berita->slug,
            'content_html' => $this->renderContent($berita),
            'tags' => $this->resolveTags($berita),
            'image_caption' => $berita->keterangan_gambar
                ?: 'Dokumentasi Yayasan Himmatun Ayat Bandung',
        ];
    }

    /**
     * Isi artikel. Data lama yang belum memiliki konten tetap mendapat
     * rangkuman yang layak tampil di halaman detail.
     */
    private function renderContent(BeritaKegiatan $berita): string
    {
        if (filled($berita->konten)) {
            return $berita->konten;
        }

        $excerpt = e($berita->ringkasan);
        $category = e(strtolower($berita->kategori));

        return <<<HTML
            <p class="lead">{$excerpt}</p>
            <p>Catatan ini menjadi bagian dari dokumentasi kegiatan {$category} Yayasan Himmatun Ayat Bandung bersama anak asuh dan keluarga binaan. Setiap langkah kecil yang dijalani bersama diharapkan membawa manfaat nyata bagi keseharian mereka.</p>
            <h2>Bersama merawat amanah</h2>
            <p>Dukungan para donatur dan mitra menjadi bagian penting dari keberlangsungan program ini. Amanah yang dititipkan tidak hanya memenuhi kebutuhan sesaat, tetapi juga menemani proses tumbuh dan belajar adik-adik asuh.</p>
            <div class="callout">
                <p class="callout-title">Terima kasih telah menjadi bagian dari kebaikan ini.</p>
                <p class="callout-text">Mari terus menemani langkah kecil mereka menuju masa depan yang lebih baik.</p>
            </div>
            HTML;
    }

    /**
     * @return array<int, string>
     */
    private function resolveTags(BeritaKegiatan $berita): array
    {
        $tags = $berita->tags ?: [$berita->kategori, ucfirst($berita->tipe), 'Anak Asuh'];

        return array_values(array_unique(array_filter($tags)));
    }

    /**
     * Format satu kegiatan dari tabel berita_kegiatans untuk Kalender Kegiatan.
     *
     * @return array<string, mixed>
     */
    private function formatKalenderKegiatan(BeritaKegiatan $kegiatan): array
    {
        $waktu = $kegiatan->waktu_teks;

        if (blank($waktu) && ($kegiatan->waktu_mulai || $kegiatan->waktu_selesai)) {
            $mulai = $kegiatan->waktu_mulai
                ? substr(str_replace(':', '.', (string) $kegiatan->waktu_mulai), 0, 5)
                : '';
            $selesai = $kegiatan->waktu_selesai
                ? substr(str_replace(':', '.', (string) $kegiatan->waktu_selesai), 0, 5)
                : '';
            $waktu = trim($mulai.($mulai && $selesai ? '–' : '').$selesai).' WIB';
        }

        $deskripsi = filled($kegiatan->ringkasan)
            ? $kegiatan->ringkasan
            : trim(strip_tags((string) $kegiatan->konten));

        $badgeTitle = Str::contains($kegiatan->judul, ' & ')
            ? trim(Str::before($kegiatan->judul, ' & '))
            : Str::limit($kegiatan->judul, 18, '');

        return [
            'id' => $kegiatan->id,
            'date_iso' => $kegiatan->tanggal->toDateString(),
            'day' => (int) $kegiatan->tanggal->format('j'),
            'month' => (int) $kegiatan->tanggal->format('n') - 1,
            'year' => (int) $kegiatan->tanggal->format('Y'),
            'date_formatted' => $kegiatan->tanggal->locale('id')->translatedFormat('l, j F Y'),
            'title' => $kegiatan->judul,
            'badge_title' => $badgeTitle,
            'organizer' => $kegiatan->penyelenggara ?: 'Pengurus Yayasan Himmatun Ayat Bandung',
            'time' => $waktu ?: '09.00–12.00 WIB',
            'location' => $kegiatan->lokasi ?: 'Asrama Cibiru, Bandung',
            'description' => $deskripsi,
            'category' => $kegiatan->kategori,
        ];
    }

    /**
     * Fallback data kalender pada bulan berjalan jika migrasi/seeder terbaru belum dijalankan.
     *
     * @return array<int, array<string, mixed>>
     */
    private function defaultKalenderKegiatan(): array
    {
        $currentMonth = now()->startOfMonth();
        $date12 = $currentMonth->copy()->day(12);
        $date19 = $currentMonth->copy()->day(19);
        $date25 = $currentMonth->copy()->day(25);

        return [
            [
                'id' => 101,
                'date_iso' => $date12->toDateString(),
                'day' => 12,
                'month' => (int) $date12->format('n') - 1,
                'year' => (int) $date12->format('Y'),
                'date_formatted' => $date12->locale('id')->translatedFormat('l, j F Y'),
                'title' => 'Khotmil Quran & Doa Bersama Santri',
                'badge_title' => 'Khotmil Quran',
                'organizer' => 'Pengurus Asrama & Pembimbing Tahfidz',
                'time' => '08.00–11.00 WIB',
                'location' => 'Asrama Cibiru, Bandung',
                'description' => "Majelis khataman Al-Qur'an bulanan bersama seluruh santri asuh, pembimbing tahfidz, serta pembacaan doa keberkahan bagi para donatur dan muhsinin.",
                'category' => 'Tahfidz Quran',
            ],
            [
                'id' => 102,
                'date_iso' => $date19->toDateString(),
                'day' => 19,
                'month' => (int) $date19->format('n') - 1,
                'year' => (int) $date19->format('Y'),
                'date_formatted' => $date19->locale('id')->translatedFormat('l, j F Y'),
                'title' => 'Doa Bersama & Santunan Bulanan Santri',
                'badge_title' => 'Doa Bersama',
                'organizer' => 'HIMA RPL UPI Cibiru',
                'time' => '13.30–15.00 WIB',
                'location' => 'Asrama Cibiru, Bandung',
                'description' => 'Silaturahmi berkah bersama seluruh anak asuh, pembacaan tahlil & istighotsah bersama, tausiyah santapan rohani, serta penyaluran santunan amanah donatur.',
                'category' => 'Sosial',
            ],
            [
                'id' => 103,
                'date_iso' => $date25->toDateString(),
                'day' => 25,
                'month' => (int) $date25->format('n') - 1,
                'year' => (int) $date25->format('Y'),
                'date_formatted' => $date25->locale('id')->translatedFormat('l, j F Y'),
                'title' => 'Kelas Relawan & Inspirasi Profesi',
                'badge_title' => 'Kelas Relawan',
                'organizer' => 'Komunitas Relawan Muda Bandung',
                'time' => '09.00–12.00 WIB',
                'location' => 'Ruang Belajar Cibiru, Bandung',
                'description' => 'Berbagi cerita profesi, pendampingan belajar interaktif, dan sesi motivasi kreatif bersama kakak-kakak relawan untuk menumbuhkan cita-cita anak asuh.',
                'category' => 'Pendidikan',
            ],
        ];
    }

    public function show(BeritaKegiatan $beritaKegiatan)
    {
        abort_unless($beritaKegiatan->status === 'tayang' && $beritaKegiatan->tanggal->lte(today()), 404);
        $article = $this->formatDetail($beritaKegiatan);

        $related = BeritaKegiatan::query()
            ->dipublikasikan()
            ->where('terjadwal_di_kalender', false)
            ->terbaru()
            ->whereKeyNot($beritaKegiatan->getKey())
            ->take(3)
            ->get()
            ->map(fn (BeritaKegiatan $berita) => $this->formatBerita($berita));

        return view('user.berita-kegiatan.show', [
            'article' => $article,
            'related' => $related,
            'title' => $beritaKegiatan->judul.' — Yayasan Himmatun Ayat Bandung',
        ]);
    }
}
