<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis', 'nisn', 'nik', 'nama', 'jk', 'ttl', 'alamat', 'kamar_id', 'wali_id', 'status_aktif', 'status_emis'
    ];

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function wali()
    {
        return $this->belongsTo(Wali::class);
    }

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class);
    }

    public function izinKeluar()
    {
        return $this->hasMany(IzinKeluar::class);
    }

    public function pelanggaran()
    {
        return $this->hasMany(Pelanggaran::class);
    }
}
