<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Casts\Attribute;

class EmployeeAddress extends Model
{
    use HasUuids;

    protected $keyType = 'string'; 
    public $incrementing = false;
    protected $table = "employee_addresses";
    protected $fillable = [
        'house_no',
        'village',
        'building',
        'alley',
        'road',
        'sub_district',
        'district',
        'province',
        'zip_code',
        'employee_id',
        'sort',
        'publish',
    ];

    protected function sort(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value ?? 0,
        );
    }

    protected function publish(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value ?? 1,
        );
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
