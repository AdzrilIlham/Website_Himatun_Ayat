YAYASAN HIMATUN AYAT BANDUNG
Konfirmasi Penerimaan Donasi
========================================

Status: Donasi Diterima

Assalamu'alaikum Warahmatullahi Wabarakatuh, {{ $donasi->nama_donatur }}

Jazakumullah Khairan Katsiran. Terima kasih atas kebaikan dan ketulusan Anda. Bukti pembayaran donasi Anda telah kami terima dan tercatat dalam sistem kami untuk segera diverifikasi oleh pengurus Yayasan Himatun Ayat Bandung.

RINCIAN DONASI ANDA
----------------------------------------
ID Pembayaran     : {{ $kodeDonasi }}
Nama Donatur      : {{ $donasi->nama_donatur }}
Program Donasi    : {{ $programDonasi }}
Nominal Donasi    : {{ $nominalFormatted }}
Metode Pembayaran : {{ $donasi->metode_pembayaran }}
Waktu Diterima    : {{ $waktuTransaksi }}
Status            : Bukti Pembayaran Telah Diterima
@if (filled($donasi->pesan_doa))

DOA & HARAPAN ANDA
----------------------------------------
"{{ $donasi->pesan_doa }}"
@endif

Semoga Allah SWT membalas kebaikan Anda dengan pahala yang berlipat ganda, keberkahan rezeki, dan kesehatan yang senantiasa terjaga.

Wassalamu'alaikum Warahmatullahi Wabarakatuh,
Pengurus Yayasan Himatun Ayat Bandung

----------------------------------------
Jalan Cibiru Indah VII RT/RW 04/14, Cibiru Wetan, Kec. Cileunyi,
Kabupaten Bandung, Jawa Barat 40625
WhatsApp Admin: https://wa.me/{{ $whatsappAdmin }}
