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

class PenerimaanZisSheet implements FromArray, ShouldAutoSize, WithColumnFormatting, WithStyles, WithTitle
{
    protected int $lastRow = 2;

    /**
     * @param  array<string, mixed>  $keuangan
     */
    public function __construct(protected array $keuangan) {}

    public function title(): string
    {
        return 'Penerimaan ZIS';
    }

    /**
     * @return array<int, array<int, mixed>>
     */
    public function array(): array
    {
        $m = $this->keuangan['metrics'];
        $programs = $this->keuangan['pemasukan_per_program'];

        $rows = [
            ['No', 'Program / Kampanye', 'Jumlah Transaksi', 'Total Penerimaan (Rp)', 'Kontribusi (%)'],
        ];

        if ($programs->isEmpty()) {
            $rows[] = ['', 'Belum ada data penerimaan ZIS terverifikasi', 0, 0.0, '0%'];
        } else {
            foreach ($programs as $index => $program) {
                $rows[] = [
                    $index + 1,
                    $program['judul'],
                    (int) $program['jumlah_transaksi'],
                    (float) $program['total_nominal'],
                    $program['persen'].'%',
                ];
            }
        }

        $rows[] = [
            '',
            'TOTAL PENERIMAAN ZIS',
            (int) $m['total_transaksi_zis'],
            (float) $m['total_zis'],
            $m['total_zis'] > 0 ? '100%' : '0%',
        ];

        $this->lastRow = count($rows);

        return $rows;
    }

    /**
     * @return array<string, string>
     */
    public function columnFormats(): array
    {
        return [
            'D' => '#,##0',
        ];
    }

    /**
     * @return array<int|string, array<string, mixed>>|null
     */
    public function styles(Worksheet $sheet): ?array
    {
        $lastRow = max(2, $this->lastRow);

        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2D6A4F'],
            ],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $sheet->getStyle("A{$lastRow}:E{$lastRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '1B4332']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D8F3DC'],
            ],
        ]);

        $sheet->getStyle("A1:E{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1'],
                ],
            ],
        ]);

        return null;
    }
}
