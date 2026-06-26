<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperationLog extends Model
{
    protected $fillable = [
        'request_id',
        'user_id',
        'method',
        'path',
        'ip',
        'status_code',
        'duration_ms',
        'metadata',
        'operated_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'operated_at' => 'datetime',
    ];
}

