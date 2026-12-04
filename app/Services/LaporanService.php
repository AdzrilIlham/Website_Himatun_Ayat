<?php

namespace App\Services;

use App\Http\Controllers\Admin\PengajuanKegiatanController;
use App\Models\AnakAsuh;
use App\Models\BeritaKegiatan;
use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\PengajuanKegiatan;
use App\Models\PengeluaranOperasional;
use App\Models\PenyaluranDana;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LaporanService
{
    /**
     * Get summary metrics for admin dashboard.
     */
    public function getDashboardSummary(): array
    {
        return [
            'total_donasi_bulan_ini' => (float) Donasi::where('status', 'verified')
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->sum('nominal'),
            'total_anak_asuh_aktif' => AnakAsuh::where('status_asuhan', 'Aktif')->count(),
            'kampanye_aktif' => Kampanye::where('status', 'aktif')->count(),
            'total_donasi_pending' => Donasi::where('status', 'pending')->count(),
            'total_donasi_terverifikasi' => (float) Donasi::where('status', 'verified')->sum('nominal'),
            'total_transaksi_verified' => Donasi::where('status', 'verified')->count(),
        ];
    }

    /**
     * Get counts for filter tabs in dashboard.
     */
    public function getCountByMetode(?string $tanggal = null, ?string $tahun = null): array
    {
        $base = Donasi::where('status', 'pending');

        if ($tanggal) {
            $base->whereDate('created_at', Carbon::parse($tanggal));
        } elseif ($tahun && $tahun !== 'all' && is_numeric($tahun)) {
            $base->whereYear('created_at', (int) $tahun);
        }

        $all = (clone $base)->count();
        $transfer = (clone $base)->where(function ($q) {
            $q->where('metode_pembayaran', 'like', '%Transfer%')
                ->orWhere('metode_pembayaran', 'like', '%Bank%');
        })->count();
        $qris = (clone $base)->where('metode_pembayaran', 'like', '%QRIS%')->count();

        return [
            'semua' => $all,
            'transfer_bank' => $transfer,
            'qris_manual' => $qris,
        ];
    }

    /**
     * Get pending donations with search, method, and date filters.
     */
    public function getPendingDonasi(
        ?string $search = null,
        ?string $metode = null,
        ?string $tanggal = null,
        int $perPage = 5,
        ?string $tahun = null
    ): LengthAwarePaginator {
        $query = Donasi::with('kampanye')->where('status', 'pending');

        if ($tanggal) {
            $query->whereDate('created_at', Carbon::parse($tanggal));
        } elseif ($tahun && $tahun !== 'all' && is_numeric($tahun)) {
            $query->whereYear('created_at', (int) $tahun);
        }

        if ($metode && $metode !== 'all') {
            if ($metode === 'transfer_bank') {
                $query->where(function ($q) {
                    $q->where('metode_pembayaran', 'like', '%Transfer%')
                        ->orWhere('metode_pembayaran', 'like', '%Bank%');
                });
            } elseif ($metode === 'qris_manual') {
                $query->where('metode_pembayaran', 'like', '%QRIS%');
            }
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('nama_donatur', 'like', "%{$search}%")
                    ->orWhere('no_whatsapp', 'like', "%{$search}%")
                    ->orWhereHas('kampanye', function ($kq) use ($search) {
                        $kq->where('judul', 'like', "%{$search}%");
                    });
            });
        }

        return $query->latest('id')->paginate($perPage);
    }

    /**
     * Filter verified donations for reporting and export.
     */
    public function getLaporanDonasi(?string $startDate = null, ?string $endDate = null, ?int $kampanyeId = null)
    {
        $query = Donasi::with('kampanye')->where('status', 'verified');

        if ($startDate) {
            $query->whereDate('created_at', '>=', Carbon::parse($startDate));
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', Carbon::parse($endDate));
        }

        if ($kampanyeId) {
            $query->where('kampanye_id', $kampanyeId);
        }

        return $query->latest()->get();
    }

    /**
     * Data grafik pertumbuhan donasi berdasarkan rentang waktu (6 Bulan, 30 Hari, 1 Tahun).
     */
    public function getDonasiChartData(): array
    {
        // 1. Data 6 Bulan Terakhir
        $categories6m = [];
        $nominal6m = [];
        $donatur6m = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $categories6m[] = $month->translatedFormat('M Y');

            $stats = Donasi::where('status', 'verified')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->selectRaw('COALESCE(SUM(nominal), 0) as total_nominal, COUNT(*) as total_donatur')
                ->first();

            $nominal6m[] = (float) ($stats->total_nominal ?? 0);
            $donatur6m[] = (int) ($stats->total_donatur ?? 0);
        }

        // 2. Data 30 Hari Terakhir (Dikelompokkan per 5 hari = 6 titik)
        $categories30d = [];
        $nominal30d = [];
        $donatur30d = [];

        for ($i = 5; $i >= 0; $i--) {
            $endDays = $i * 5;
            $startDays = $endDays + 4;
            $startDate = Carbon::now()->subDays($startDays)->startOfDay();
            $endDate = Carbon::now()->subDays($endDays)->endOfDay();

            $categories30d[] = $startDate->translatedFormat('d M').' - '.$endDate->translatedFormat('d M');

            $stats = Donasi::where('status', 'verified')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->selectRaw('COALESCE(SUM(nominal), 0) as total_nominal, COUNT(*) as total_donatur')
                ->first();

            $nominal30d[] = (float) ($stats->total_nominal ?? 0);
            $donatur30d[] = (int) ($stats->total_donatur ?? 0);
        }

        // 3. Data Tahun Berjalan (12 Bulan)
        $categories1y = [];
        $nominal1y = [];
        $donatur1y = [];
        $currentYear = Carbon::now()->year;

        for ($m = 1; $m <= 12; $m++) {
            $date = Carbon::createFromDate($currentYear, $m, 1);
            $categories1y[] = $date->translatedFormat('M');

            $stats = Donasi::where('status', 'verified')
                ->whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $m)
                ->selectRaw('COALESCE(SUM(nominal), 0) as total_nominal, COUNT(*) as total_donatur')
                ->first();

            $nominal1y[] = (float) ($stats->total_nominal ?? 0);
            $donatur1y[] = (int) ($stats->total_donatur ?? 0);
        }

        // 4. Data Tahun Sebelumnya (12 Bulan)
        $prevYear = $currentYear - 1;
        $categoriesPrev = [];
        $nominalPrev = [];
        $donaturPrev = [];

        for ($m = 1; $m <= 12; $m++) {
            $date = Carbon::createFromDate($prevYear, $m, 1);
            $categoriesPrev[] = $date->translatedFormat('M');

            $stats = Donasi::where('status', 'verified')
                ->whereYear('created_at', $prevYear)
                ->whereMonth('created_at', $m)
                ->selectRaw('COALESCE(SUM(nominal), 0) as total_nominal, COUNT(*) as total_donatur')
                ->first();

            $nominalPrev[] = (float) ($stats->total_nominal ?? 0);
            $donaturPrev[] = (int) ($stats->total_donatur ?? 0);
        }

        return [
            '6m' => [
                'label' => '6 Bulan Terakhir',
                'categories' => $categories6m,
                'nominal' => $nominal6m,
                'donatur' => $donatur6m,
                'total_nominal' => array_sum($nominal6m),
                'total_donatur' => array_sum($donatur6m),
            ],
            '30d' => [
                'label' => '30 Hari Terakhir',
                'categories' => $categories30d,
                'nominal' => $nominal30d,
                'donatur' => $donatur30d,
                'total_nominal' => array_sum($nominal30d),
                'total_donatur' => array_sum($donatur30d),
            ],
            '1y' => [
                'label' => 'Tahun '.$currentYear,
                'categories' => $categories1y,
                'nominal' => $nominal1y,
                'donatur' => $donatur1y,
                'total_nominal' => array_sum($nominal1y),
                'total_donatur' => array_sum($donatur1y),
            ],
            'prev_1y' => [
                'label' => 'Tahun '.$prevYear,
                'categories' => $categoriesPrev,
                'nominal' => $nominalPrev,
                'donatur' => $donaturPrev,
                'total_nominal' => array_sum($nominalPrev),
                'total_donatur' => array_sum($donaturPrev),
            ],
        ];
    }

    /**
     * Data distribusi program/kategori donasi untuk Donut Chart.
     */
    public function getDonasiDistribusiData(): array
    {
        $programs = Donasi::join('kampanye', 'donasi.kampanye_id', '=', 'kampanye.id')
            ->where('donasi.status', 'verified')
            ->selectRaw('kampanye.judul, sum(donasi.nominal) as total_nominal, count(donasi.id) as total_donasi')
            ->groupBy('kampanye.id', 'kampanye.judul')
            ->orderByDesc('total_nominal')
            ->get();

        $totalNominal = (float) $programs->sum('total_nominal');
        if ($totalNominal <= 0) {
            $totalNominal = 1; // cegah division by zero
        }

        $labels = [];
        $series = [];
        $percentages = [];
        // Palet warna kontras & representatif: hijau, biru, oranye, kuning, ungu, teal
        $colors = ['#16a34a', '#2563eb', '#ea580c', '#eab308', '#8b5cf6', '#0d9488'];

        // Ambil top 4 program terbesar, sisanya dikelompokkan ke "Program Lainnya"
        $top4 = $programs->take(4);
        foreach ($top4 as $p) {
            $nom = (float) $p->total_nominal;
            $labels[] = $p->judul;
            $series[] = (float) round($nom, 2);
            $percentages[] = (float) round(($nom / $totalNominal) * 100, 1);
        }

        if ($programs->count() > 4) {
            $otherNominal = (float) $programs->slice(4)->sum('total_nominal');
            if ($otherNominal > 0) {
                $labels[] = 'Program Lainnya';
                $series[] = (float) round($otherNominal, 2);
                $percentages[] = (float) round(($otherNominal / $totalNominal) * 100, 1);
            }
        }

        // Fallback jika belum ada data donasi terverifikasi
        if (empty($series)) {
            $labels = ['Belum Ada Data'];
            $series = [100.0];
            $percentages = [100.0];
            $colors = ['#94a3b8'];
        }

        return [
            'labels' => $labels,
            'series' => $series,
            'percentages' => $percentages,
            'colors' => array_slice($colors, 0, count($series)),
            'total_nominal' => (float) $programs->sum('total_nominal'),
            'total_donasi' => (int) $programs->sum('total_donasi'),
        ];
    }

    /**
     * Mengambil daftar aktivitas terbaru lintas modul (Donasi pending, Doa donatur, Konten).
     */
    public function getRecentActivities(int $limit = 7): array
    {
        try {
            $activities = [];

            // 1. Donasi Pending yang Butuh Verifikasi
            if (Schema::hasTable('donasi')) {
                $pendingDonations = Donasi::with('kampanye')
                    ->where('status', 'pending')
                    ->latest('id')
                    ->take(4)
                    ->get();

                foreach ($pendingDonations as $d) {
                    $activities[] = [
                        'id' => 'donasi-'.$d->id,
                        'type' => 'donasi',
                        'title' => 'Donasi Baru Masuk',
                        'desc' => 'Rp'.number_format($d->nominal, 0, ',', '.').' dari '.$d->nama_donatur.' ('.$d->metode_pembayaran.')',
                        'badge' => 'Perlu Verifikasi',
                        'badge_color' => 'amber',
                        'icon' => 'wallet',
                        'time_ago' => $d->created_at ? $d->created_at->diffForHumans() : 'Baru saja',
                        'timestamp' => $d->created_at ? $d->created_at->timestamp : 0,
                        'url' => route('admin.kelola-donasi.index', ['search' => $d->nama_donatur]),
                    ];
                }

                // 2. Pesan & Doa Donatur Terbaru
                $prayers = Donasi::whereNotNull('pesan_doa')
                    ->where('pesan_doa', '!=', '')
                    ->latest('id')
                    ->take(3)
                    ->get();

                foreach ($prayers as $d) {
                    $activities[] = [
                        'id' => 'doa-'.$d->id,
                        'type' => 'pesan',
                        'title' => 'Pesan & Doa Donatur',
                        'desc' => '“'.Str::limit($d->pesan_doa, 65).'” — '.$d->nama_donatur,
                        'badge' => 'Doa Santri',
                        'badge_color' => 'emerald',
                        'icon' => 'heart',
                        'time_ago' => $d->created_at ? $d->created_at->diffForHumans() : 'Baru saja',
                        'timestamp' => $d->created_at ? $d->created_at->timestamp : 0,
                        'url' => route('admin.kelola-donasi.index', ['search' => $d->nama_donatur]),
                    ];
                }
            }

            // 3. Aktivitas Data Anak Asuh
            if (Schema::hasTable('anak_asuh')) {
                $latestAnakAsuh = AnakAsuh::latest('updated_at')->take(2)->get();
                foreach ($latestAnakAsuh as $a) {
                    $activities[] = [
                        'id' => 'anak-'.$a->id,
                        'type' => 'konten',
                        'title' => 'Data Anak Asuh',
                        'desc' => 'Pembaruan data santri binaan jenjang '.$a->pendidikan_terakhir,
                        'badge' => 'Anak Asuh',
                        'badge_color' => 'blue',
                        'icon' => 'user',
                        'time_ago' => $a->updated_at ? $a->updated_at->diffForHumans() : 'Baru saja',
                        'timestamp' => $a->updated_at ? $a->updated_at->timestamp : 0,
                        'url' => route('admin.anak-asuh.index'),
                    ];
                }
            }

            // 4. Aktivitas CMS Berita
            if (Schema::hasTable('berita_kegiatans')) {
                $latestBerita = BeritaKegiatan::latest('updated_at')->take(2)->get();
                foreach ($latestBerita as $b) {
                    $activities[] = [
                        'id' => 'berita-'.$b->id,
                        'type' => 'konten',
                        'title' => 'Aktivitas Berita',
                        'desc' => 'Artikel: '.Str::limit($b->judul, 45).' ('.(ucfirst($b->status ?? 'Draft')).')',
                        'badge' => 'CMS Berita',
                        'badge_color' => 'purple',
                        'icon' => 'newspaper',
                        'time_ago' => $b->updated_at ? $b->updated_at->diffForHumans() : 'Baru saja',
                        'timestamp' => $b->updated_at ? $b->updated_at->timestamp : 0,
                        'url' => route('admin.berita.index'),
                    ];
                }
            }

            // 5. Pengajuan Kegiatan Menunggu ACC
            if (Schema::hasTable('pengajuan_kegiatans')) {
                $pendingPengajuan = PengajuanKegiatan::where('status', 'menunggu')
                    ->latest('id')
                    ->take(4)
                    ->get();

                foreach ($pendingPengajuan as $p) {
                    $activities[] = [
                        'id' => 'pengajuan-'.$p->id,
                        'type' => 'pengajuan',
                        'title' => 'Pengajuan Kegiatan Baru',
                        'desc' => $p->nama_pemohon.' — '.$p->jenis_kegiatan.' ('.($p->tanggal ? $p->tanggal->translatedFormat('d M Y') : '-').')',
                        'badge' => 'Menunggu ACC',
                        'badge_color' => 'amber',
                        'icon' => 'calendar',
                        'time_ago' => $p->created_at ? $p->created_at->diffForHumans() : 'Baru saja',
                        'timestamp' => $p->created_at ? $p->created_at->timestamp : 0,
                        'url' => route('admin.pengajuan-kegiatan.index', ['status' => 'menunggu']),
                    ];
                }
            }

            // Urutkan berdasarkan timestamp terbaru
            usort($activities, fn ($a, $b) => $b['timestamp'] <=> $a['timestamp']);

            return array_slice($activities, 0, $limit);
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Ringkasan ringan jumlah notifikasi & ID terbaru untuk badge SSR tanpa memuat daftar teks item.
     *
     * @return array{
     *     unread_count: int,
     *     pending_donasi_count: int,
     *     pending_pengajuan_count: int,
     *     latest_donasi_id: int,
     *     latest_pengajuan_id: int
     * }
     */
    public function getNotificationSummary(?User $user = null): array
    {
        try {
            $user ??= auth()->user();
            $readAt = $user?->notifications_read_at;

            $hasDonasiTable = Schema::hasTable('donasi');
            $hasPengajuanTable = Schema::hasTable('pengajuan_kegiatans');

            $pendingDonasiCount = $hasDonasiTable
                ? Donasi::where('status', 'pending')->count()
                : 0;

            $pendingPengajuanCount = $hasPengajuanTable
                ? PengajuanKegiatan::where('status', 'menunggu')->count()
                : 0;

            $unreadDonasi = $hasDonasiTable
                ? Donasi::where('status', 'pending')
                    ->when($readAt, fn ($q) => $q->where('created_at', '>', $readAt))
                    ->count()
                : 0;

            $unreadPengajuan = $hasPengajuanTable
                ? PengajuanKegiatan::where('status', 'menunggu')
                    ->when($readAt, fn ($q) => $q->where('created_at', '>', $readAt))
                    ->count()
                : 0;

            $latestDonasiId = $hasDonasiTable ? (int) (Donasi::max('id') ?? 0) : 0;
            $latestPengajuanId = $hasPengajuanTable ? (int) (PengajuanKegiatan::max('id') ?? 0) : 0;

            return [
                'unread_count' => $unreadDonasi + $unreadPengajuan,
                'pending_donasi_count' => $pendingDonasiCount,
                'pending_pengajuan_count' => $pendingPengajuanCount,
                'latest_donasi_id' => $latestDonasiId,
                'latest_pengajuan_id' => $latestPengajuanId,
            ];
        } catch (\Throwable $e) {
            return [
                'unread_count' => 0,
                'pending_donasi_count' => 0,
                'pending_pengajuan_count' => 0,
                'latest_donasi_id' => 0,
                'latest_pengajuan_id' => 0,
            ];
        }
    }

    /**
     * Ringkasan notifikasi untuk Topbar Notification Dropdown.
     *
     * @return array{
     *     unread_count: int,
     *     pending_donasi_count: int,
     *     pending_pengajuan_count: int,
     *     latest_donasi_id: int,
     *     latest_pengajuan_id: int,
     *     items: array<int, array<string, mixed>>
     * }
     */
    public function getNotifications(int $limit = 8, ?User $user = null): array
    {
        $summary = $this->getNotificationSummary($user);

        try {
            $user ??= auth()->user();
            $readAt = $user?->notifications_read_at;

            $activities = array_map(function (array $item) use ($readAt): array {
                $item['is_unread'] = $readAt
                    ? ($item['timestamp'] > $readAt->timestamp)
                    : in_array($item['type'], ['donasi', 'pengajuan'], true);

                return $item;
            }, $this->getRecentActivities($limit));

            return [
                ...$summary,
                'items' => $activities,
            ];
        } catch (\Throwable $e) {
            return [
                ...$summary,
                'items' => [],
            ];
        }
    }

    /**
     * Ambil pengajuan kegiatan berstatus menunggu ACC beserta deteksi bentrok jadwal.
     *
     * @return array{
     *     items: Collection<int, PengajuanKegiatan>,
     *     bentrok_ids: array<int, int>,
     *     tanggal_terjadwal: array<int, string>
     * }
     */
    public function getDashboardPengajuanMenunggu(): array
    {
        $pengajuanMenunggu = collect();
        $tanggalTerjadwal = [];
        $bentrokPengajuanIds = [];

        PengajuanKegiatan::ensureTableExists();

        if (! Schema::hasTable('pengajuan_kegiatans')) {
            return [
                'items' => $pengajuanMenunggu,
                'bentrok_ids' => $bentrokPengajuanIds,
                'tanggal_terjadwal' => $tanggalTerjadwal,
            ];
        }

        $pengajuanMenunggu = PengajuanKegiatan::query()
            ->where('status', 'menunggu')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $semuaTerjadwal = BeritaKegiatan::query()
            ->where('terjadwal_di_kalender', true)
            ->get(['id', 'tanggal', 'waktu_teks']);

        $tanggalTerjadwal = $semuaTerjadwal
            ->pluck('tanggal')
            ->map(fn ($t) => is_string($t) ? $t : $t->toDateString())
            ->unique()
            ->values()
            ->all();

        foreach ($pengajuanMenunggu as $item) {
            $tglIso = $item->tanggal->toDateString();
            $eventsOnDate = $semuaTerjadwal->filter(
                fn ($ev) => (is_string($ev->tanggal) ? substr($ev->tanggal, 0, 10) : $ev->tanggal->toDateString()) === $tglIso
            );

            if ($eventsOnDate->isEmpty()) {
                continue;
            }

            $newRange = PengajuanKegiatanController::parseTimeRange((string) $item->waktu);
            foreach ($eventsOnDate as $ev) {
                $evRange = PengajuanKegiatanController::parseTimeRange($ev->waktu_teks);
                if (! $newRange || ! $evRange) {
                    $bentrokPengajuanIds[] = $item->id;
                    break;
                }

                $finishesBefore = $newRange['end'] <= ($evRange['start'] - 1);
                $startsAfter = $newRange['start'] >= ($evRange['end'] + 1);
                if (! $finishesBefore && ! $startsAfter) {
                    $bentrokPengajuanIds[] = $item->id;
                    break;
                }
            }
        }

        return [
            'items' => $pengajuanMenunggu,
            'bentrok_ids' => $bentrokPengajuanIds,
            'tanggal_terjadwal' => $tanggalTerjadwal,
        ];
    }

    /**
     * Ringkasan keuangan ZIS, penyaluran klaster asnaf, operasional, dan arus kas untuk Kelola Donasi dan ekspor.
     *
     * @return array{
     *     metrics: array{
     *         total_zis: float,
     *         total_transaksi_zis: int,
     *         nominal_bulan_ini: float,
     *         nominal_bulan_lalu: float,
     *         persen_bulan_lalu: float,
     *         penyaluran_program: float,
     *         total_transaksi_penyaluran: int,
     *         rasio_efektivitas: float,
     *         operasional_hak_milik: float,
     *         total_transaksi_operasional: int,
     *         rasio_operasional: float,
     *         is_within_baznas_limit: bool,
     *         status_baznas: string,
     *         total_pengeluaran: float,
     *         saldo_kas: float
     *     },
     *     klaster_labels: array<string, string>,
     *     asnaf: array<string, mixed>,
     *     penyaluran_list: Collection<int, PenyaluranDana>,
     *     operasional_list: Collection<int, PengeluaranOperasional>,
     *     pemasukan_per_program: Collection<int, array{judul: string, jumlah_transaksi: int, total_nominal: float, persen: float}>
     * }
     */
    public function getRingkasanKeuanganZis(): array
    {
        $totalZis = (float) Donasi::where('status', 'verified')->sum('nominal');
        $totalTransaksiZis = Donasi::where('status', 'verified')->count();

        $totalPenyaluranProgram = (float) PenyaluranDana::sum('nominal');
        $totalTransaksiPenyaluran = PenyaluranDana::count();

        $totalOperasional = (float) PengeluaranOperasional::sum('nominal');
        $totalTransaksiOperasional = PengeluaranOperasional::count();

        $totalPengeluaran = $totalPenyaluranProgram + $totalOperasional;
        $saldoKas = max(0, $totalZis - $totalPenyaluranProgram - $totalOperasional);

        $rasioEfektivitas = $totalZis > 0
            ? round(($totalPenyaluranProgram / $totalZis) * 100, 1)
            : 0.0;

        $rasioOperasional = $totalZis > 0
            ? round(($totalOperasional / $totalZis) * 100, 1)
            : 0.0;

        $isWithinBaznasLimit = $rasioOperasional <= 12.5;
        $statusBaznas = $isWithinBaznasLimit
            ? 'Di bawah batas maks. BAZNAS (12.5%)'
            : 'Melebihi batas maks. BAZNAS (12.5%)';

        $nominalBulanIni = (float) Donasi::where('status', 'verified')
            ->whereMonth('diverifikasi_pada', now()->month)
            ->whereYear('diverifikasi_pada', now()->year)
            ->sum('nominal');

        $nominalBulanLalu = (float) Donasi::where('status', 'verified')
            ->whereMonth('diverifikasi_pada', now()->subMonth()->month)
            ->whereYear('diverifikasi_pada', now()->subMonth()->year)
            ->sum('nominal');

        $persenBulanLalu = $nominalBulanLalu > 0
            ? round((($nominalBulanIni - $nominalBulanLalu) / $nominalBulanLalu) * 100, 1)
            : 0.0;

        $metrics = [
            'total_zis' => $totalZis,
            'total_transaksi_zis' => $totalTransaksiZis,
            'nominal_bulan_ini' => $nominalBulanIni,
            'nominal_bulan_lalu' => $nominalBulanLalu,
            'persen_bulan_lalu' => $persenBulanLalu,
            'penyaluran_program' => $totalPenyaluranProgram,
            'total_transaksi_penyaluran' => $totalTransaksiPenyaluran,
            'rasio_efektivitas' => $rasioEfektivitas,
            'operasional_hak_milik' => $totalOperasional,
            'total_transaksi_operasional' => $totalTransaksiOperasional,
            'rasio_operasional' => $rasioOperasional,
            'is_within_baznas_limit' => $isWithinBaznasLimit,
            'status_baznas' => $statusBaznas,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo_kas' => $saldoKas,
        ];

        $klasterLabels = PenyaluranDana::klasterLabels();

        $klasterRows = PenyaluranDana::select(
            'klaster_asnaf',
            DB::raw('SUM(nominal) as total'),
            DB::raw('COUNT(*) as jumlah_transaksi')
        )
            ->groupBy('klaster_asnaf')
            ->get()
            ->keyBy('klaster_asnaf');

        $totalRealisasi = (float) $klasterRows->sum('total');

        $klasterColors = [
            'pendidikan' => ['bg' => 'bg-brand-700', 'dot' => 'bg-brand-700'],
            'nutrisi' => ['bg' => 'bg-brand-400', 'dot' => 'bg-brand-400'],
            'kesehatan' => ['bg' => 'bg-warning', 'dot' => 'bg-warning'],
            'asrama' => ['bg' => 'bg-muted-foreground', 'dot' => 'bg-muted-foreground'],
            'lainnya' => ['bg' => 'bg-slate-400', 'dot' => 'bg-slate-400'],
        ];

        $asnafBreakdown = [];
        foreach ($klasterLabels as $key => $label) {
            $nominal = isset($klasterRows[$key]) ? (float) $klasterRows[$key]->total : 0.0;
            $jumlahTransaksi = isset($klasterRows[$key]) ? (int) $klasterRows[$key]->jumlah_transaksi : 0;
            $persen = $totalRealisasi > 0 ? (int) round(($nominal / $totalRealisasi) * 100) : 0;
            $persenDesimal = $totalRealisasi > 0 ? round(($nominal / $totalRealisasi) * 100, 1) : 0.0;

            $asnafBreakdown[$key] = [
                'nama' => $label,
                'nominal' => $nominal,
                'jumlah_transaksi' => $jumlahTransaksi,
                'persen' => $persen,
                'persen_desimal' => $persenDesimal,
                'bg' => $klasterColors[$key]['bg'] ?? 'bg-slate-400',
                'dot' => $klasterColors[$key]['dot'] ?? 'bg-slate-400',
            ];
        }

        $asnaf = [
            'total_realisasi' => $totalRealisasi,
            ...$asnafBreakdown,
        ];

        $penyaluranList = PenyaluranDana::latest('tanggal_penyaluran')->latest('id')->get();
        $operasionalList = PengeluaranOperasional::latest('tanggal_pengeluaran')->latest('id')->get();

        $pemasukanPerProgram = Donasi::with('kampanye')
            ->where('status', 'verified')
            ->get()
            ->groupBy('kampanye_id')
            ->map(function (Collection $items) use ($totalZis): array {
                $first = $items->first();
                $totalNominal = (float) $items->sum('nominal');

                return [
                    'judul' => $first?->kampanye?->judul ?? 'Donasi Umum',
                    'jumlah_transaksi' => $items->count(),
                    'total_nominal' => $totalNominal,
                    'persen' => $totalZis > 0 ? round(($totalNominal / $totalZis) * 100, 1) : 0.0,
                ];
            })
            ->sortByDesc('total_nominal')
            ->values();

        return [
            'metrics' => $metrics,
            'klaster_labels' => $klasterLabels,
            'asnaf' => $asnaf,
            'penyaluran_list' => $penyaluranList,
            'operasional_list' => $operasionalList,
            'pemasukan_per_program' => $pemasukanPerProgram,
        ];
    }
}
