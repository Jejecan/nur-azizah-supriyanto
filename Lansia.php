<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lansia extends Model
{
    use HasFactory;

    // 🔥 INI KUNCI MASALAHNYA
    protected $table = 'lansia';

    protected $fillable = [
        'nama',
        'usia',
        'gender',
        'kunjungan_terakhir'
    ];
}