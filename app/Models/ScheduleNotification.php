<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ScheduleNotification extends Model
{
    use HasUuids;
    protected $keyType = 'string';
    public $incrementing = false;
    protected $table = "schedule_notifications";
    protected $fillable = [
        'title',
        'note',
        'email',
        'date',
        'sort',
        'publish',
        'notified_at',
    ];

    protected $casts = [
        'date' => 'datetime:Y-m-d H:i:s',
        'email' => 'array',
        'notified_at' => 'datetime',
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
