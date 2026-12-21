<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Employee extends Model implements HasMedia
{
    use HasUuids, InteractsWithMedia;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'code',
        'first_name',
        'last_name',
        'nickname',
        'birthday',
        'phone_number',
        'line_id',
        'citizen_id',
        'type',
        'social_security_fund',
        'emergency_contact_name',
        'emergency_phone_number',
        'emergency_contact_relationship',
        'position_id',
        'education_level_id',
        'gender_id',
        'prefix_id',
        'sort',
        'publish',
    ];

    protected $casts = [
        'social_security_fund' => 'boolean',
        'publish'              => 'boolean',
    ];

    protected $appends = ['avatar_url', 'document_urls'];

    // ── Media collections ─────────────────────────────────

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('copy_id_card');
        $this->addMediaCollection('copy_education');
        $this->addMediaCollection('employee');
        $this->addMediaCollection('copy_house_registration');
        $this->addMediaCollection('passport');
        $this->addMediaCollection('documents');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this
            ->addMediaConversion('preview')
            ->fit(Fit::Contain, 300, 300)
            ->nonQueued();
    }

    // ── Accessors / Mutators ──────────────────────────────

    public function getAvatarUrlAttribute(): ?string
    {
        $url = $this->getFirstMediaUrl('employee', 'preview');
        return $url ?: null;
    }

    public function getDocumentUrlsAttribute(): array
    {
        return $this->getMedia('documents')->map(function ($media) {
            return [
                'id'   => $media->id,
                'url'  => $media->getUrl(),
                'name' => $media->file_name,
            ];
        })->toArray();
    }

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

    // ── Relationships ─────────────────────────────────────

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function educationLevel()
    {
        return $this->belongsTo(EducationLevel::class);
    }

    public function gender()
    {
        return $this->belongsTo(Gender::class);
    }

    public function prefix()
    {
        return $this->belongsTo(Prefix::class);
    }

    public function bankAccounts()
    {
        return $this->hasMany(EmployeeBankAccount::class);
    }

    public function salaries()
    {
        return $this->hasMany(EmployeeSalary::class);
    }

    public function addresses()
    {
        return $this->hasMany(EmployeeAddress::class);
    }

    public function contracts()
    {
        return $this->hasMany(EmployeeContract::class);
    }

    public function groupEmployee()
    {
        return $this->hasOne(GroupEmployee::class);
    }
}
