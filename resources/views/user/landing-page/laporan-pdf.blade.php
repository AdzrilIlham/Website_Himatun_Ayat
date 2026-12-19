<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekapitulasi Donasi per Kampanye - Yayasan Himatun Ayat Bandung</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333333;
            font-size: 11px;
            line-height: 1.4;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2D6A4F;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #2D6A4F;
            font-size: 18px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 3px 0 0;
            color: #555555;
            font-size: 10px;
        }
        .title-block {
            margin-bottom: 15px;
        }
        .title-block h2 {
            font-size: 14px;
            color: #1b4332;
            margin: 0 0 4px;
        }
        .title-block p {
            color: #666666;
            margin: 0;
            font-size: 10px;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: collapse;
        }
        .summary-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 8px 12px;
            border-radius: 4px;
            text-align: center;
        }
        .summary-title {
            font-size: 9px;
            color: #166534;
            text-transform: uppercase;
            font-weight: bold;
        }
        .summary-val {
            font-size: 13px;
            color: #14532d;
            font-weight: bold;
            margin-top: 2px;
        }
        .campaign-section {
            margin-bottom: 20px;
        }
        .campaign-header {
            background-color: #ecfdf5;
            border-left: 4px solid #2D6A4F;
            padding: 7px 10px;
            margin-bottom: 6px;
            page-break-after: avoid;
        }
        .campaign-header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .campaign-title {
            font-size: 12px;
            font-weight: bold;
            color: #1b4332;
        }
        .campaign-meta {
            font-size: 10px;
            color: #166534;
            text-align: right;
            font-weight: bold;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.data-table th {
            background-color: #2D6A4F;
            color: #ffffff;
            font-weight: bold;
            font-size: 10px;
            padding: 6px 8px;
            text-align: left;
            border: 1px solid #2D6A4F;
        }
        table.data-table td {
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            font-size: 10px;
            vertical-align: top;
        }
        table.data-table tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        table.data-table tfoot td {
            background-color: #f1f5f9;
            font-weight: bold;
            padding: 7px 8px;
            border: 1px solid #cbd5e1;
            color: #1b4332;
        }
        .nominal {
            text-align: right;
            font-weight: bold;
            color: #1b4332;
        }
        .grand-total-row td {
            background-color: #1b4332 !important;
            color: #ffffff !important;
            font-weight: bold;
            font-size: 11px;
            padding: 9px 10px;
            border: 1px solid #1b4332;
        }
        table.rekap-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.rekap-table th {
            background-color: #2D6A4F;
            color: #ffffff;
            font-weight: bold;
            font-size: 10px;
            padding: 6px 8px;
            text-align: left;
            border: 1px solid #2D6A4F;
        }
        table.rekap-table td {
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            font-size: 10px;
            vertical-align: top;
        }
        table.rekap-table tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .rekap-section {
            margin-top: 22px;
            page-break-inside: avoid;
        }
        .empty-box {
            border: 1px solid #e2e8f0;
            padding: 18px;
            text-align: center;
            color: #888888;
            font-size: 10px;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            page-break-inside: avoid;
        }
        .signature-box {
            display: inline-block;
            text-align: center;
            width: 180px;
        }
        .signature-line {
            margin-top: 50px;
            border-top: 1px solid #333333;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>YAYASAN HIMATUN AYAT BANDUNG</h1>
        <p>Jl. Cibiru Indah 7 RT/RW 04/14 Des. Cibiru Wetan, Kec. Cileunyi, Kab. Bandung</p>
        @php
            $waRaw = preg_replace('/\D+/', '', (string) config('app.whatsapp_admin', '6285862033063'));
            $waDisplay = str_starts_with($waRaw, '62') ? '0'.substr($waRaw, 2) : $waRaw;
            $mailFrom = (string) config('mail.from.address', '');
            $showMail = filled($mailFrom) && ! str_ends_with(strtolower($mailFrom), '@example.com');
        @endphp
        <p>Telepon / WhatsApp: {{ $waDisplay }}@if($showMail) &bull; Email: {{ $mailFrom }}@endif</p>
    </div>

    <div class="title-block">
        <h2>LAPORAN REKAPITULASI DONASI TERVERIFIKASI PER KAMPANYE</h2>
        <p>
            Periode:
            {{ $startDate ? \Carbon\Carbon::parse($startDate)->timezone('Asia/Jakarta')->translatedFormat('d M Y') : 'Awal' }}
            s/d
            {{ $endDate ? \Carbon\Carbon::parse($endDate)->timezone('Asia/Jakarta')->translatedFormat('d M Y') : 'Sekarang' }}
            &bull; Dicetak pada: {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }} WIB
        </p>
    </div>

    <table class="summary-table">
        <tr>
            <td width="34%" style="padding-right: 4px;">
                <div class="summary-box">
                    <div class="summary-title">Total Donasi Terverifikasi</div>
                    <div class="summary-val">Rp{{ number_format($summary['total_donasi_terverifikasi'], 0, ',', '.') }}</div>
                </div>
            </td>
            <td width="33%" style="padding-left: 4px; padding-right: 4px;">
                <div class="summary-box">
                    <div class="summary-title">Total Transaksi</div>
                    <div class="summary-val">{{ $summary['total_transaksi_verified'] }} Transaksi</div>
                </div>
            </td>
            <td width="33%" style="padding-left: 4px;">
                <div class="summary-box">
                    <div class="summary-title">Jumlah Kampanye</div>
                    <div class="summary-val">{{ $summary['total_kampanye'] }} Program</div>
                </div>
            </td>
        </tr>
    </table>

    @forelse($donasiPerKampanye as $group)
        <div class="campaign-section">
            <div class="campaign-header">
                <table class="campaign-header-table">
                    <tr>
                        <td class="campaign-title">{{ $loop->iteration }}. {{ $group['judul'] }}</td>
                        <td class="campaign-meta">{{ $group['total_transaksi'] }} Transaksi</td>
                    </tr>
                </table>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th width="6%">No</th>
                        <th width="17%">Tanggal</th>
                        <th width="31%">Nama Donatur</th>
                        <th width="18%">Metode</th>
                        <th width="16%">Nominal</th>
                        <th width="12%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($group['items'] as $item)
                        <tr>
                            <td align="center">{{ $loop->iteration }}</td>
                            <td>{{ $item->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                            <td><strong>{{ $item->nama_donatur }}</strong></td>
                            <td>{{ $item->metode_pembayaran ?? '-' }}</td>
                            <td class="nominal">Rp{{ number_format($item->nominal, 0, ',', '.') }}</td>
                            <td align="center">Terverifikasi</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" align="right">TOTAL {{ strtoupper($group['judul']) }}:</td>
                        <td class="nominal">Rp{{ number_format($group['total_nominal'], 0, ',', '.') }}</td>
                        <td align="center">{{ $group['total_transaksi'] }} Tx</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @empty
        <div class="empty-box">
            Tidak ada data donasi terverifikasi pada periode ini.
        </div>
    @endforelse

    @if($donasiPerKampanye->isNotEmpty())
        <div class="rekap-section">
            <div class="campaign-header">
                <table class="campaign-header-table">
                    <tr>
                        <td class="campaign-title">REKAPITULASI TOTAL PER KAMPANYE</td>
                        <td class="campaign-meta">{{ $summary['total_kampanye'] }} Program</td>
                    </tr>
                </table>
            </div>

            <table class="rekap-table">
                <thead>
                    <tr>
                        <th width="6%">No</th>
                        <th width="54%">Nama Kampanye</th>
                        <th width="18%" style="text-align: center;">Jumlah Transaksi</th>
                        <th width="22%" style="text-align: right;">Total Donasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donasiPerKampanye as $group)
                        <tr>
                            <td align="center">{{ $loop->iteration }}</td>
                            <td><strong>{{ $group['judul'] }}</strong></td>
                            <td align="center">{{ $group['total_transaksi'] }} Transaksi</td>
                            <td class="nominal">Rp{{ number_format($group['total_nominal'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="grand-total-row">
                        <td colspan="2" align="right">TOTAL KESELURUHAN:</td>
                        <td align="center">{{ $summary['total_transaksi_verified'] }} Transaksi</td>
                        <td align="right">Rp{{ number_format($summary['total_donasi_terverifikasi'], 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif

    <div class="footer">
        <div class="signature-box">
            <p>Bandung, {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}</p>
            <p style="margin-top: -8px;">Pengurus Yayasan</p>
            <div class="signature-line">
                Admin Yayasan
            </div>
        </div>
    </div>
</body>
</html>
