<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panen extends Model
{
    protected $table = 'panen';

    protected $fillable = [
        'user_id',
        'tanggal_panen',
        'total_panen',
        'hasil_dinas',
        'hasil_jual',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}