<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

class RekapDesaExport implements FromCollection
{
    protected $rekap;

    public function __construct($rekap)
    {
        $this->rekap = $rekap;
    }

    public function collection()
    {
        return $this->rekap;
    }
}