<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsageInfo extends Model
{
    protected $fillable = [
        'device_id',
        'organization_id',
        'from_warehouse_id',
        'return_warehouse_id',
        'received_by',
        'received_by_designation',
        'received_by_contact',
        'issue_date',
        'return_date',
        'remarks',
        'issue_approval_status',
        'issue_approved_by',
        'issue_approved_at',
        'issue_approval_remarks',
        'actual_issued_at',
        'actual_returned_at',
        'return_approval_status',
        'return_approved_by',
        'return_approved_at',
        'requested_return_warehouse_id',
        'return_approval_remarks',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'return_date' => 'date',
            'issue_approved_at' => 'datetime',
            'return_approved_at' => 'datetime',
            'actual_issued_at' => 'datetime',
            'actual_returned_at' => 'datetime',
        ];
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function fromWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'from_warehouse_id');
    }

    public function returnWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'return_warehouse_id');
    }

    public function requestedReturnWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'requested_return_warehouse_id');
    }

    public function issueApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issue_approved_by');
    }

    public function returnApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'return_approved_by');
    }
}
