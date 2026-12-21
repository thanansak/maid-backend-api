<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Bank extends Model implements HasMedia
{
    use HasUuids, InteractsWithMedia;

    protected $keyType = 'string'; 
    public $incrementing = false;
    protected $table = "banks";
    protected $fillable = [
        'title_en',
        'title_th',
        'sort',
        'publish',
    ];

    protected $appends = ['name'];

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => $attributes['title_th'] ?? $attributes['title_en'] ?? null,
        );
    }
    
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('bank')->singleFile();
    }
    public function registerMediaConversions(?Media $media = null): void
    {
        $this
            ->addMediaConversion('preview')
            ->fit(Fit::Contain, 300, 300)
            ->nonQueued();
    }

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


    public function employeeBankAccounts()
    {
        return $this->hasMany(EmployeeBankAccount::class);
    }
}
