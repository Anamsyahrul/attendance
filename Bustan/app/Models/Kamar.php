<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kamar', 'gedung', 'lantai', 'kapasitas'];

    public function santri()
    {
        return $this->hasMany(Santri::class);
    }
}
