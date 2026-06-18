<?php

namespace App\Models;

use App\Models\User;
use App\Models\Cabang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Antrian extends Model
{
    /** @use HasFactory<\Database\Factories\AntrianFactory> */
    use HasFactory;
    protected $guarded = ['id'];    
    /**
     * Get the relasi_tujuan that owns the Antrian
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function relasi_tujuan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tujuan','id');
    }

    /**
     * Get the cabang that owns the Antrian
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'cabang_id', 'id');
    }
}
