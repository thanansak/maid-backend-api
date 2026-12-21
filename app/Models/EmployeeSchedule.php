<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeSchedule extends Model
{
    protected $fillable = [
        'employee_id',
        'date',
        'shift_id',
        'is_weekly_off',
        'is_holiday',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'is_weekly_off' => 'boolean',
        'is_holiday' => 'boolean',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }
}
