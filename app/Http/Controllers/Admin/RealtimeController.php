<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\PengajuanKegiatan;
use App\Services\LaporanService;
use App\Services\RealtimeVersionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class RealtimeController extends Controller
{
    public function __construct(
        protected RealtimeVersionService $versions,
        protected LaporanService $laporan
    ) {}

    /**
     * Fast-path delta pulse for admin topbar notifications, sidebar badges, toast alerts, and active scopes.
     */
    public function pulse(Request $request): JsonResponse
    {
        $user = $request->user();
        $readTs = $user?->notifications_read_at?->timestamp ?? 0;
        $scopes = RealtimeVersionService::SCOPES;
        $version = $this->versions->tokenFor($scopes, 'admin-'.($user?->id ?? 0).'-'.$readTs);

        if ($request->query('v') === $version) {
            return response()->json([
                'changed' => false,
                'version' => $version,
            ]);
        }

        $notifications = $this->laporan->getNotifications(8, $user);
        $newEvents = [];

        $sinceDonasiId = (int) $request->query('since_donasi_id', 0);
        if ($sinceDonasiId > 0 && Schema::hasTable('donasi')) {
            $newDonations = Donasi::query()
                ->where('status', 'pending')
                ->where('id', '>', $sinceDonasiId)
                ->orderBy('id')
                ->take(5)
                ->get(['id', 'nama_donatur', 'nominal', 'metode_pembayaran']);

            foreach ($newDonations as $donasi) {
                $newEvents[] = [
                    'key' => 'donasi-'.$donasi->id,
                    'type' => 'info',
                    'message' => 'Donasi baru Rp'.number_format((float) $donasi->nominal, 0, ',', '.')
                        .' dari '.$donasi->nama_donatur.' ('.$donasi->metode_pembayaran.')',
                ];
            }
        }

        $sincePengajuanId = (int) $request->query('since_pengajuan_id', 0);
        if ($sincePengajuanId > 0 && Schema::hasTable('pengajuan_kegiatans')) {
            $newPengajuans = PengajuanKegiatan::query()
                ->where('status', 'menunggu')
                ->where('id', '>', $sincePengajuanId)
                ->orderBy('id')
                ->take(5)
                ->get(['id', 'nama_pemohon', 'jenis_kegiatan']);

            foreach ($newPengajuans as $pengajuan) {
                $newEvents[] = [
                    'key' => 'pengajuan-'.$pengajuan->id,
                    'type' => 'warning',
                    'message' => 'Pengajuan kegiatan baru dari '.$pengajuan->nama_pemohon.' ('.$pengajuan->jenis_kegiatan.')',
                ];
            }
        }

        return response()->json([
            'changed' => true,
            'version' => $version,
            'scopes' => $this->versions->scopedRevisions($scopes),
            'notifications' => $notifications,
            'new_events' => $newEvents,
        ]);
    }

    /**
     * Persist notification read timestamp for the current administrator.
     */
    public function markNotificationsRead(Request $request): JsonResponse
    {
        $user = $request->user();
        $now = now();

        if ($user) {
            $user->forceFill(['notifications_read_at' => $now])->save();
        }

        $readTs = $user?->notifications_read_at?->timestamp ?? $now->timestamp;
        $version = $this->versions->tokenFor(
            RealtimeVersionService::SCOPES,
            'admin-'.($user?->id ?? 0).'-'.$readTs
        );

        return response()->json([
            'ok' => true,
            'unread_count' => 0,
            'version' => $version,
        ]);
    }

    /**
     * Return fresh dashboard metrics, charts, recent activities, and pending event proposals.
     */
    public function dashboard(): JsonResponse
    {
        $summary = $this->laporan->getDashboardSummary();
        $chartData = $this->laporan->getDonasiChartData();
        $distribusiData = $this->laporan->getDonasiDistribusiData();
        $recentActivities = $this->laporan->getRecentActivities(6);
        $pengajuanData = $this->laporan->getDashboardPengajuanMenunggu();

        $bentrokIds = $pengajuanData['bentrok_ids'];
        $pengajuanItems = $pengajuanData['items']->take(3)->values()->map(function (PengajuanKegiatan $item) use ($bentrokIds): array {
            return [
                'id' => $item->id,
                'nama_pemohon' => $item->nama_pemohon,
                'jenis_kegiatan' => $item->jenis_kegiatan,
                'tanggal_short' => $item->tanggal ? $item->tanggal->format('d M Y') : '-',
                'tanggal_label' => $item->tanggal ? $item->tanggal->translatedFormat('d F Y') : '-',
                'waktu' => $item->waktu,
                'created_at_title' => $item->created_at ? $item->created_at->format('d M Y, H:i').' WIB' : '-',
                'created_at_human' => $item->created_at ? $item->created_at->diffForHumans() : 'Baru saja',
                'is_bentrok' => in_array($item->id, $bentrokIds, true),
            ];
        })->all();

        return response()->json([
            'summary' => $summary,
            'chartData' => $chartData,
            'distribusiData' => $distribusiData,
            'recentActivities' => $recentActivities,
            'pengajuanMenunggu' => $pengajuanItems,
            'pengajuanMenungguCount' => $pengajuanData['items']->count(),
        ]);
    }
}
