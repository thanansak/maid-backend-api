<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;

class CustomerProperty extends Model implements HasMedia
{
    use HasUuids, InteractsWithMedia;
    protected $keyType = 'string'; 
    public $incrementing = false;
    protected $table = "customer_properties";
    protected $fillable = [
        'project_name',
        'house_no',
        'village',
        'building',
        'alley',
        'road',
        'sub_district',
        'district',
        'province',
        'zip_code',
        'customer_id',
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
        $this->addMediaCollection('logo_property')->singleFile();
    }
    public function registerMediaConversions(?Media $media = null): void
    {
        $this
            ->addMediaConversion('preview')
            ->fit(Fit::Contain, 300, 300)
            ->nonQueued();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function workAssignment()
    {
        return $this->hasOne(WorkAssignment::class, 'property_id');
    }
}
