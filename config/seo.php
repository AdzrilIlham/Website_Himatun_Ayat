<?php

return [
    'site_url' => rtrim((string) env('SEO_SITE_URL', 'https://himatunayatbandung.my.id'), '/'),

    'site_name' => 'Yayasan Himatun Ayat Bandung',
    'short_name' => 'Yayasan Himatun Ayat',

    'alternate_names' => [
        'Yayasan Himmatun Ayat Bandung',
        'Panti Asuhan Himatun Ayat Bandung',
        'Panti Asuhan Himmatun Ayat Bandung',
        'Panti Asuhan Cibiru Bandung',
        'Himatun Ayat Bandung',
    ],

    'default_title' => 'Yayasan Himatun Ayat Bandung - Panti Asuhan & Donasi Anak Yatim Dhuafa',
    'default_description' => 'Yayasan Himatun Ayat Bandung adalah panti asuhan dan lembaga sosial resmi di Cibiru Wetan, Bandung yang membina anak yatim, piatu, dan dhuafa dengan transparansi donasi penuh.',

    'default_keywords' => [
        'Yayasan Himatun Ayat Bandung',
        'Yayasan Himmatun Ayat Bandung',
        'Panti Asuhan Bandung',
        'Panti Asuhan Cibiru',
        'Donasi Anak Yatim Bandung',
        'Sedekah Yatim Dhuafa',
        'Santunan Anak Yatim Bandung',
        'Transparansi Donasi Yayasan',
    ],

    'default_image' => '/images/User/potopalingatas.png',
    'logo' => '/favicon.png',

    'locale' => 'id_ID',
    'language' => 'id',

    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION', '-hKzzLsT_1QiZL0RC4UvZ-PYfh_GwD-pL_wj2_W9amM'),

    'organization' => [
        'phone' => '+62-858-6203-3063',
        'whatsapp_url' => 'https://wa.me/6285862033063',
        'instagram_url' => 'https://instagram.com/himmatunayatbandung',
        'maps_url' => 'https://maps.app.goo.gl/5j7UoZBBhcgF8DQVA',
        'address' => [
            'street' => 'Jalan Cibiru Indah VII RT/RW 04/14, Cibiru Wetan, Kec. Cileunyi',
            'locality' => 'Bandung',
            'region' => 'Jawa Barat',
            'postal_code' => '40625',
            'country' => 'ID',
        ],
        'bank_account' => 'Bank Syariah Indonesia (BSI) 721.919.9827 a.n. Yayasan Himatun Ayat Bandung',
    ],

    'faqs' => [
        [
            'question' => 'Apa itu Yayasan Himatun Ayat Bandung?',
            'answer' => 'Yayasan Himatun Ayat Bandung (juga dikenal sebagai Yayasan Himmatun Ayat Bandung) adalah lembaga sosial dan panti asuhan resmi di Cibiru Wetan, Bandung yang berfokus pada pengasuhan, pendidikan, pembinaan akhlak karimah, serta pemenuhan kebutuhan anak yatim, piatu, dan dhuafa.',
        ],
        [
            'question' => 'Di mana alamat Panti Asuhan Yayasan Himatun Ayat Bandung?',
            'answer' => 'Yayasan Himatun Ayat Bandung beralamat di Jalan Cibiru Indah VII RT/RW 04/14, Cibiru Wetan, Kecamatan Cileunyi, Kabupaten Bandung, Jawa Barat 40625. Lokasi juga dapat diakses melalui Google Maps resmi yayasan.',
        ],
        [
            'question' => 'Bagaimana cara berdonasi ke Yayasan Himatun Ayat Bandung?',
            'answer' => 'Donasi dapat disalurkan secara online melalui halaman Program Donasi di website resmi himatunayatbandung.my.id menggunakan QRIS Dinamis atau Transfer Bank Syariah Indonesia (BSI) nomor rekening 721.919.9827 atas nama Yayasan Himatun Ayat Bandung.',
        ],
        [
            'question' => 'Apakah pengelolaan dana donasi di Yayasan Himatun Ayat Bandung transparan?',
            'answer' => 'Ya. Yayasan Himatun Ayat Bandung menyediakan laporan transparansi dana secara real-time di website resmi, termasuk ringkasan donasi terverifikasi, alokasi penyaluran dana, dan laporan keuangan PDF yang dapat diunduh publik kapan saja.',
        ],
        [
            'question' => 'Bagaimana cara mengajukan kunjungan atau kegiatan santunan di Yayasan Himatun Ayat Bandung?',
            'answer' => 'Masyarakat, komunitas, maupun instansi dapat melihat jadwal kosong dan mengajukan kunjungan atau kegiatan santunan langsung melalui fitur Kalender Kegiatan di halaman Berita & Kegiatan, atau menghubungi admin via WhatsApp di 085862033063.',
        ],
    ],
];
