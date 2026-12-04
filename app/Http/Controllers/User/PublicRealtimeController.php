<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\BeritaKegiatanController;
use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\Kampanye;
use App\Services\RealtimeVersionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicRealtimeController extends Controller
{
    public function __construct(
        protected RealtimeVersionService $versions
    ) {}

    /**
     * Stateless delta polling endpoint for the public landing page.
     */
    public function landing(Request $request, LandingPageController $landingController): JsonResponse
    {
        $scopes = ['donasi', 'kampanye', 'anak_asuh', 'berita'];
        $version = $this->versions->tokenFor($scopes, 'landing');

        if ($request->query('v') === $version) {
            return response()->json([
                'changed' => false,
                'version' => $version,
            ]);
        }

        $payload = Cache::remember("realtime:payload:landing:{$version}", 30, function () use ($landingController): array {
            $data = $landingController->buildLandingData();

            return [
                'impactStats' => $data['impactStats'],
                'recentDonors' => $data['recentDonors']->values()->all(),
                'programUtama' => $data['programUtama'],
                'paketKilat' => $data['paketKilat']->values()->all(),
                'kegiatanMendatang' => $data['kegiatanMendatang']->values()->all(),
                'alokasiDana' => $data['alokasiDana'],
            ];
        });

        return response()->json([
            'changed' => true,
            'version' => $version,
            ...$payload,
        ]);
    }

    /**
     * Stateless delta polling endpoint for the public campaign & donation page.
     */
    public function kampanye(Request $request): JsonResponse
    {
        $scopes = ['donasi', 'kampanye'];
        $version = $this->versions->tokenFor($scopes, 'kampanye');

        if ($request->query('v') === $version) {
            return response()->json([
                'changed' => false,
                'version' => $version,
            ]);
        }

        $scopedRevisions = $this->versions->scopedRevisions($scopes);

        $payload = Cache::remember("realtime:payload:kampanye:{$version}", 30, function (): array {
            $recentDoa = Donasi::query()
                ->where('status', 'verified')
                ->whereNotNull('pesan_doa')
                ->where('pesan_doa', '!=', '')
                ->latest()
                ->take(12)
                ->get()
                ->map(fn (Donasi $doa): array => [
                    'id' => $doa->id,
                    'nama_donatur' => $doa->nama_donatur,
                    'nominal_formatted' => 'Rp'.number_format((float) $doa->nominal, 2, ',', '.'),
                    'time_ago' => $doa->created_at?->diffForHumans() ?? 'Baru saja',
                    'pesan_doa' => $doa->pesan_doa,
                ])
                ->values()
                ->all();

            $kampanyeIds = Kampanye::query()
                ->where('status', 'aktif')
                ->orderBy('id')
                ->pluck('id')
                ->all();

            return [
                'recentDoa' => $recentDoa,
                'kampanyeIds' => $kampanyeIds,
            ];
        });

        return response()->json([
            'changed' => true,
            'version' => $version,
            'scopes' => $scopedRevisions,
            ...$payload,
        ]);
    }

    /**
     * Stateless delta polling endpoint for the public event calendar page.
     */
    public function kalender(Request $request, BeritaKegiatanController $beritaController): JsonResponse
    {
        $scopes = ['pengajuan', 'berita'];
        $version = $this->versions->tokenFor($scopes, 'kalender');

        if ($request->query('v') === $version) {
            return response()->json([
                'changed' => false,
                'version' => $version,
            ]);
        }

        $payload = Cache::remember("realtime:payload:kalender:{$version}", 30, function () use ($beritaController): array {
            return [
                'events' => $beritaController->buildCalendarEvents(),
            ];
        });

        return response()->json([
            'changed' => true,
            'version' => $version,
            ...$payload,
        ]);
    }
}
