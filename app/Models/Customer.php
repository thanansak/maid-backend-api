<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Customer extends Model
{
    use HasUuids;
    protected $keyType = 'string'; 
    public $incrementing = false;
    protected $table = "customers";
    protected $fillable = [
        'first_name',
        'last_name',
        'nickname',
        'phone_number',
        'line_id',
        'sort',
        'publish',
    ];

    public function properties()
    {
        return $this->hasMany(CustomerProperty::class);
    }
}
