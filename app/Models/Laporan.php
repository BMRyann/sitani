<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = [
        'periode',
        'total_produksi',
        'persentase_dinas',
        'persentase_jual',
    ];
}