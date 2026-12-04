YAYASAN HIMMATUN AYAT BANDUNG
Undangan Administrator Baru
========================================

Status: Undangan Administrator

Assalamu'alaikum Warahmatullahi Wabarakatuh, {{ $user->name }}

Selamat bergabung di tim pengelola Yayasan Himmatun Ayat Bandung.
Akun Administrator Anda telah dibuatkan @if (filled($invitedByName))oleh {{ $invitedByName }} @endif untuk mengakses Sistem Informasi Pengelolaan Yayasan Terpadu.

RINGKASAN AKUN ADMINISTRATOR
----------------------------------------
Nama Lengkap : {{ $user->name }}
Alamat Email : {{ $user->email }}
Peran Akses  : Administrator

SETEL PASSWORD & AKTIFKAN AKUN
----------------------------------------
Silakan buka tautan berikut untuk membuat password baru Anda:
{!! $actionUrl !!}

LANGKAH AKTIVASI AKUN ANDA
----------------------------------------
1. Buat password baru yang kuat (minimal 8 karakter) melalui tautan di atas.
2. Lakukan verifikasi alamat email saat pertama kali masuk.
3. Verifikasi keamanan login dari perangkat baru dilindungi otomatis menggunakan kode OTP email.

INFORMASI MASA BERLAKU & KEAMANAN
----------------------------------------
Tautan undangan ini berlaku selama {{ $expireMinutes }} menit dan hanya dapat digunakan satu kali. Apabila Anda tidak merasa mengharapkan undangan ini, silakan abaikan email ini atau hubungi pengurus yayasan.

Wassalamu'alaikum Warahmatullahi Wabarakatuh,
Pengurus Yayasan Himmatun Ayat Bandung

----------------------------------------
Sistem Informasi Pengelolaan Yayasan Terpadu
Jalan Cibiru Indah VII RT/RW 04/14, Cibiru Wetan, Kec. Cileunyi,
Kabupaten Bandung, Jawa Barat 40625
WhatsApp Admin: https://wa.me/{{ $whatsappAdmin ?? config('app.whatsapp_admin', '6285862033063') }}
