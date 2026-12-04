YAYASAN HIMMATUN AYAT BANDUNG
Verifikasi Keamanan Perangkat
========================================

Status: Kode Keamanan OTP

Assalamu'alaikum Warahmatullahi Wabarakatuh, {{ $user->name }}

Anda menerima email ini karena terdapat permintaan {{ $purposeDescription }} pada akun Administrator Anda ({{ $user->email }}). Gunakan kode verifikasi berikut untuk melanjutkan proses:

KODE VERIFIKASI 6-DIGIT: {{ $otpCode }}
Berlaku selama {{ $expireMinutes }} menit | Maks. {{ $maxAttempts }} kali percobaan

PERINGATAN KEAMANAN
----------------------------------------
Jangan pernah membagikan kode OTP ini kepada siapa pun, termasuk pihak yang mengaku sebagai pengurus atau staf IT. Jika Anda tidak melakukan permintaan ini, segera ganti password Anda dan cabut sesi aktif di halaman Keamanan Akun.

Wassalamu'alaikum Warahmatullahi Wabarakatuh,
Pengurus Yayasan Himmatun Ayat Bandung

----------------------------------------
Sistem Informasi Pengelolaan Yayasan Terpadu
Jalan Cibiru Indah VII RT/RW 04/14, Cibiru Wetan, Kec. Cileunyi,
Kabupaten Bandung, Jawa Barat 40625
WhatsApp Admin: https://wa.me/{{ $whatsappAdmin ?? config('app.whatsapp_admin', '6285862033063') }}
