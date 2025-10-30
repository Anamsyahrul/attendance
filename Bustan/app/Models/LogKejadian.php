<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogKejadian extends Model
{
    use HasFactory;

    protected $fillable = ['tanggal', 'lokasi', 'deskripsi', 'lampiran_url', 'petugas_id'];

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
