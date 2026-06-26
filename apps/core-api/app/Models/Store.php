<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'store_no',
        'organization_id',
        'name',
        'phone',
        'address',
        'status',
        'created_by',
        'updated_by',
    ];
}

