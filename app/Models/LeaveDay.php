<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class LeaveDay extends Model implements HasMedia
{
    use HasUuids, InteractsWithMedia;

    protected $table = 'leave_days';

    protected $fillable = [
        'start_date',
        'end_date',
        'total',
        'note',
        'leave_type_id',
        'employee_id',
        'status',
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

    /**
     * ตั้งค่าการเก็บไฟล์เอกสารที่เกี่ยวข้อง
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('leave_documents');
    }

    /**
     * ความสัมพันธ์: การลานี้เป็นของพนักงานคนใด
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function leavetype(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }
}
