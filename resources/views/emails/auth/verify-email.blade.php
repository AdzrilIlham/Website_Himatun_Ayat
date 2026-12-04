@extends('emails.layouts.auth')

@section('title', 'Verifikasi Alamat Email — Yayasan Himmatun Ayat Bandung')
@section('preheader', 'Verifikasikan alamat email akun Administrator Yayasan Himmatun Ayat Bandung Anda untuk melanjutkan.')
@section('header_subtitle', 'Verifikasi Alamat Email')
@section('badge', 'Verifikasi Email')

@section('content')
    <p style="margin: 0 0 12px 0; font-size: 16px; font-weight: 700; color: #1B4332; line-height: 1.5;">
        Assalamu'alaikum Warahmatullahi Wabarakatuh, {{ $user->name }}
    </p>

    <p style="margin: 0 0 22px 0; font-size: 14px; color: #334155; line-height: 1.7;">
        Terima kasih telah mengakses panel Administrator <strong style="color: #1B4332;">Yayasan Himmatun Ayat Bandung</strong>. Sebelum melanjutkan, silakan konfirmasi kepemilikan alamat email Anda (<strong style="color: #0F172A;">{{ $user->email }}</strong>) dengan menekan tombol di bawah ini.
    </p>

    <!-- Bulletproof CTA Button -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 24px;">
        <tr>
            <td align="center">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td align="center" bgcolor="#2D6A4F" style="background-color: #2D6A4F; border-radius: 10px;">
                            <a href="{{ $actionUrl }}" target="_blank" rel="noopener noreferrer" style="display: inline-block; padding: 14px 28px; font-size: 14px; font-weight: 700; color: #FFFFFF; text-decoration: none; border-radius: 10px;">
                                Verifikasi Alamat Email
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Informasi Lanjutan -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F2F9F4; border-left: 4px solid #2D6A4F; border-radius: 8px; margin-bottom: 20px;">
        <tr>
            <td style="padding: 14px 16px;">
                <div style="font-size: 12px; font-weight: 700; color: #1B4332; margin-bottom: 4px;">
                    Informasi Verifikasi
                </div>
                <p style="margin: 0; font-size: 13px; color: #334155; line-height: 1.6;">
                    Tautan verifikasi ini berlaku selama <strong>{{ $expireMinutes }} menit</strong>. Setelah alamat email terverifikasi, Anda dapat langsung mengakses dashboard administrator dengan perlindungan kode OTP email pada perangkat baru. Jika Anda tidak membuat akun atau tidak merasa meminta verifikasi ini, tidak ada tindakan lanjutan yang diperlukan.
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
