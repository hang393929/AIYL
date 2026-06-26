<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hospital extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'hospital_no',
        'organization_id',
        'name',
        'contact_name',
        'contact_phone_encrypted',
        'status',
        'created_by',
        'updated_by',
    ];

    public function departments(): HasMany
    {
        return $this->hasMany(HospitalDepartment::class);
    }
}

