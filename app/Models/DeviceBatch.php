<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeviceBatch extends Model
{
    protected $fillable = [
        'product_id',
        'condition',
        'quantity',
        'received_from',
        'organization_id',
        'contact_number',
        'warehouse_id',
        'received_date',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'received_date' => 'date',
            'quantity' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }
}
