<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeAttendance extends Model
{
    use HasUuids;

    protected $table = 'time_attendances';

    protected $fillable = [
        'date',
        'type',
        'status',
        'note',
        'work_assignment_id',
        'employee_id',
        'replacement_employee_id',
        'leave_day_id',
    ];

    public function workAssignment(): BelongsTo
    {
        return $this->belongsTo(WorkAssignment::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function replacementEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'replacement_employee_id');
    }

    public function leaveDay(): BelongsTo
    {
        return $this->belongsTo(LeaveDay::class);
    }
}
