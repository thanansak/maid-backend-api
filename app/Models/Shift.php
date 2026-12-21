<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'start_time',
        'end_time',
        'has_break',
        'break_start',
        'break_end',
        'work_hours',
        'grace_period_late',
        'work_days',
        'is_active',
        'half_day_leave_type',
        'full_shift_leave_deduct',
        'daily_worker_rules',
    ];

    protected $casts = [
        'has_break' => 'boolean',
        'is_active' => 'boolean',
        'work_hours' => 'decimal:2',
        'grace_period_late' => 'integer',
        'work_days' => 'array',
        'daily_worker_rules' => 'array',
    ];

    public function schedules()
    {
        return $this->hasMany(EmployeeSchedule::class);
    }
}
