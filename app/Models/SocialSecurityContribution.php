<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class SocialSecurityContribution extends Model
{
    use HasUuids;

    protected $table = 'social_security_contributions';

    protected $fillable = [
        'salary_start',
        'salary_end',
        'type',
        'percentage',
        'fixed_amount',
        'sort',
        'publish',
    ];

    protected $casts = [
        'type'    => 'boolean',
        'publish' => 'boolean',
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
}
