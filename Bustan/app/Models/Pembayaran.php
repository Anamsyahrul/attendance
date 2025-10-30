<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'tagihan_id', 'tanggal', 'jumlah_bayar', 'metode', 'no_bukti', 'kasir_user_id', 'catatan'
    ];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_user_id');
    }
}
