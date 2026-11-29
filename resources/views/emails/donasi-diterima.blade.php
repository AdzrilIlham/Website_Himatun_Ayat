<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Donasi #{{ $kodeDonasi }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F2F9F4; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0F172A; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F2F9F4; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 600px; background-color: #FFFFFF; border: 1px solid #D8F3DC; border-radius: 16px; overflow: hidden;">
                    <!-- Brand Header -->
                    <tr>
                        <td style="background-color: #1B4332; background-image: linear-gradient(135deg, #1B4332 0%, #2D6A4F 100%); padding: 28px 32px; text-align: center;">
                            <div style="font-size: 20px; font-weight: 800; color: #FFFFFF; letter-spacing: -0.02em; line-height: 1.3;">
                                Yayasan Himatun Ayat Bandung
                            </div>
                            <div style="margin-top: 6px; font-size: 13px; font-weight: 500; color: #D8F3DC;">
                                Konfirmasi Penerimaan Donasi
                            </div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 32px 28px 24px 28px;">
                            <!-- Status Badge -->
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 18px;">
                                <tr>
                                    <td style="background-color: #D8F3DC; color: #2D6A4F; font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 9999px; letter-spacing: 0.02em;">
                                        Donasi Diterima
                                    </td>
                                </tr>
                            </table>

                            <!-- Greeting -->
                            <p style="margin: 0 0 12px 0; font-size: 16px; font-weight: 700; color: #1B4332; line-height: 1.5;">
                                Assalamu'alaikum Warahmatullahi Wabarakatuh, {{ $donasi->nama_donatur }}
                            </p>

                            <p style="margin: 0 0 22px 0; font-size: 14px; color: #334155; line-height: 1.7;">
                                <em>Jazakumullah Khairan Katsiran.</em> Terima kasih atas kebaikan dan ketulusan Anda. Bukti pembayaran donasi Anda telah kami terima dan tercatat dalam sistem kami untuk segera diverifikasi oleh pengurus Yayasan Himatun Ayat Bandung.
                            </p>

                            <!-- Rincian Donasi -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; margin-bottom: 22px;">
                                <tr>
                                    <td colspan="2" style="background-color: #F2F9F4; padding: 12px 16px; border-bottom: 1px solid #D8F3DC; font-size: 13px; font-weight: 700; color: #1B4332;">
                                        Rincian Donasi Anda
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; color: #64748B; width: 42%;">
                                        ID Pembayaran
                                    </td>
                                    <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; font-weight: 700; color: #0F172A; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; text-align: right;">
                                        {{ $kodeDonasi }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; color: #64748B;">
                                        Nama Donatur
                                    </td>
                                    <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; font-weight: 600; color: #0F172A; text-align: right;">
                                        {{ $donasi->nama_donatur }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; color: #64748B;">
                                        Program Donasi
                                    </td>
                                    <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; font-weight: 600; color: #0F172A; text-align: right;">
                                        {{ $programDonasi }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; color: #64748B;">
                                        Nominal Donasi
                                    </td>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #F1F5F9; font-size: 16px; font-weight: 800; color: #1B4332; text-align: right;">
                                        {{ $nominalFormatted }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; color: #64748B;">
                                        Metode Pembayaran
                                    </td>
                                    <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; font-weight: 600; color: #0F172A; text-align: right;">
                                        {{ $donasi->metode_pembayaran }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; color: #64748B;">
                                        Waktu Diterima
                                    </td>
                                    <td style="padding: 11px 16px; border-bottom: 1px solid #F1F5F9; font-size: 13px; font-weight: 600; color: #0F172A; text-align: right;">
                                        {{ $waktuTransaksi }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 11px 16px; font-size: 13px; color: #64748B;">
                                        Status
                                    </td>
                                    <td style="padding: 11px 16px; font-size: 13px; font-weight: 700; color: #2D6A4F; text-align: right;">
                                        Bukti Pembayaran Diterima (Menunggu Verifikasi Admin)
                                    </td>
                                </tr>
                            </table>

                            @if (filled($donasi->pesan_doa))
                                <!-- Doa & Harapan -->
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F2F9F4; border-left: 4px solid #2D6A4F; border-radius: 8px; margin-bottom: 22px;">
                                    <tr>
                                        <td style="padding: 14px 16px;">
                                            <div style="font-size: 12px; font-weight: 700; color: #1B4332; margin-bottom: 4px;">
                                                Doa &amp; Harapan Anda
                                            </div>
                                            <div style="font-size: 13px; color: #334155; font-style: italic; line-height: 1.6;">
                                                &ldquo;{{ $donasi->pesan_doa }}&rdquo;
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <p style="margin: 0 0 8px 0; font-size: 13px; color: #475569; line-height: 1.6;">
                                Semoga Allah SWT membalas kebaikan Anda dengan pahala yang berlipat ganda, keberkahan rezeki, dan kesehatan yang senantiasa terjaga.
                            </p>

                            <p style="margin: 16px 0 0 0; font-size: 13px; color: #334155; line-height: 1.6;">
                                Wassalamu'alaikum Warahmatullahi Wabarakatuh,<br>
                                <strong style="color: #1B4332;">Pengurus Yayasan Himatun Ayat Bandung</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #F8FAFC; border-top: 1px solid #E2E8F0; padding: 20px 28px; text-align: center;">
                            <p style="margin: 0 0 8px 0; font-size: 12px; color: #64748B; line-height: 1.6;">
                                Jalan Cibiru Indah VII RT/RW 04/14, Cibiru Wetan, Kec. Cileunyi,<br>
                                Kabupaten Bandung, Jawa Barat 40625
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #64748B;">
                                Butuh bantuan? Hubungi kami via
                                <a href="https://wa.me/{{ $whatsappAdmin }}" style="color: #2D6A4F; font-weight: 700; text-decoration: none;">WhatsApp Admin Yayasan</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
