<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;

class CustomerContract extends Model implements HasMedia
{
    use HasUuids, InteractsWithMedia;

    protected $table = 'customer_contracts';

    /**
     * รายการฟิลด์ที่อนุญาตให้ทำ Mass Assignment
     */
    protected $fillable = [
        'code',
        'title',
        'start_date',
        'end_date',
        'renewal',
        'supervisor_count',
        'employee_count',
        'is_reserve',
        'service_price_per_month',
        'working_day',
        'property_id',
        'manager_name',
        'manager_phone',
        'manager_address',
        'status',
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
      public function registerMediaCollections(): void
    {
        $this->addMediaCollection('contract')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this
            ->addMediaConversion('preview')
            ->fit(Fit::Contain, 300, 300)
            ->nonQueued();
    }

    /**
     * ความสัมพันธ์: สัญญาจ้างนี้เป็นของโครงการ (Property) ใด
     */
      public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
    