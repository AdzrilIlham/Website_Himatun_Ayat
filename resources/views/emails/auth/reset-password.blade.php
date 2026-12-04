@extends('emails.layouts.auth')

@section('title', 'Atur Ulang Password — Yayasan Himmatun Ayat Bandung')
@section('preheader', 'Kami menerima permintaan untuk mengatur ulang password akun Administrator Yayasan Himmatun Ayat Bandung Anda.')
@section('header_subtitle', 'Pengaturan Ulang Password')
@section('badge', 'Keamanan Akun')

@section('content')
    <p style="margin: 0 0 12px 0; font-size: 16px; font-weight: 700; color: #1B4332; line-height: 1.5;">
        Assalamu'alaikum Warahmatullahi Wabarakatuh, {{ $user->name }}
    </p>

    <p style="margin: 0 0 22px 0; font-size: 14px; color: #334155; line-height: 1.7;">
        Kami menerima permintaan untuk mengatur ulang password pada akun Administrator Anda (<strong style="color: #0F172A;">{{ $user->email }}</strong>). Klik tombol di bawah ini untuk menetapkan password baru yang aman.
    </p>

    <!-- Bulletproof CTA Button -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 24px;">
        <tr>
            <td align="center">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td align="center" bgcolor="#2D6A4F" style="background-color: #2D6A4F; border-radius: 10px;">
                            <a href="{{ $actionUrl }}" target="_blank" rel="noopener noreferrer" style="display: inline-block; padding: 14px 28px; font-size: 14px; font-weight: 700; color: #FFFFFF; text-decoration: none; border-radius: 10px;">
                                Atur Ulang Password
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Peringatan Keamanan & Masa Berlaku -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FFFBEB; border-left: 4px solid #D97706; border-radius: 8px; margin-bottom: 20px;">
        <tr>
            <td style="padding: 14px 16px;">
                <div style="font-size: 12px; font-weight: 700; color: #92400E; margin-bottom: 4px;">
                    Masa Berlaku &amp; Keamanan Akun
                </div>
                <p style="margin: 0; font-size: 13px; color: #78350F; line-height: 1.6;">
                    Tautan atur ulang password ini hanya berlaku selama <strong>{{ $expireMinutes }} menit</strong> dan bersifat sekali pakai. Setelah password berhasil diperbarui, seluruh sesi aktif di perangkat lain akan otomatis dicabut. Jika Anda tidak mengajukan permintaan ini, abaikan email ini dan akun Anda tetap aman.
                </p>
            </td>
        </tr>
    </table>

    <!-- Fallback URL -->
    <p style="margin: 0 0 8px 0; font-size: 12px; color: #64748B; line-height: 1.6;">
        Jika tombol di atas tidak berfungsi, salin dan tempel tautan berikut ke peramban (browser) Anda:
    </p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px;">
        <tr>
            <td style="padding: 10px 12px; font-size: 11px; color: #475569; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; word-break: break-all; line-height: 1.5;">
                <a href="{{ $actionUrl }}" style="color: #2D6A4F; text-decoration: none;">{{ $actionUrl }}</a>
            </td>
        </tr>
    </table>
@endsection
