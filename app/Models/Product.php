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
        $path = $this->image_path;

        if (!$path) {
            return asset('images/device-placeholder.svg');
        }

        // Already stored as a complete URL.
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        // Check Cloudinary first.
        if (Storage::disk('cloudinary')->exists($path)) {
            return Storage::disk('cloudinary')->url($path);
        }

        // Support existing local images.
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        return asset('images/device-placeholder.svg');
    }
}
