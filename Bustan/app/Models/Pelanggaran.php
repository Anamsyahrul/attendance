<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'santri_id', 'jenis_id', 'tingkat', 'tanggal', 'keterangan', 'poin', 'sanksi_id', 'petugas_id'
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function jenis()
    {
        return $this->belongsTo(JenisPelanggaran::class, 'jenis_id');
    }

    public function sanksi()
    {
        return $this->belongsTo(Sanksi::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
