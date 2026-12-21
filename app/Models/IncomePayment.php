<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncomePayment extends Model
{
    use HasUuids;

    protected $table = 'income_payments';

    protected $fillable = [
        'working_days',
        'total_job_day',
        'total_holiday',
        'total_sick_day',
        'salary',
        'job_benefit',
        'ot_benefit',
        'travel_fare',
        'food_fare',
        'shift_fee',
        'position_benefit',
        'phone_fare',
        'other_benefit',
        'incentive_bonus',
        'holiday_fare',
        'sick_leave_benefit',
        'total_income',
        'employee_id',
    ];

    /**
     * พนักงานที่เป็นเจ้าของรายการรายได้นี้
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
