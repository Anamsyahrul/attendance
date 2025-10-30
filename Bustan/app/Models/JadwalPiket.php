<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPiket extends Model
{
    use HasFactory;

    protected $fillable = ['tanggal', 'shift', 'petugas_id'];

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
