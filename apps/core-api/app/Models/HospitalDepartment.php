<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HospitalDepartment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'hospital_department_no',
        'hospital_id',
        'name',
        'status',
        'created_by',
        'updated_by',
    ];
}

