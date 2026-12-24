<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Device extends Model
{
    protected $fillable = [
        'product_id',
        'device_batch_id',
        'serial_number',
        'mac_address',
        'condition',
        'status',
        'current_warehouse_id',
        'remarks',
        'image_path',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function deviceBatch(): BelongsTo
    {
        return $this->belongsTo(DeviceBatch::class);
    }

    public function getImageUrlAttribute(): string
    {
        foreach ([$this->image_path, $this->product?->image_path] as $path) {
            if (!$path) {
                continue;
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
        }

        return asset('images/device-placeholder.svg');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'current_warehouse_id');
    }

    public function usageInfos(): HasMany
    {
        return $this->hasMany(UsageInfo::class);
    }

    public function faultyDevices(): HasMany
    {
        return $this->hasMany(FaultyDevice::class);
    }

    public function warehouseTransfers(): HasMany
    {
        return $this->hasMany(WarehouseTransfer::class);
    }

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }

    public function stockReceipts(): HasMany
    {
        return $this->hasMany(StockReceipt::class);
    }

    public function routerTransactions(): HasMany
    {
        return $this->hasMany(RouterTransaction::class);
    }

    public function wastages(): HasMany
    {
        return $this->hasMany(Wastage::class);
    }
}
