<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DonasiExport;
use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\Kampanye;
use App\Services\LaporanService;
use App\Services\RealtimeVersionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function __construct(
        protected LaporanService $laporanService
    ) {}

    public function index(Request $request)
    {
        $search = $request->query('search');
        $metode = $request->query('metode', 'all');
        $tanggal = $request->query('tanggal');
        $tahun = $request->query('tahun');

        $summary = $this->laporanService->getDashboardSummary();
        $counts = $this->laporanService->getCountByMetode($tanggal, $tahun);
        $donasiPending = $this->laporanService->getPendingDonasi($search, $metode, $tanggal, 5, $tahun);
        $chartData = $this->laporanService->getDonasiChartData();
        $distribusiData = $this->laporanService->getDonasiDistribusiData();
        $recentActivities = $this->laporanService->getRecentActivities(6);
        $notifications = $this->laporanService->getNotifications(8, $request->user());

        $pengajuanData = $this->laporanService->getDashboardPengajuanMenunggu();
        $pengajuanMenunggu = $pengajuanData['items'];
        $tanggalTerjadwal = $pengajuanData['tanggal_terjadwal'];
        $bentrokPengajuanIds = $pengajuanData['bentrok_ids'];

        return view('admin.dashboard', compact(
            'summary',
            'counts',
            'donasiPending',
            'pengajuanMenunggu',
            'tanggalTerjadwal',
            'bentrokPengajuanIds',
            'search',
            'metode',
            'tanggal',
            'tahun',
            'chartData',
            'distribusiData',
            'recentActivities',
            'notifications'
        ));
    }

    public function verifikasi(Donasi $donasi): RedirectResponse
    {
        DB::transaction(function () use ($donasi) {
            $locked = Donasi::lockForUpdate()->findOrFail($donasi->id);
            if ($locked->status === 'verified') {
                return;
            }

            $locked->update([
                'status' => 'verified',
                'diverifikasi_pada' => now(),
            ]);

            if ($locked->kampanye_id) {
                Kampanye::where('id', $locked->kampanye_id)
                    ->increment('dana_terkumpul', (float) $locked->nominal);
            }
        });

        app(RealtimeVersionService::class)->bump('donasi', 'kampanye');

        return back()->with('success', "Donasi #{$donasi->id} atas nama {$donasi->nama_donatur} berhasil diverifikasi.");
    }

    public function tolak(Donasi $donasi): RedirectResponse
    {
        DB::transaction(function () use ($donasi) {
            $locked = Donasi::lockForUpdate()->findOrFail($donasi->id);
            if ($locked->status === 'rejected') {
                return;
            }

            if ($locked->status === 'verified' && $locked->kampanye_id) {
                $kampanye = Kampanye::lockForUpdate()->find($locked->kampanye_id);
                if ($kampanye) {
                    $kampanye->update([
                        'dana_terkumpul' => max(0, (float) $kampanye->dana_terkumpul - (float) $locked->nominal),
                    ]);
                }
            }

            $locked->update([
                'status' => 'rejected',
                'diverifikasi_pada' => now(),
            ]);
        });

        app(RealtimeVersionService::class)->bump('donasi', 'kampanye');

        return back()->with('warning', "Donasi #{$donasi->id} atas nama {$donasi->nama_donatur} telah ditolak.");
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->query('tanggal_awal');
        $endDate = $request->query('tanggal_akhir');
        $filename = 'rekap-donasi-himmatun-ayat-'.now()->format('Ymd-His').'.xlsx';

        return Excel::download(new DonasiExport($startDate, $endDate), $filename);
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->query('tanggal_awal');
        $endDate = $request->query('tanggal_akhir');
        $donasi = $this->laporanService->getLaporanDonasi($startDate, $endDate);
        $summary = [
            'total_donasi_terverifikasi' => (float) $donasi->sum('nominal'),
            'total_transaksi_verified' => $donasi->count(),
        ];

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('donasi', 'summary', 'startDate', 'endDate'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('laporan-donasi-himmatun-ayat-'.now('Asia/Jakarta')->format('Ymd-His').'.pdf');
    }
}
