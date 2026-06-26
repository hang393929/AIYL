<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDataScope extends Model
{
    protected $fillable = [
        'user_id',
        'scope_type',
        'organization_id',
        'department_id',
        'store_id',
        'hospital_id',
        'status',
    ];
}

