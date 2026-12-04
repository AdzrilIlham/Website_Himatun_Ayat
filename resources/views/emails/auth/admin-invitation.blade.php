@extends('emails.layouts.auth')

@section('title', 'Undangan Administrator — Yayasan Himmatun Ayat Bandung')
@section('preheader', 'Anda diundang sebagai Administrator Sistem Informasi Yayasan Himmatun Ayat Bandung. Silakan setel password akun Anda.')
@section('header_subtitle', 'Undangan Administrator Baru')
@section('badge', 'Undangan Administrator')

@section('content')
    <p style="margin: 0 0 12px 0; font-size: 16px; font-weight: 700; color: #1B4332; line-height: 1.5;">
        Assalamu'alaikum Warahmatullahi Wabarakatuh, {{ $user->name }}
    </p>

    <p style="margin: 0 0 20px 0; font-size: 14px; color: #334155; line-height: 1.7;">
        Selamat bergabung di tim pengelola <strong style="color: #1B4332;">Yayasan Himmatun Ayat Bandung</strong>.
        Akun Administrator Anda telah dibuatkan @if (filled($invitedByName))oleh <strong style="color: #0F172A;">{{ $invitedByName }}</strong> @endif untuk mengakses Sistem Informasi Pengelolaan Yayasan Terpadu.
    </p>

    <!-- Ringkasan Akun -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; margin-bottom: 24px;">
        <tr>
            <td colspan="2" style="background-color: #F2F9F4; padding: 12px 16px; border-bottom: 1px solid #D8F3DC; font-size: 13px; font-weight: 700; color: #1B4332;">
                Ringkasan Akun Administrator
            </td>
        </tr>
        <tr>
            <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; color: #64748B; width: 38%;">
                Nama Lengkap
            </td>
            <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; font-weight: 600; color: #0F172A; text-align: right;">
                {{ $user->name }}
            </td>
        </tr>
        <tr>
            <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; color: #64748B;">
                Alamat Email
            </td>
            <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; font-weight: 600; color: #0F172A; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; text-align: right; word-break: break-all;">
                {{ $user->email }}
            </td>
        </tr>
        <tr>
            <td style="padding: 11px 16px; font-size: 13px; color: #64748B;">
                Peran Akses
            </td>
            <td style="padding: 11px 16px; font-size: 13px; font-weight: 700; color: #2D6A4F; text-align: right;">
                Administrator
            </td>
        </tr>
    </table>

    <!-- Bulletproof CTA Button -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 24px;">
        <tr>
            <td align="center">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td align="center" bgcolor="#2D6A4F" style="background-color: #2D6A4F; border-radius: 10px;">
                            <a href="{{ $actionUrl }}" target="_blank" rel="noopener noreferrer" style="display: inline-block; padding: 14px 28px; font-size: 14px; font-weight: 700; color: #FFFFFF; text-decoration: none; border-radius: 10px;">
                                Setel Password &amp; Aktifkan Akun
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Langkah Aktivasi -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F2F9F4; border-left: 4px solid #2D6A4F; border-radius: 8px; margin-bottom: 18px;">
        <tr>
            <td style="padding: 14px 16px;">
                <div style="font-size: 12px; font-weight: 700; color: #1B4332; margin-bottom: 6px;">
                    Langkah Aktivasi Akun Anda
                </div>
                <ol style="margin: 0; padding-left: 18px; font-size: 13px; color: #334155; line-height: 1.65;">
                    <li>Buat password baru yang kuat (minimal 8 karakter) melalui tombol di atas.</li>
                    <li>Lakukan verifikasi alamat email saat pertama kali masuk.</li>
                    <li>Verifikasi keamanan login dari perangkat baru dilindungi otomatis menggunakan kode OTP email.</li>
                </ol>
            </td>
        </tr>
    </table>

    <!-- Masa Berlaku & Keamanan -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FFFBEB; border-left: 4px solid #D97706; border-radius: 8px; margin-bottom: 20px;">
        <tr>
            <td style="padding: 14px 16px;">
                <div style="font-size: 12px; font-weight: 700; color: #92400E; margin-bottom: 4px;">
                    Informasi Masa Berlaku &amp; Keamanan
                </div>
                <p style="margin: 0; font-size: 13px; color: #78350F; line-height: 1.6;">
                    Tautan undangan ini berlaku selama <strong>{{ $expireMinutes }} menit</strong> dan hanya dapat digunakan satu kali. Apabila Anda tidak merasa mengharapkan undangan ini, silakan abaikan email ini atau hubungi pengurus yayasan.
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
