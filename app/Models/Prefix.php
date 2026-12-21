<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Prefix extends Model
{
    use HasUuids;

    protected $keyType = 'string'; 
    public $incrementing = false;
    protected $table = "prefixes";
    protected $fillable = [
        'title',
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

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
