<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaan';

    protected $fillable = [
        'lansia_id',
        'berat_badan',
        'tinggi_badan',
        'tekanan_darah',
        'gula_darah',
        'keluhan',
        'saran',
        'tanggal_periksa'
    ];
}