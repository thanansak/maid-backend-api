<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaySlip extends Model
{
    use HasUuids;

    protected $table = 'pay_slips';

    protected $fillable = [
        'loan_deduction',
        'total_net_income',
        'income_payment',
        'deduction_payment',
        'total_salary',
        'date_of_paid',
        'period',
        'note',
        'employee_id',
        'bank_id',
        'salary_id',
        'bank_account_id',
        'property_id',
    ];

    protected $casts = [
        'date_of_paid' => 'date',
        'period'       => 'date',
    ];

    /**
     * พนักงานที่ได้รับสลิปเงินเดือน
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * ธนาคารที่โอนเงินเดือนเข้า
     */
    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    /**
     * ประวัติเงินเดือน (อ้างอิง employee_salaries)
     */
    public function salary(): BelongsTo
    {
        return $this->belongsTo(EmployeeSalary::class, 'salary_id');
    }

    /**
     * บัญชีธนาคารพนักงาน
     */
    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(EmployeeBankAccount::class, 'bank_account_id');
    }

    /**
     * โครงการ/ที่อยู่ลูกค้า
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, 'property_id');
    }

    /**
     * ค่าจ่ายของพนักงาน (ดึงผ่าน employee_id)
     */
    public function incomeDetail(): BelongsTo
    {
        return $this->belongsTo(IncomePayment::class, 'employee_id', 'employee_id');
    }

    /**
     * ค่าหักของพนักงาน (ดึงผ่าน employee_id)
     */
    public function deductionDetail(): BelongsTo
    {
        return $this->belongsTo(DeductionPayment::class, 'employee_id', 'employee_id');
    }
}
