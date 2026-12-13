<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluhan extends Model
{
    protected $fillable = ['nama', 'kontak', 'pesan'];

    protected $casts = [
        'selesai_at' => 'datetime',
    ];
}