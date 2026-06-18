<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;


    protected $fillable = [
        'no_antrian',
        'tujuan',
        'status',
        'jenis_antrian',
        'waktu',
    ];
}
