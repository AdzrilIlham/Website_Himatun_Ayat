<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use App\Services\CloudinaryImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SertifikatController extends Controller
{
    public const ICON_OPTIONS = [
        'notary' => 'Akta / Notaris',
        'shield' => 'Perisai / Legalitas',
        'tax' => 'Kartu / Pajak / Izin',
        'document' => 'Dokumen Umum',
    ];

    public const BADGE_VARIANTS = [
        'success' => 'Hijau Solid (Utama)',
        'sage' => 'Hijau Sage (Lembut)',
    ];

    public function __construct(
        protected CloudinaryImageService $images
    ) {}

    /**
     * Tampilkan daftar sertifikat & dokumen legalitas lembaga.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $query = Sertifikat::query();

        if ($search) {
            $query->where(function ($q) use ($search): void {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('nomor', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('badge_text', 'like', "%{$search}%");
            });
        }

        if ($status === 'aktif') {
            $query->where('is_active', true);
        } elseif (in_array($status, ['draft', 'nonaktif'], true)) {
            $query->where('is_active', false);
        }

        $sertifikatList = $query->urut()->paginate(10)->withQueryString();

        $stats = [
            'total' => Sertifikat::count(),
            'aktif' => Sertifikat::where('is_active', true)->count(),
            'nonaktif' => Sertifikat::where('is_active', false)->count(),
        ];

        $iconOptions = self::ICON_OPTIONS;
        $badgeVariants = self::BADGE_VARIANTS;

        return view('admin.sertifikat.index', compact(
            'sertifikatList',
            'stats',
            'search',
            'status',
            'iconOptions',
            'badgeVariants'
        ));
    }

    /**
     * Simpan sertifikat baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSertifikat($request);

        $this->images->savePublicImage($request, new Sertifikat, $validated, 'sertifikat', 'sertifikat_path');

        return redirect()->route('admin.sertifikat.index')
            ->with('success', 'Sertifikat / dokumen legalitas berhasil ditambahkan.');
    }

    /**
     * Perbarui data sertifikat.
     */
    public function update(Request $request, Sertifikat $sertifikat): RedirectResponse
    {
        $validated = $this->validateSertifikat($request);

        $this->images->savePublicImage($request, $sertifikat, $validated, 'sertifikat', 'sertifikat_path');

        return redirect()->route('admin.sertifikat.index')
            ->with('success', "Sertifikat '{$sertifikat->judul}' berhasil diperbarui.");
    }

    /**
     * Hapus sertifikat beserta aset gambarnya.
     */
    public function destroy(Sertifikat $sertifikat): RedirectResponse
    {
        $judul = $sertifikat->judul;
        $path = $sertifikat->sertifikat_path;
        $asset = $sertifikat->sertifikat_cloudinary;

        $sertifikat->delete();
        $this->images->deletePublic($path, $asset);

        return redirect()->route('admin.sertifikat.index')
            ->with('success', "Sertifikat '{$judul}' berhasil dihapus.");
    }

    /**
     * Validasi input sertifikat.
     *
     * @return array<string, mixed>
     */
    private function validateSertifikat(Request $request): array
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'nomor' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'badge_text' => ['required', 'string', 'max:100'],
            'badge_variant' => ['required', 'in:success,sage'],
            'icon' => ['required', 'in:notary,shield,tax,document'],
            'footer_text' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
            'sertifikat' => ['nullable', 'array:id,public_id'],
        ], [
            'judul.required' => 'Judul sertifikat / dokumen wajib diisi.',
            'badge_text.required' => 'Teks badge status wajib diisi.',
            'badge_variant.in' => 'Gaya badge tidak valid.',
            'icon.in' => 'Ikon dokumen tidak valid.',
        ]);

        $validated['urutan'] = (int) ($validated['urutan'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
