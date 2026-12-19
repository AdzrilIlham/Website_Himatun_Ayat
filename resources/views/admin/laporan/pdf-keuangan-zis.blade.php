<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Ringkasan Keuangan &amp; Arus Kas ZIS - Yayasan Himatun Ayat Bandung</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1E293B;
            font-size: 10.5px;
            line-height: 1.45;
            margin: 18px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2D6A4F;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            color: #2D6A4F;
            font-size: 17px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 2px 0 0;
            color: #475569;
            font-size: 9.5px;
        }
        .title-block {
            margin-bottom: 14px;
        }
        .title-block h2 {
            font-size: 13.5px;
            color: #1B4332;
            margin: 0 0 3px;
            text-transform: uppercase;
        }
        .title-block p {
            color: #64748B;
            margin: 0;
            font-size: 9.5px;
        }
        .section-heading {
            background-color: #F2F9F4;
            border-left: 4px solid #2D6A4F;
            padding: 6px 10px;
            margin: 16px 0 8px;
            font-size: 11px;
            font-weight: bold;
            color: #1B4332;
            text-transform: uppercase;
            page-break-after: avoid;
        }
        .summary-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .summary-grid td {
            width: 50%;
            vertical-align: top;
            padding: 4px;
        }
        .summary-box {
            background-color: #F2F9F4;
            border: 1px solid #B7E4C7;
            border-radius: 4px;
            padding: 9px 11px;
        }
        .summary-box-warning {
            background-color: #FEF3C7;
            border: 1px solid #FDE68A;
        }
        .summary-box-danger {
            background-color: #FEE2E2;
            border: 1px solid #FECACA;
        }
        .summary-title {
            font-size: 8.5px;
            color: #2D6A4F;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 0.4px;
        }
        .summary-val {
            font-size: 14px;
            color: #1B4332;
            font-weight: bold;
            margin: 3px 0 2px;
        }
        .summary-sub {
            font-size: 9px;
            color: #475569;
            margin: 0;
        }
        .text-warning {
            color: #B45309;
        }
        .text-danger {
            color: #DC2626;
        }
        .text-brand {
            color: #2D6A4F;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            margin-bottom: 10px;
        }
        table.data-table th {
            background-color: #2D6A4F;
            color: #FFFFFF;
            font-weight: bold;
            font-size: 9.5px;
            padding: 6px 8px;
            text-align: left;
            border: 1px solid #2D6A4F;
        }
        table.data-table td {
            padding: 5.5px 8px;
            border: 1px solid #CBD5E1;
            font-size: 9.5px;
            vertical-align: top;
        }
        table.data-table tbody tr:nth-child(even) td {
            background-color: #F8FAFC;
        }
        table.data-table tfoot td {
            background-color: #D8F3DC;
            color: #1B4332;
            font-weight: bold;
            padding: 6.5px 8px;
            border: 1px solid #95D5B2;
        }
        .nominal {
            text-align: right;
            font-weight: bold;
            color: #1B4332;
            white-space: nowrap;
        }
        .center {
            text-align: center;
        }
        .right {
            text-align: right;
        }
        .highlight-row td {
            background-color: #D8F3DC !important;
            color: #1B4332;
            font-weight: bold;
        }
        .empty-row {
            text-align: center;
            color: #64748B;
            padding: 12px;
            font-style: italic;
        }
        .footer {
            margin-top: 26px;
            text-align: right;
            font-size: 10px;
            page-break-inside: avoid;
        }
        .signature-box {
            display: inline-block;
            text-align: center;
            width: 190px;
        }
        .signature-line {
            margin-top: 48px;
            border-top: 1px solid #334155;
            padding-top: 4px;
            font-weight: bold;
            color: #1E293B;
        }
    </style>
</head>
<body>
    @php
        $klasterKeys = ['pendidikan', 'nutrisi', 'kesehatan', 'asrama', 'lainnya'];
        $persenBulanLaluPrefix = $metrics['persen_bulan_lalu'] >= 0 ? '+' : '';
    @endphp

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
        <h2>LAPORAN RINGKASAN KEUANGAN &amp; ARUS KAS ZIS</h2>
        <p>
            Cakupan: Pemasukan ZIS, Penyaluran Program Klaster Asnaf, Operasional Hak Milik &amp; Saldo Kas
            &bull; Dicetak pada: {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }} WIB
        </p>
    </div>

    <div class="section-heading">1. Ringkasan 4 Pilar Keuangan ZIS</div>
    <table class="summary-grid">
        <tr>
            <td>
                <div class="summary-box">
                    <div class="summary-title">Total Penerimaan ZIS</div>
                    <div class="summary-val">Rp {{ number_format($metrics['total_zis'], 0, ',', '.') }}</div>
                    <p class="summary-sub">
                        {{ $metrics['total_transaksi_zis'] }} transaksi terverifikasi &bull;
                        {{ $persenBulanLaluPrefix }}{{ $metrics['persen_bulan_lalu'] }}% dibanding bulan lalu
                    </p>
                </div>
            </td>
            <td>
                <div class="summary-box {{ $metrics['rasio_efektivitas'] > 0 ? '' : 'summary-box-warning' }}">
                    <div class="summary-title {{ $metrics['rasio_efektivitas'] > 0 ? '' : 'text-warning' }}">Penyaluran Program</div>
                    <div class="summary-val">Rp {{ number_format($metrics['penyaluran_program'], 0, ',', '.') }}</div>
                    <p class="summary-sub">
                        Rasio Penyaluran: {{ $metrics['rasio_efektivitas'] }}% Efektivitas
                        ({{ $metrics['total_transaksi_penyaluran'] }} kegiatan)
                    </p>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="summary-box {{ $metrics['is_within_baznas_limit'] ? 'summary-box-warning' : 'summary-box-danger' }}">
                    <div class="summary-title {{ $metrics['is_within_baznas_limit'] ? 'text-warning' : 'text-danger' }}">Operasional Hak Milik</div>
                    <div class="summary-val">Rp {{ number_format($metrics['operasional_hak_milik'], 0, ',', '.') }}</div>
                    <p class="summary-sub">
                        Rasio {{ $metrics['rasio_operasional'] }}% dari dana terkumpul &bull; {{ $metrics['status_baznas'] }}
                    </p>
                </div>
            </td>
            <td>
                <div class="summary-box">
                    <div class="summary-title">Saldo Kas &amp; Cadangan</div>
                    <div class="summary-val">Rp {{ number_format($metrics['saldo_kas'], 0, ',', '.') }}</div>
                    <p class="summary-sub">Sisa dana kas &amp; cadangan darurat asrama binaan</p>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-heading">2. Neraca Singkat Pemasukan &amp; Pengeluaran</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="34%">Komponen Arus Kas</th>
                <th width="18%">Jenis</th>
                <th width="26%">Keterangan</th>
                <th width="22%" class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Total Penerimaan ZIS</strong></td>
                <td>Pemasukan</td>
                <td>{{ $metrics['total_transaksi_zis'] }} transaksi donasi terverifikasi</td>
                <td class="nominal">Rp {{ number_format($metrics['total_zis'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Penyaluran Program</strong></td>
                <td>Pengeluaran Program</td>
                <td>{{ $metrics['total_transaksi_penyaluran'] }} kegiatan ({{ $metrics['rasio_efektivitas'] }}% dari ZIS)</td>
                <td class="nominal">Rp {{ number_format($metrics['penyaluran_program'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Operasional Hak Milik</strong></td>
                <td>Pengeluaran Operasional</td>
                <td>{{ $metrics['total_transaksi_operasional'] }} transaksi ({{ $metrics['rasio_operasional'] }}% dari ZIS)</td>
                <td class="nominal">Rp {{ number_format($metrics['operasional_hak_milik'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Total Pengeluaran Keseluruhan</strong></td>
                <td>Total Pengeluaran</td>
                <td>Penyaluran Program + Operasional Hak Milik</td>
                <td class="nominal">Rp {{ number_format($metrics['total_pengeluaran'], 0, ',', '.') }}</td>
            </tr>
            <tr class="highlight-row">
                <td>Saldo Kas &amp; Cadangan Akhir</td>
                <td>Saldo Tersedia</td>
                <td>Total Penerimaan ZIS - Total Pengeluaran</td>
                <td class="nominal">Rp {{ number_format($metrics['saldo_kas'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-heading">3. Alokasi Penyaluran Program per Klaster Asnaf</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="6%" class="center">No</th>
                <th width="42%">Klaster Asnaf</th>
                <th width="16%" class="center">Jumlah Kegiatan</th>
                <th width="22%" class="right">Total Realisasi</th>
                <th width="14%" class="center">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($klasterKeys as $key)
                @php
                    $klaster = $asnaf[$key] ?? ['nama' => $klaster_labels[$key] ?? ucfirst($key), 'jumlah_transaksi' => 0, 'nominal' => 0, 'persen_desimal' => 0];
                @endphp
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $klaster['nama'] }}</strong></td>
                    <td class="center">{{ $klaster['jumlah_transaksi'] ?? 0 }}</td>
                    <td class="nominal">Rp {{ number_format($klaster['nominal'], 0, ',', '.') }}</td>
                    <td class="center">{{ $klaster['persen_desimal'] ?? $klaster['persen'] }}%</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="right">TOTAL REALISASI PENYALURAN:</td>
                <td class="center">{{ $metrics['total_transaksi_penyaluran'] }}</td>
                <td class="nominal">Rp {{ number_format($asnaf['total_realisasi'], 0, ',', '.') }}</td>
                <td class="center">{{ $asnaf['total_realisasi'] > 0 ? '100%' : '0%' }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="section-heading">4. Rincian Penyaluran Program</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="center">No</th>
                <th width="13%">Tanggal</th>
                <th width="21%">Klaster Asnaf</th>
                <th width="27%">Keterangan Program</th>
                <th width="18%">Penerima Manfaat</th>
                <th width="16%" class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penyaluran_list as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal_penyaluran ? $item->tanggal_penyaluran->format('d/m/Y') : '-' }}</td>
                    <td>{{ $klaster_labels[$item->klaster_asnaf] ?? ucfirst((string) $item->klaster_asnaf) }}</td>
                    <td><strong>{{ $item->keterangan }}</strong></td>
                    <td>{{ $item->penerima_manfaat ?: '-' }}</td>
                    <td class="nominal">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-row">Belum ada data penyaluran program.</td>
                </tr>
            @endforelse
        </tbody>
        @if($penyaluran_list->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="5" class="right">TOTAL PENYALURAN PROGRAM:</td>
                    <td class="nominal">Rp {{ number_format($metrics['penyaluran_program'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="section-heading">5. Rincian Pengeluaran Operasional Hak Milik</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="6%" class="center">No</th>
                <th width="14%">Tanggal</th>
                <th width="22%">Kategori</th>
                <th width="40%">Keterangan</th>
                <th width="18%" class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($operasional_list as $op)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $op->tanggal_pengeluaran ? $op->tanggal_pengeluaran->format('d/m/Y') : '-' }}</td>
                    <td>{{ $op->kategori }}</td>
                    <td><strong>{{ $op->keterangan }}</strong></td>
                    <td class="nominal">Rp {{ number_format($op->nominal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-row">Belum ada data pengeluaran operasional.</td>
                </tr>
            @endforelse
        </tbody>
        @if($operasional_list->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="4" class="right">TOTAL OPERASIONAL HAK MILIK:</td>
                    <td class="nominal">Rp {{ number_format($metrics['operasional_hak_milik'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="section-heading">6. Rekapitulasi Penerimaan ZIS per Program / Kampanye</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="6%" class="center">No</th>
                <th width="44%">Program / Kampanye</th>
                <th width="16%" class="center">Transaksi</th>
                <th width="20%" class="right">Total Penerimaan</th>
                <th width="14%" class="center">Kontribusi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pemasukan_per_program as $program)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $program['judul'] }}</strong></td>
                    <td class="center">{{ $program['jumlah_transaksi'] }}</td>
                    <td class="nominal">Rp {{ number_format($program['total_nominal'], 0, ',', '.') }}</td>
                    <td class="center">{{ $program['persen'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-row">Belum ada data penerimaan ZIS terverifikasi.</td>
                </tr>
            @endforelse
        </tbody>
        @if($pemasukan_per_program->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="2" class="right">TOTAL PENERIMAAN ZIS:</td>
                    <td class="center">{{ $metrics['total_transaksi_zis'] }}</td>
                    <td class="nominal">Rp {{ number_format($metrics['total_zis'], 0, ',', '.') }}</td>
                    <td class="center">{{ $metrics['total_zis'] > 0 ? '100%' : '0%' }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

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
