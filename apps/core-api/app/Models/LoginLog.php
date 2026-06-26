<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginLog extends Model
{
    protected $fillable = ['user_id', 'email', 'ip', 'user_agent', 'success', 'failure_reason', 'logged_at'];

    protected $casts = [
        'success' => 'boolean',
        'logged_at' => 'datetime',
    ];
}

