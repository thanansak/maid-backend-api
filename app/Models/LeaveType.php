<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class LeaveType extends Model
{
    use HasUuids;

    protected $table = 'leave_types';

    protected $fillable = [
        'title',
        'total_days',
        'amount_per_day',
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

     public function leavedays()
    {
        return $this->hasMany(LeaveDay::class);
    }
}
