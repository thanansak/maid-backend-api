<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeductionPayment extends Model
{
    use HasUuids;

    protected $table = 'deduction_payments';

    protected $fillable = [
        'total_absence_day',
        'absence_deduction',
        'card_deduction',
        'salary_advance',
        'work_guarantee',
        'advance_day_5',
        'advance_day_10',
        'advance_day_15',
        'advance_day_20',
        'emergency_advance',
        'shirt_cost',
        'pant_cost',
        'shoe_cost',
        'total_cloth',
        'sso_deduction',
        'withholding_tax',
        'total_deduction',
        'employee_id',
    ];

    /**
     * พนักงานที่เป็นเจ้าของรายการหักเงินนี้
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
