<?php

namespace App\Exports;

use App\Models\Laporan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Laporan::select(
            'periode',
            'total_produksi',
            'persentase_dinas',
            'persentase_jual'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Periode',
            'Total Produksi',
            'Persentase Dinas',
            'Persentase Penjualan',
        ];
    }
}