<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TentangKamiController extends Controller
{
    /**
     * Menampilkan halaman profil & tentang kami lembaga.
     */
    public function index(): View
    {
        $sertifikats = Schema::hasTable('sertifikats')
            ? Sertifikat::aktif()->urut()->get()
            : collect();

        return view('user.tentang-kami.index', [
            'title' => 'Tentang Kami & Legalitas Resmi - Yayasan Himmatun Ayat Bandung',
            'sertifikats' => $sertifikats,
        ]);
    }
}
