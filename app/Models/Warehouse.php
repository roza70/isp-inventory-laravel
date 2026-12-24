<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'name',
        'location',
        'contact_person',
        'contact_number',
        'remarks',
    ];

    public function devices()
    {
        return $this->hasMany(Device::class, 'current_warehouse_id');
    }
}
