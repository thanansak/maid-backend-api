<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupEmployeeTransferHistory extends Model
{
    use HasUuids;

    protected $table = 'group_employee_transfer_histories';

    protected $fillable = [
        'employee_id',
        'from_work_assignment_id',
        'to_work_assignment_id',
        'action',
        'performed_by',
        'note',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function fromWorkAssignment(): BelongsTo
    {
        return $this->belongsTo(WorkAssignment::class, 'from_work_assignment_id');
    }

    public function toWorkAssignment(): BelongsTo
    {
        return $this->belongsTo(WorkAssignment::class, 'to_work_assignment_id');
    }

    public function performedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
