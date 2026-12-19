<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use App\Services\SeoService;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TentangKamiController extends Controller
{
    /**
     * Menampilkan halaman profil & tentang kami lembaga.
     */
    public function index(SeoService $seo): View
    {
        $sertifikats = Schema::hasTable('sertifikats')
            ? Sertifikat::aktif()->urut()->get()
            : collect();

        $title = 'Tentang Kami & Legalitas Resmi - Yayasan Himatun Ayat Bandung';

        return view('user.tentang-kami.index', [
            'title' => $title,
            'sertifikats' => $sertifikats,
            'seo' => $seo->make([
                'title' => $title,
                'description' => 'Profil resmi, visi misi, struktur pengurus, dan sertifikat legalitas Yayasan Himatun Ayat Bandung (Panti Asuhan Cibiru Wetan, Bandung).',
                'canonical' => '/tentang-kami',
                'schemas' => [
                    $seo->breadcrumbSchema([
                        ['name' => 'Beranda', 'url' => '/'],
                        ['name' => 'Tentang Kami', 'url' => '/tentang-kami'],
                    ]),
                    $seo->faqSchema(),
                ],
            ]),
        ]);
    }
}
