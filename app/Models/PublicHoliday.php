<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Casts\Attribute;

class PublicHoliday extends Model
{
    use HasUuids;
    protected $keyType = 'string'; 
    public $incrementing = false;
    protected $table = 'public_holidays';

    protected $fillable = [
        'title',
        'start_date',
        'end_date',
        'year',
        'amount_per_day',
        'total',
        'sort',
        'publish',
    ];//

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
}
