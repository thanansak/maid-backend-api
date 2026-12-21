<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Income extends Model
{
    use HasUuids;

    protected $table = 'incomes';

    protected $fillable = [
        'title',
        'amount',
        'date',
        'note',
        'vat_type',
        'vat_amount',
        'withholding_tax_type',
        'withholding_tax_amount',
        'net_total',
        'income_expenses_category_id',
        'customer_id',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(IncomeExpenseCategory::class, 'income_expenses_category_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
