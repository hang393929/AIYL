<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'organization_no',
        'name',
        'type',
        'parent_id',
        'sort_order',
        'status',
        'created_by',
        'updated_by',
        'version',
    ];

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class);
    }
}

