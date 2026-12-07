YAYASAN HIMMATUN AYAT BANDUNG
Pengaturan Ulang Password
========================================

Status: Keamanan Akun

Assalamu'alaikum Warahmatullahi Wabarakatuh, {{ $user->name }}

Kami menerima permintaan untuk mengatur ulang password pada akun Administrator Anda ({{ $user->email }}). Silakan buka tautan berikut untuk menetapkan password baru yang aman:

{!! $actionUrl !!}

MASA BERLAKU & KEAMANAN AKUN
----------------------------------------
Tautan atur ulang password ini hanya berlaku selama {{ $expireMinutes }} menit dan bersifat sekali pakai. Setelah password berhasil diperbarui, seluruh sesi aktif di perangkat lain akan otomatis dicabut. Jika Anda tidak mengajukan permintaan ini, abaikan email ini dan akun Anda tetap aman.

Wassalamu'alaikum Warahmatullahi Wabarakatuh,
Pengurus Yayasan Himmatun Ayat Bandung

----------------------------------------
Sistem Informasi Pengelolaan Yayasan Terpadu
Jalan Cibiru Indah VII RT/RW 04/14, Cibiru Wetan, Kec. Cileunyi,
Kabupaten Bandung, Jawa Barat 40625
WhatsApp Admin: https://wa.me/{{ $whatsappAdmin ?? config('app.whatsapp_admin', '6285862033063') }}
