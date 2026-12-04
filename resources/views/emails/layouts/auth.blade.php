<!DOCTYPE html>
<html lang="id" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>@yield('title', 'Yayasan Himmatun Ayat Bandung')</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F2F9F4; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0F172A; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%;">
    @hasSection('preheader')
        <div style="display: none; font-size: 1px; line-height: 1px; max-height: 0; max-width: 0; opacity: 0; overflow: hidden; mso-hide: all;">
            @yield('preheader')
        </div>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F2F9F4; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 600px; background-color: #FFFFFF; border: 1px solid #D8F3DC; border-radius: 20px; overflow: hidden;">
                    <!-- Signature Brand Header -->
                    <tr>
                        <td style="background-color: #1B4332; background-image: linear-gradient(135deg, #1B4332 0%, #2D6A4F 100%); border-bottom: 3px solid #52B788; padding: 28px 32px; text-align: center;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin: 0 auto 14px auto;">
                                <tr>
                                    <td align="center" valign="middle" style="width: 56px; height: 56px; background-color: #FFFFFF; border-radius: 14px; padding: 6px; box-shadow: 0 4px 12px rgba(8, 28, 21, 0.16);">
                                        <img src="{{ asset('images/logo-himmatun-ayat.png') }}" alt="Logo Yayasan Himmatun Ayat" width="44" height="44" style="display: block; width: 44px; height: 44px; border: 0; margin: 0 auto;">
                                    </td>
                                </tr>
                            </table>
                            <div style="font-size: 20px; font-weight: 800; color: #FFFFFF; letter-spacing: -0.02em; line-height: 1.3;">
                                Yayasan Himmatun Ayat Bandung
                            </div>
                            <div style="margin-top: 6px; font-size: 13px; font-weight: 500; color: #D8F3DC; line-height: 1.4;">
                                @yield('header_subtitle')
                            </div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 32px 28px 26px 28px;">
                            @hasSection('badge')
                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 18px;">
                                    <tr>
                                        <td style="background-color: #D8F3DC; border: 1px solid #B7E4C7; color: #1B4332; font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 9999px; letter-spacing: 0.02em;">
                                            @yield('badge')
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            @yield('content')

                            <p style="margin: 22px 0 0 0; font-size: 13px; color: #334155; line-height: 1.65;">
                                Wassalamu'alaikum Warahmatullahi Wabarakatuh,<br>
                                <strong style="color: #1B4332;">Pengurus Yayasan Himmatun Ayat Bandung</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #F8FAFC; border-top: 1px solid #E2E8F0; padding: 22px 28px; text-align: center;">
                            <p style="margin: 0 0 6px 0; font-size: 12px; font-weight: 700; color: #1B4332; line-height: 1.5;">
                                Sistem Informasi Pengelolaan Yayasan Terpadu
                            </p>
                            <p style="margin: 0 0 8px 0; font-size: 12px; color: #64748B; line-height: 1.6;">
                                Jalan Cibiru Indah VII RT/RW 04/14, Cibiru Wetan, Kec. Cileunyi,<br>
                                Kabupaten Bandung, Jawa Barat 40625
                            </p>
                            <p style="margin: 0 0 10px 0; font-size: 12px; color: #64748B; line-height: 1.5;">
                                Butuh bantuan? Hubungi kami via
                                <a href="https://wa.me/{{ $whatsappAdmin ?? config('app.whatsapp_admin', '6285862033063') }}" style="color: #2D6A4F; font-weight: 700; text-decoration: none;">WhatsApp Admin Yayasan</a>
                            </p>
                            <p style="margin: 0; font-size: 11px; color: #94A3B8; line-height: 1.5;">
                                &copy; {{ date('Y') }} Yayasan Himmatun Ayat Bandung. Email ini dikirim secara otomatis oleh sistem.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
