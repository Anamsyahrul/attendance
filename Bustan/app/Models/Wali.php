<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wali extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'telp', 'alamat', 'hubungan'];

    public function santri()
    {
        return $this->hasMany(Santri::class);
    }
}
