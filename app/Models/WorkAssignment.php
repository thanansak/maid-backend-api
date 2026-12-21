<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkAssignment extends Model
{
    use HasUuids;

    protected $table = 'work_assignments';

    protected $fillable = [
        'supervisor_wage',
        'employee_wage',
        'headcount',
        'property_id',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class);
    }
}