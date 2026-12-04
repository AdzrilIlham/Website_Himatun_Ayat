YAYASAN HIMMATUN AYAT BANDUNG
Verifikasi Alamat Email
========================================

Status: Verifikasi Email

Assalamu'alaikum Warahmatullahi Wabarakatuh, {{ $user->name }}

Terima kasih telah mengakses panel Administrator Yayasan Himmatun Ayat Bandung. Silakan konfirmasi kepemilikan alamat email Anda ({{ $user->email }}) melalui tautan berikut:

{!! $actionUrl !!}

INFORMASI VERIFIKASI
----------------------------------------
Tautan verifikasi ini berlaku selama {{ $expireMinutes }} menit. Setelah alamat email terverifikasi, Anda dapat langsung mengakses dashboard administrator dengan perlindungan kode OTP email pada perangkat baru. Jika Anda tidak membuat akun atau tidak merasa meminta verifikasi ini, tidak ada tindakan lanjutan yang diperlukan.

Wassalamu'alaikum Warahmatullahi Wabarakatuh,
Pengurus Yayasan Himmatun Ayat Bandung

----------------------------------------
Sistem Informasi Pengelolaan Yayasan Terpadu
Jalan Cibiru Indah VII RT/RW 04/14, Cibiru Wetan, Kec. Cileunyi,
Kabupaten Bandung, Jawa Barat 40625
WhatsApp Admin: https://wa.me/{{ $whatsappAdmin ?? config('app.whatsapp_admin', '6285862033063') }}
