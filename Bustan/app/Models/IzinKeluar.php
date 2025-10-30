<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IzinKeluar extends Model
{
    use HasFactory;

    protected $fillable = [
        'santri_id', 'alasan', 'tujuan', 'tgl_keluar', 'tgl_kembali', 'penjamin', 'status'
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
