<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    protected $fillable = [
        'model_name',
        'brand',
        'type',
        'image_path',
    ];

    public function getImageUrlAttribute(): string
    {
        return $this->image_path && Storage::disk('public')->exists($this->image_path)
            ? Storage::disk('public')->url($this->image_path)
            : asset('images/device-placeholder.svg');
    }
}
