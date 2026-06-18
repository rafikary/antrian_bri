<?php

namespace App\Models;

use App\Models\Antrian;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/** @use HasFactory<\Database\Factories\CabangFactory> */
class Cabang extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_cabang',
    ];
    /**
     * Get all of the antrians for the Cabang
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function antrians(): HasMany
    {
        return $this->hasMany(Antrian::class, 'cabang_id', 'id');
    }
}
