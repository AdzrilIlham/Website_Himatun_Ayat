<?php

namespace App\Exports;

use App\Exports\Sheets\PenerimaanZisSheet;
use App\Exports\Sheets\PengeluaranOperasionalSheet;
use App\Exports\Sheets\PenyaluranDanaSheet;
use App\Exports\Sheets\RingkasanKeuanganSheet;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class KeuanganZisExport implements Export, WithMultipleSheets
{
    /**
     * @param  array<string, mixed>  $keuangan
     */
    public function __construct(protected array $keuangan) {}

    /**
     * @return array<int, Export>
     */
    public function sheets(): array
    {
        return [
            new RingkasanKeuanganSheet($this->keuangan),
            new PenerimaanZisSheet($this->keuangan),
            new PenyaluranDanaSheet($this->keuangan),
            new PengeluaranOperasionalSheet($this->keuangan),
        ];
    }
}
