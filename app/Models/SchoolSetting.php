<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolSetting extends Model
{
    protected $fillable = [
        'principal_teacher_id',
    ];

    public function principal(): BelongsTo
    {
        return $this->belongsTo(
            Teacher::class,
            'principal_teacher_id'
        );
    }
}