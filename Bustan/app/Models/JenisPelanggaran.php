<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisPelanggaran extends Model
{
    use HasFactory;

    protected $fillable = ['nama_jenis', 'default_poin', 'default_tingkat'];

    public function pelanggaran()
    {
        return $this->hasMany(Pelanggaran::class, 'jenis_id');
    }
}
