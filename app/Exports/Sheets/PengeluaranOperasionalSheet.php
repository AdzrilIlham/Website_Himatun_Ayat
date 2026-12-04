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

class PengeluaranOperasionalSheet implements FromArray, ShouldAutoSize, WithColumnFormatting, WithStyles, WithTitle
{
    protected int $lastRow = 2;

    /**
     * @param  array<string, mixed>  $keuangan
     */
    public function __construct(protected array $keuangan) {}

    public function title(): string
    {
        return 'Pengeluaran Operasional';
    }

    /**
     * @return array<int, array<int, mixed>>
     */
    public function array(): array
    {
        $m = $this->keuangan['metrics'];
        $list = $this->keuangan['operasional_list'];

        $rows = [
            ['No', 'Tanggal Pengeluaran', 'Kategori', 'Keterangan', 'Catatan', 'Nominal (Rp)'],
        ];

        if ($list->isEmpty()) {
            $rows[] = ['', '-', '-', 'Belum ada data pengeluaran operasional', '-', 0.0];
        } else {
            foreach ($list as $index => $item) {
                $rows[] = [
                    $index + 1,
                    $item->tanggal_pengeluaran ? $item->tanggal_pengeluaran->format('d/m/Y') : '-',
                    $item->kategori,
                    $item->keterangan,
                    $item->catatan ?: '-',
                    (float) $item->nominal,
                ];
            }
        }

        $rows[] = [
            '',
            '',
            '',
            '',
            'TOTAL OPERASIONAL HAK MILIK',
            (float) $m['operasional_hak_milik'],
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
            'F' => '#,##0',
        ];
    }

    /**
     * @return array<int|string, array<string, mixed>>|null
     */
    public function styles(Worksheet $sheet): ?array
    {
        $lastRow = max(2, $this->lastRow);

        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2D6A4F'],
            ],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $sheet->getStyle("A{$lastRow}:F{$lastRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '1B4332']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D8F3DC'],
            ],
        ]);

        $sheet->getStyle("A1:F{$lastRow}")->applyFromArray([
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
