<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    use HasFactory;

    protected $fillable = [
        'santri_id', 'periode', 'jenis', 'nominal', 'status', 'jatuh_tempo'
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }
}
