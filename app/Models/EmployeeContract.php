<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Casts\Attribute;

class EmployeeContract extends Model implements HasMedia
{
    use HasUuids, InteractsWithMedia;

    protected $fillable = [
        'code',
        'start_date',
        'end_date',
        'renewal',
        'amount',
        'type',
        'status',
        'employee_id',
    ];

    protected function sort(): Attribute
    {
        return Attribute::make(
            set: fn($value) => $value ?? 0,
        );
    }

    protected function publish(): Attribute
    {
        return Attribute::make(
            set: fn($value) => $value ?? 1,
        );
    }

    protected $appends = ['file_url'];

    public function getFileUrlAttribute(): ?string
    {
        $url = $this->getFirstMediaUrl('contract');
        return $url ?: null;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('contract')->singleFile();
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
