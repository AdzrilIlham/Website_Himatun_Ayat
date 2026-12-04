@extends('emails.layouts.auth')

@section('title', 'Kode Keamanan OTP — Yayasan Himmatun Ayat Bandung')
@section('preheader', 'Gunakan kode OTP 6-digit untuk menyelesaikan proses verifikasi keamanan akun Administrator Anda.')
@section('header_subtitle', 'Verifikasi Keamanan Perangkat')
@section('badge', 'Kode Keamanan OTP')

@section('content')
    <p style="margin: 0 0 12px 0; font-size: 16px; font-weight: 700; color: #1B4332; line-height: 1.5;">
        Assalamu'alaikum Warahmatullahi Wabarakatuh, {{ $user->name }}
    </p>

    <p style="margin: 0 0 22px 0; font-size: 14px; color: #334155; line-height: 1.7;">
        Anda menerima email ini karena terdapat permintaan <strong style="color: #0F172A;">{{ $purposeDescription }}</strong> pada akun Administrator Anda (<strong style="color: #0F172A;">{{ $user->email }}</strong>). Masukkan kode verifikasi berikut untuk melanjutkan:
    </p>

    <!-- Prominent OTP Box -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F2F9F4; border: 2px dashed #52B788; border-radius: 14px; margin-bottom: 22px;">
        <tr>
            <td align="center" style="padding: 22px 20px;">
                <div style="font-size: 11px; font-weight: 700; color: #2D6A4F; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 10px;">
                    KODE VERIFIKASI 6-DIGIT
                </div>
                <div style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 34px; font-weight: 800; letter-spacing: 10px; color: #1B4332; line-height: 1.2; padding-left: 10px;">
                    {{ $otpCode }}
                </div>
                <div style="margin-top: 10px; font-size: 12px; font-weight: 600; color: #475569;">
                    Berlaku selama {{ $expireMinutes }} menit &bull; Maks. {{ $maxAttempts }} kali percobaan
                </div>
            </td>
        </tr>
    </table>

    <!-- Security Warning Callout -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FFFBEB; border-left: 4px solid #D97706; border-radius: 8px;">
        <tr>
            <td style="padding: 14px 16px;">
                <div style="font-size: 12px; font-weight: 700; color: #92400E; margin-bottom: 4px;">
                    Peringatan Keamanan
                </div>
                <p style="margin: 0; font-size: 13px; color: #78350F; line-height: 1.6;">
                    Jangan pernah membagikan kode OTP ini kepada siapa pun, termasuk pihak yang mengaku sebagai pengurus atau staf IT. Jika Anda tidak melakukan permintaan ini, segera ganti password Anda dan cabut sesi aktif di halaman Keamanan Akun.
                </p>
            </td>
        </tr>
    </table>
@endsection
