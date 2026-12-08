<?php

namespace Database\Seeders;

use App\Models\Sertifikat;
use Illuminate\Database\Seeder;

class SertifikatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sertifikat::firstOrCreate(
            ['nomor' => 'Nomor: AHU-0012596.AH.01.04.Tahun 2022'],
            [
                'judul' => 'Keputusan Menteri Hukum dan HAM RI tentang Pengesahan Badan Hukum Yayasan',
                'deskripsi' => 'Pengesahan Pendirian Badan Hukum Yayasan Himatun Ayat Bandung berkedudukan di Kabupaten Bandung, sesuai Akta Notaris Ginar Mayangsoka, S.H., M.Kn. Nomor 01 tanggal 07 Juni 2022.',
                'badge_text' => 'Kemenkumham RI Sah',
                'badge_variant' => 'success',
                'icon' => 'notary',
                'footer_text' => 'Ditetapkan di Jakarta, 14 Juni 2022 • Daftar Yayasan No. AHU-0018990.AH.01.12.Tahun 2022',
                'sertifikat_path' => 'images/Asset/surat.jpeg',
                'urutan' => 1,
                'is_active' => true,
            ]
        );
    }
}
