<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncOutbox extends Model
{
    use HasFactory;

    protected $fillable = ['entity', 'entity_id', 'action', 'payload_json'];
}
