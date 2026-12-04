<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RingkasanKeuanganSheet implements FromArray, ShouldAutoSize, WithColumnFormatting, WithStyles, WithTitle
{
    /**
     * @param  array<string, mixed>  $keuangan
     */
    public function __construct(protected array $keuangan) {}

    public function title(): string
    {
        return 'Ringkasan Keuangan';
    }

    /**
     * @return array<int, array<int, mixed>>
     */
    public function array(): array
    {
        $m = $this->keuangan['metrics'];
        $asnaf = $this->keuangan['asnaf'];
        $klasterKeys = ['pendidikan', 'nutrisi', 'kesehatan', 'asrama', 'lainnya'];

        $persenBulanLaluPrefix = $m['persen_bulan_lalu'] >= 0 ? '+' : '';

        $rows = [
            ['LAPORAN RINGKASAN KEUANGAN & ARUS KAS ZIS - YAYASAN HIMMATUN AYAT BANDUNG'],
            ['Dicetak pada: '.now('Asia/Jakarta')->translatedFormat('d F Y H:i').' WIB'],
            [''],
            ['RINGKASAN 4 PILAR KEUANGAN & ARUS KAS'],
            ['Indikator Keuangan', 'Kategori Arus', 'Nominal (Rp)', 'Keterangan / Rasio'],
            [
                'Total Penerimaan ZIS',
                'Pemasukan',
                (float) $m['total_zis'],
                $m['total_transaksi_zis'].' transaksi terverifikasi ('.$persenBulanLaluPrefix.$m['persen_bulan_lalu'].'% dibanding bulan lalu)',
            ],
            [
                'Penyaluran Program',
                'Pengeluaran Program',
                (float) $m['penyaluran_program'],
                'Rasio Penyaluran: '.$m['rasio_efektivitas'].'% Efektivitas ('.$m['total_transaksi_penyaluran'].' kegiatan)',
            ],
            [
                'Operasional Hak Milik',
                'Pengeluaran Operasional',
                (float) $m['operasional_hak_milik'],
                'Rasio '.$m['rasio_operasional'].'% dari dana terkumpul — '.$m['status_baznas'],
            ],
            [
                'Total Pengeluaran Keseluruhan',
                'Total Pengeluaran',
                (float) $m['total_pengeluaran'],
                'Akumulasi Penyaluran Program + Operasional Hak Milik',
            ],
            [
                'Saldo Kas & Cadangan',
                'Saldo Akhir',
                (float) $m['saldo_kas'],
                'Total Penerimaan ZIS dikurangi Total Pengeluaran',
            ],
            [''],
            ['ALOKASI PENYALURAN PROGRAM PER KLASTER ASNAF'],
            ['Klaster Asnaf', 'Jumlah Kegiatan', 'Total Realisasi (Rp)', 'Persentase (%)'],
        ];

        foreach ($klasterKeys as $key) {
            $item = $asnaf[$key] ?? [
                'nama' => ucfirst($key),
                'jumlah_transaksi' => 0,
                'nominal' => 0.0,
                'persen_desimal' => 0.0,
            ];

            $rows[] = [
                $item['nama'],
                (int) ($item['jumlah_transaksi'] ?? 0),
                (float) ($item['nominal'] ?? 0),
                ($item['persen_desimal'] ?? 0).'%',
            ];
        }

        $rows[] = [
            'TOTAL REALISASI PENYALURAN',
            (int) $m['total_transaksi_penyaluran'],
            (float) $asnaf['total_realisasi'],
            $asnaf['total_realisasi'] > 0 ? '100%' : '0%',
        ];

        return $rows;
    }

    /**
     * @return array<string, string>
     */
    public function columnFormats(): array
    {
        return [
            'C' => '#,##0',
        ];
    }

    /**
     * @return array<int|string, array<string, mixed>>|null
     */
    public function styles(Worksheet $sheet): ?array
    {
        $sheet->mergeCells('A1:D1');
        $sheet->mergeCells('A2:D2');
        $sheet->mergeCells('A4:D4');
        $sheet->mergeCells('A12:D12');

        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => '1B4332']],
        ]);

        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['size' => 10, 'color' => ['rgb' => '64748B']],
        ]);

        $sheet->getStyle('A4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => '1B4332']],
        ]);

        $sheet->getStyle('A12')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => '1B4332']],
        ]);

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2D6A4F'],
            ],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ];

        $sheet->getStyle('A5:D5')->applyFromArray($headerStyle);
        $sheet->getStyle('A13:D13')->applyFromArray($headerStyle);

        $highlightStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => '1B4332']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D8F3DC'],
            ],
        ];

        $sheet->getStyle('A10:D10')->applyFromArray($highlightStyle);
        $sheet->getStyle('A19:D19')->applyFromArray($highlightStyle);

        $borderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1'],
                ],
            ],
        ];

        $sheet->getStyle('A5:D10')->applyFromArray($borderStyle);
        $sheet->getStyle('A13:D19')->applyFromArray($borderStyle);

        return null;
    }
}
