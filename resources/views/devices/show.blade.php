@extends('layouts.app')

@section('content')

@php
use Illuminate\Support\Carbon;

/*
|--------------------------------------------------------------------------
| Device Lifecycle Events
|--------------------------------------------------------------------------
*/

$events = [];

$formatDate = fn ($value) => $value
? Carbon::parse($value)->format('d M Y')
: null;

$formatDateTime = fn ($value) => $value
? Carbon::parse($value)->format('d M Y, h:i A')
: null;

$recordedAt = fn ($record) => $record->created_at
? $formatDateTime($record->created_at)
: null;

// 1. Device Created
if ($device->created_at) {
$events[] = [
'date' => $device->created_at,
'title' => 'Device Created',
'category' => 'created',
'icon' => 'bi-plus-circle-fill',
'description' => 'This device was registered in the inventory system.',
'time' => $formatDateTime($device->created_at),
'details' => [
'Added Date & Time' => $formatDateTime($device->created_at),
],
];
}

// 2. Initial Batch Receiving
if ($device->deviceBatch) {
$batch = $device->deviceBatch;

$events[] = [
'date' => $batch->received_date,
'title' => 'Stock Received',
'category' => 'received',
'icon' => 'bi-box-seam-fill',
'description' => 'Device received through batch entry.',
'time' => $recordedAt($batch),
'details' => array_filter([
'Received Date' => $formatDate($batch->received_date),
'Recorded At' => $recordedAt($batch),
'Received From' => $batch->received_from,
'Organization' => $batch->organization?->name,
'Warehouse' => $batch->warehouse?->name,
'Contact Number' => $batch->contact_number,
'Batch Quantity' => $batch->quantity,
'Remarks' => $batch->remarks,
], fn ($value) => $value !== null && $value !== ''),
];
}

// 3. Legacy Stock Receipts
foreach ($device->stockReceipts as $receipt) {
$events[] = [
'date' => $receipt->received_date,
'title' => 'Stock Receipt',
'category' => 'received',
'icon' => 'bi-box-arrow-in-down',
'description' => 'A stock receipt record was saved for this device.',
'time' => $recordedAt($receipt),
'details' => array_filter([
'Received Date' => $formatDate($receipt->received_date),
'Recorded At' => $recordedAt($receipt),
'Warehouse' => $receipt->warehouse?->name,
'Remarks' => $receipt->remarks,
], fn ($value) => $value !== null && $value !== ''),
];
}

// 4. Organization Issue and Return History
foreach ($device->usageInfos as $usage) {
$usageDetails = array_filter([
'Organization / Branch' => $usage->organization?->name,
'Receiver Name' => $usage->received_by,
'Designation' => $usage->received_by_designation,
'Contact Number' => $usage->received_by_contact,
'Remarks' => $usage->remarks,
], fn ($value) => $value !== null && $value !== '');

// Show issue event only after Admin approval.
if (
$usage->issue_approval_status === 'approved'
&& $usage->issue_date
) {
$issueTimestamp = $usage->issue_approved_at;

$events[] = [
'date' => $issueTimestamp ?? $usage->issue_date,
'title' => 'Issued to Organization',
'category' => 'issued',
'icon' => 'bi-building-fill-check',
'description' => 'Device assigned to an organization or branch.',
'time' => $issueTimestamp
? $issueTimestamp->format('h:i A')
: null,
'details' => array_merge([
'Issue Date' => $formatDate($usage->issue_date),
'Issue Time' => $issueTimestamp
? $issueTimestamp->format('h:i A')
: 'Not recorded in database',
'Issue Approved At' => $issueTimestamp
? $formatDateTime($issueTimestamp)
: 'Not recorded in database',
'From Warehouse' => $usage->fromWarehouse?->name,
], $usageDetails),
];
}

// Show return event only after Admin approval.
if (
$usage->return_date
&& $usage->return_approval_status === 'approved'
) {
$returnTimestamp = $usage->return_approved_at;

$events[] = [
'date' => $returnTimestamp ?? $usage->return_date,
'title' => 'Device Returned',
'category' => 'returned',
'icon' => 'bi-arrow-return-left',
'description' => 'Device return was approved and recorded.',
'time' => $returnTimestamp
? $returnTimestamp->format('h:i A')
: null,
'details' => array_filter([
'Return Date' => $formatDate($usage->return_date),
'Return Time' => $returnTimestamp
? $returnTimestamp->format('h:i A')
: 'Not recorded in database',
'Return Approved At' => $returnTimestamp
? $formatDateTime($returnTimestamp)
: 'Not recorded in database',
'Organization / Branch' => $usage->organization?->name,
'Receiver Name' => $usage->received_by,
'Return Warehouse' => $usage->returnWarehouse?->name,
'Remarks' => $usage->remarks,
], fn ($value) => $value !== null && $value !== ''),
];
}
}

// 5. Warehouse Transfers
foreach ($device->warehouseTransfers as $transfer) {
$events[] = [
'date' => $transfer->transfer_date,
'title' => 'Warehouse Transfer',
'category' => 'transfer',
'icon' => 'bi-arrow-left-right',
'description' => 'Device movement between warehouses.',
'time' => $recordedAt($transfer),
'details' => array_filter([
'Transfer Date' => $formatDate($transfer->transfer_date),
'Recorded At' => $recordedAt($transfer),
'From Warehouse' => $transfer->fromWarehouse?->name,
'To Warehouse' => $transfer->toWarehouse?->name,
'Approval Status' => $transfer->approval_status
? ucfirst($transfer->approval_status) : null,
'Approved By' => $transfer->approver?->name,
'Approved At' => $formatDateTime($transfer->approved_at),
'Approval Remarks' => $transfer->approval_remarks,
'Transfer Remarks' => $transfer->remarks,
], fn ($value) => $value !== null && $value !== ''),
];
}

// 6. Fault and Repair History
foreach ($device->faultyDevices as $fault) {
$events[] = [
'date' => $fault->fault_date,
'title' => 'Fault / Repair Record',
'category' => 'fault',
'icon' => 'bi-tools',
'description' => 'A fault or repair record was registered.',
'time' => $recordedAt($fault),
'details' => array_filter([
'Fault Date' => $formatDate($fault->fault_date),
'Recorded At' => $recordedAt($fault),
'Fault Description' => $fault->fault_description,
'Resolution Status' => $fault->resolution_status
? ucfirst(str_replace('_', ' ', $fault->resolution_status)) : null,
'Remarks' => $fault->remarks,
], fn ($value) => $value !== null && $value !== ''),
];
}

// 7. Stock Adjustments
foreach ($device->stockAdjustments as $adjustment) {
$events[] = [
'date' => $adjustment->adjustment_date,
'title' => 'Stock Adjustment',
'category' => 'adjustment',
'icon' => 'bi-sliders',
'description' => 'A stock adjustment record was registered.',
'time' => $recordedAt($adjustment),
'details' => array_filter([
'Adjustment Date' => $formatDate($adjustment->adjustment_date),
'Recorded At' => $recordedAt($adjustment),
'Adjustment Type' => $adjustment->adjustment_type
? ucfirst($adjustment->adjustment_type) : null,
'Reason' => $adjustment->reason,
'Warehouse' => $adjustment->warehouse?->name,
'Approval Status' => $adjustment->approval_status
? ucfirst($adjustment->approval_status) : null,
'Approved By' => $adjustment->approver?->name,
'Approved At' => $formatDateTime($adjustment->approved_at),
'Remarks' => $adjustment->remarks,
], fn ($value) => $value !== null && $value !== ''),
];
}

// 8. Wastage History
foreach ($device->wastages as $wastage) {
$events[] = [
'date' => $wastage->wastage_date,
'title' => 'Device Marked as Wasted',
'category' => 'wastage',
'icon' => 'bi-trash3-fill',
'description' => 'A wastage record was registered for this device.',
'time' => $recordedAt($wastage),
'details' => array_filter([
'Wastage Date' => $formatDate($wastage->wastage_date),
'Recorded At' => $recordedAt($wastage),
'Reason' => $wastage->reason,
'Remarks' => $wastage->remarks,
], fn ($value) => $value !== null && $value !== ''),
];
}

// 9. Router Transactions
foreach ($device->routerTransactions as $transaction) {
$events[] = [
'date' => $transaction->delivery_date,
'title' => 'Router Transaction',
'category' => 'transaction',
'icon' => 'bi-router-fill',
'description' => 'A router transaction record is available.',
'time' => $recordedAt($transaction),
'details' => array_filter([
'Delivery Date' => $formatDate($transaction->delivery_date),
'Recorded At' => $recordedAt($transaction),
'Organization' => $transaction->organization?->name,
'Transaction Status' => $transaction->status
? ucfirst(str_replace('_', ' ', $transaction->status)) : null,
'Remarks' => $transaction->remarks,
], fn ($value) => $value !== null && $value !== ''),
];
}

// Sort lifecycle events by actual event date and recorded time.
usort($events, function ($a, $b) {
$getSortKey = function ($event) {
if (empty($event['date'])) {
return '9999-12-31 23:59:59';
}

$date = Carbon::parse($event['date'])->format('Y-m-d');

$time = !empty($event['time'])
? Carbon::parse($event['time'])->format('H:i:s')
: '00:00:00';

return $date . ' ' . $time;
};

return strcmp($getSortKey($a), $getSortKey($b));
});

// Add the device's actual current warehouse as the final lifecycle event.
if ($device->warehouse) {
$events[] = [
'date' => null,
'title' => 'Current Warehouse',
'category' => 'current_warehouse',
'icon' => 'bi-geo-alt-fill',
'description' => 'This device is currently stored at this warehouse.',
'time' => null,
'details' => [
'Current Warehouse' => $device->warehouse->name,
],
];
}

$statusLabels = [
'in_stock' => 'In Stock',
'in_use' => 'In Use',
'faulty' => 'Faulty',
'written_off' => 'Written Off',
'wasted' => 'Wasted',
];

$statusColors = [
'in_stock' => 'success',
'in_use' => 'primary',
'faulty' => 'danger',
'written_off' => 'dark',
'wasted' => 'secondary',
];

$nodeClasses = [
'created' => 'lifecycle-created',
'received' => 'lifecycle-received',
'issued' => 'lifecycle-issued',
'returned' => 'lifecycle-returned',
'transfer' => 'lifecycle-transfer',
'fault' => 'lifecycle-fault',
'adjustment' => 'lifecycle-adjustment',
'wastage' => 'lifecycle-wastage',
'transaction' => 'lifecycle-transaction',
'current_warehouse' => 'lifecycle-current-warehouse',
];
@endphp

<style>
  .device-show-page {
    padding-bottom: 30px;
  }

  .device-show-card {
    border: 1px solid #e8edf5;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 4px 18px rgba(25, 45, 80, .045);
    height: 100%;
    overflow: hidden;
  }

  .device-show-card-header {
    padding: 17px 20px;
    border-bottom: 1px solid #e9eef5;
    background: #f8faff;
  }

  .device-show-card-body {
    padding: 22px;
  }

  .device-detail-image {
    width: 100%;
    max-width: 250px;
    height: 180px;
    object-fit: contain;
    background: #f7f9fc;
    border: 1px solid #e9eef5;
    border-radius: 12px;
    padding: 12px;
  }

  .device-info-item {
    min-height: 65px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f0f2f6;
  }

  .device-info-label {
    display: block;
    color: #8290a5;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .055em;
    margin-bottom: 5px;
  }

  .device-info-value {
    color: #26364d;
    font-weight: 600;
    font-size: 14px;
    overflow-wrap: anywhere;
  }

  .device-lifecycle {
    position: relative;
    padding-left: 10px;
  }

  .lifecycle-event {
    position: relative;
    padding: 0 0 25px 43px;
  }

  .lifecycle-event:not(:last-child)::before {
    content: "";
    position: absolute;
    top: 35px;
    bottom: -2px;
    left: 16px;
    width: 2px;
    background: #e4eaf2;
  }

  .lifecycle-node {
    position: absolute;
    left: 0;
    top: 0;
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: #fff;
    font-size: 14px;
    z-index: 1;
    box-shadow: 0 3px 8px rgba(0, 0, 0, .12);
  }

  .lifecycle-node.lifecycle-current-warehouse {
    width: 38px;
    height: 38px;
    left: -2px;
    top: -2px;
    background: #16a34a;
    border: 3px solid #eafff0;
    box-shadow: 0 0 0 4px rgba(22, 163, 74, .13);
    animation: warehouse-pin-pulse 1.8s ease-in-out infinite;
    z-index: 2;
  }

  .lifecycle-node.lifecycle-previous-warehouse {
    background: #dc3545;
    border: 3px solid #fff;
    outline: 2px dotted #dc3545;
    outline-offset: 3px;
    box-shadow: 0 3px 9px rgba(220, 53, 69, .2);
  }

  @keyframes warehouse-pin-pulse {

    0%,
    100% {
      box-shadow: 0 0 0 4px rgba(22, 163, 74, .13);
    }

    50% {
      box-shadow: 0 0 0 9px rgba(22, 163, 74, .05),
        0 0 17px rgba(22, 163, 74, .35);
    }
  }

  .lifecycle-created {
    background: #3478e5;
  }

  .lifecycle-received {
    background: #12a6b5;
  }

  .lifecycle-issued {
    background: #8156c7;
  }

  .lifecycle-returned {
    background: #20a477;
  }

  .lifecycle-transfer {
    background: #e99a32;
  }

  .lifecycle-fault {
    background: #dc5965;
  }

  .lifecycle-adjustment {
    background: #718096;
  }

  .lifecycle-wastage {
    background: #bd4b58;
  }

  .lifecycle-transaction {
    background: #66758b;
  }

  .lifecycle-event-card {
    border: 1px solid #e9edf4;
    border-left: 4px solid #718096;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 4px 12px rgba(30, 50, 80, .045);
    transition: box-shadow .2s ease, transform .2s ease;
  }

  .lifecycle-event-card:hover {
    box-shadow: 0 8px 20px rgba(30, 50, 80, .09);
    transform: translateY(-2px);
  }

  .lifecycle-event:has(.lifecycle-created) .lifecycle-event-card {
    border-left-color: #3478e5;
  }

  .lifecycle-event:has(.lifecycle-received) .lifecycle-event-card {
    border-left-color: #12a6b5;
  }

  .lifecycle-event:has(.lifecycle-issued) .lifecycle-event-card {
    border-left-color: #8156c7;
  }

  .lifecycle-event:has(.lifecycle-returned) .lifecycle-event-card {
    border-left-color: #20a477;
  }

  .lifecycle-event:has(.lifecycle-transfer) .lifecycle-event-card {
    border-left-color: #e99a32;
  }

  .lifecycle-event:has(.lifecycle-fault) .lifecycle-event-card {
    border-left-color: #dc5965;
  }

  .lifecycle-event:has(.lifecycle-adjustment) .lifecycle-event-card {
    border-left-color: #718096;
  }

  .lifecycle-event:has(.lifecycle-wastage) .lifecycle-event-card {
    border-left-color: #bd4b58;
  }

  .lifecycle-event:has(.lifecycle-transaction) .lifecycle-event-card {
    border-left-color: #66758b;
  }

  .lifecycle-event-header {
    padding: 12px 14px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    background: linear-gradient(100deg, #f8faff, #fff);
    border-bottom: 1px solid #edf0f5;
  }

  .lifecycle-event-title {
    color: #26364d;
    font-weight: 700;
    font-size: 14px;
  }

  .lifecycle-event-date {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 9px;
    border-radius: 20px;
    background: #f0f4fa;
    color: #77869b;
    font-size: 12px;
    font-weight: 600;
  }

  .lifecycle-event-body {
    padding: 13px 14px;
  }

  .lifecycle-description {
    color: #718096;
    font-size: 12px;
    margin-bottom: 10px;
  }

  .lifecycle-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
  }

  .lifecycle-detail-item {
    min-width: 0;
    padding: 9px 10px;
    border-radius: 8px;
    background: #f7f9fc;
  }

  .lifecycle-detail-label {
    display: block;
    font-size: 10px;
    font-weight: 700;
    color: #8491a5;
    text-transform: uppercase;
    margin-bottom: 4px;
  }

  .lifecycle-detail-value {
    display: block;
    color: #34445b;
    font-size: 12px;
    font-weight: 600;
    overflow-wrap: anywhere;
    white-space: pre-line;
  }

  .device-status-panel {
    border-radius: 12px;
    padding: 15px;
    background: #f5f8fd;
    border: 1px solid #e7edf6;
  }

  .lifecycle-empty {
    padding: 35px 20px;
    border: 1px dashed #d6deea;
    border-radius: 12px;
    text-align: center;
    color: #8491a5;
    background: #fafbfd;
  }

  @media (prefers-reduced-motion: reduce) {
    .lifecycle-node.lifecycle-current-warehouse {
      animation: none;
    }
  }

  @media (max-width:575px) {
    .lifecycle-detail-grid {
      grid-template-columns: 1fr;
    }

    .device-show-card-body {
      padding: 16px;
    }
  }

  /* Lifecycle event sequence */
  .lifecycle-event-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
  }

  .lifecycle-sequence {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 29px;
    width: 29px;
    height: 29px;
    border-radius: 50%;
    background: #edf3ff;
    border: 1px solid #d8e5ff;
    color: #315fba;
    font-size: 11px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }

  .lifecycle-event-title {
    line-height: 1.35;
  }

  .lifecycle-event-body {
    padding: 10px 13px 12px;
  }

  .lifecycle-event-details {
    min-width: 0;
  }

  .lifecycle-event-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    cursor: pointer;
    list-style: none;
  }

  .lifecycle-event-header::-webkit-details-marker {
    display: none;
  }

  .lifecycle-event-header::after {
    content: "+";
    display: inline-flex;
    flex: 0 0 25px;
    width: 25px;
    height: 25px;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #f1f5f9;
    color: #475569;
    font-size: 17px;
    font-weight: 700;
  }

  .lifecycle-event-details[open] .lifecycle-event-header::after {
    content: "−";
    background: #eaf1ff;
    color: #315fba;
  }

  .lifecycle-event-header:focus-visible {
    outline: 2px solid #86aaf5;
    outline-offset: -2px;
    border-radius: 8px;
  }

  @media (max-width: 575px) {
    .lifecycle-event-header {
      flex-wrap: wrap;
    }
  }
</style>

<div class="isp-devices-page device-show-page">

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h2 class="mb-1 fw-bold">Device Details & Lifecycle</h2>
      <p class="text-muted mb-0">Complete device information and recorded inventory movement history.</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('devices.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Back to Devices
      </a>

      @if (auth()->check() && auth()->user()->isAdmin())
      <a href="{{ route('devices.edit', $device->id) }}" class="btn btn-primary">
        <i class="bi bi-pencil-square me-1"></i> Edit Device
      </a>
      @endif
    </div>
  </div>

  <div class="row g-4 align-items-start">

    {{-- DEVICE DETAILS --}}
    <div class="col-xl-5 col-lg-5">
      <div class="device-show-card">
        <div class="device-show-card-header">
          <h5 class="mb-0 fw-bold">
            <i class="bi bi-hdd-network text-primary me-2"></i> Device Details
          </h5>
        </div>

        <div class="device-show-card-body">
          <div class="text-center mb-4">
            <img src="{{ $device->image_url }}"
              alt="{{ $device->product?->model_name ?? 'Device' }}"
              class="device-detail-image">
          </div>

          <div class="row g-3">
            <div class="col-12 device-info-item">
              <span class="device-info-label">PRODUCT MODEL</span>
              <div class="device-info-value">
                {{ $device->product?->brand ?? 'N/A' }} -
                {{ $device->product?->model_name ?? 'N/A' }}
              </div>
            </div>

            <div class="col-6 device-info-item">
              <span class="device-info-label">DEVICE TYPE</span>
              <div class="device-info-value">{{ $device->product?->type ?? 'N/A' }}</div>
            </div>

            <div class="col-6 device-info-item">
              <span class="device-info-label">CONDITION</span>
              <div class="device-info-value">
                <span class="badge {{ $device->condition === 'new' ? 'bg-success' : 'bg-secondary' }}">
                  {{ ucfirst($device->condition ?? 'N/A') }}
                </span>
              </div>
            </div>

            <div class="col-6 device-info-item">
              <span class="device-info-label">SERIAL NUMBER</span>
              <div class="device-info-value">{{ $device->serial_number ?? 'N/A' }}</div>
            </div>

            <div class="col-6 device-info-item">
              <span class="device-info-label">MAC ADDRESS</span>
              <div class="device-info-value">{{ $device->mac_address ?? 'N/A' }}</div>
            </div>

            <div class="col-6 device-info-item">
              <span class="device-info-label">ADDED DATE & TIME</span>
              <div class="device-info-value">
                {{ $device->created_at ? $formatDateTime($device->created_at) : 'N/A' }}
              </div>
            </div>

            <div class="col-6 device-info-item">
              <span class="device-info-label">CURRENT STATUS</span>
              <div class="device-info-value">
                <span class="badge bg-{{ $statusColors[$device->status] ?? 'secondary' }}">
                  {{ $statusLabels[$device->status] ?? ucfirst(str_replace('_', ' ', $device->status ?? 'Unknown')) }}
                </span>
              </div>
            </div>

            <div class="col-12 device-info-item">
              <span class="device-info-label">CURRENT WAREHOUSE</span>
              <div class="device-info-value">
                <i class="bi bi-building text-primary me-1"></i>
                {{ $device->warehouse?->name ?? 'Not Assigned' }}
              </div>
            </div>

            <div class="col-12">
              <span class="device-info-label">REMARKS</span>
              <div class="bg-light rounded-3 p-3 small">
                {{ $device->remarks ?: 'No remarks available.' }}
              </div>
            </div>
          </div>

          <div class="device-status-panel mt-4">
            <div class="d-flex align-items-center gap-2 mb-2">
              <i class="bi bi-activity text-primary"></i>
              <strong class="small">Current Device Status</strong>
            </div>

            <div class="fw-bold">
              {{ $statusLabels[$device->status] ?? ucfirst(str_replace('_', ' ', $device->status ?? 'Unknown')) }}
            </div>

            <div class="small text-muted mt-1">
              @if ($device->status === 'in_stock')
              This device is currently recorded as available in inventory.
              @elseif ($device->status === 'in_use')
              This device is currently recorded as assigned or in use.
              @elseif ($device->status === 'faulty')
              This device is currently recorded as faulty.
              @elseif ($device->status === 'written_off')
              This device is currently recorded as written off.
              @elseif ($device->status === 'wasted')
              This device is currently recorded as wasted.
              @else
              Current status is recorded in the device database.
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- DEVICE LIFECYCLE --}}
    <div class="col-xl-7 col-lg-7" id="device-lifecycle">
      <div class="device-show-card">
        <div class="device-show-card-header">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0 fw-bold">
              <i class="bi bi-diagram-3-fill text-primary me-2"></i> Device Lifecycle
            </h5>

            <div class="d-flex flex-wrap align-items-center gap-2">
              <span class="badge bg-light text-dark border">
                {{ count($events) }} Recorded Events
              </span>

              <button
                type="button"
                class="btn btn-sm btn-outline-primary"
                onclick="document.querySelectorAll('.lifecycle-event-details').forEach(event => event.open = true)">
                <i class="bi bi-arrows-expand me-1"></i>
                Expand All
              </button>

              <button
                type="button"
                class="btn btn-sm btn-outline-secondary"
                onclick="document.querySelectorAll('.lifecycle-event-details').forEach(event => event.open = false)">
                <i class="bi bi-arrows-collapse me-1"></i>
                Collapse All
              </button>
            </div>
          </div>

          <p class="small text-muted mb-0 mt-2">
            Chronological history based on available inventory records.
          </p>
        </div>

        <div class="device-show-card-body">
          @if (count($events))
          <div class="device-lifecycle">
            @foreach ($events as $event)
            <div class="lifecycle-event">
              <div class="lifecycle-node {{ $nodeClasses[$event['category']] ?? 'lifecycle-adjustment' }} {{ in_array($event['category'], ['received', 'issued', 'returned', 'transfer'], true) && count(array_filter(array_intersect_key($event['details'] ?? [], array_flip(['Warehouse', 'From Warehouse', 'To Warehouse', 'Return Warehouse'])))) > 0 ? 'lifecycle-previous-warehouse' : '' }}">
                <i class="bi {{ $event['category'] === 'current_warehouse' ? 'bi-geo-alt-fill' : $event['icon'] }}"></i>
              </div>

              <div class="lifecycle-event-card">
                <details class="lifecycle-event-details" @if ($loop->last) open @endif>
                  <summary class="lifecycle-event-header">
                    <div class="lifecycle-event-heading">
                      <span class="lifecycle-sequence">{{ sprintf('%02d', $loop->iteration) }}</span>
                      <div class="lifecycle-event-title">{{ $event['title'] }}</div>
                    </div>

                    <div class="lifecycle-event-date">
                      <i class="bi bi-calendar3"></i>

                      @if ($event['category'] === 'current_warehouse')
                      <span class="text-success fw-bold">LIVE LOCATION</span>
                      @elseif ($event['date'])
                      {{ $formatDate($event['date']) }}
                      @else
                      Date not recorded
                      @endif

                      @if (!empty($event['time']))
                      <span class="mx-1">-</span>
                      <i class="bi bi-clock"></i>
                      {{ Carbon::parse($event['time'])->format('h:i A') }}
                      @endif
                    </div>
                  </summary>

                  <div class="lifecycle-event-body">
                    <p class="lifecycle-description">{{ $event['description'] }}</p>

                    @if (!empty($event['details']))
                    <div class="lifecycle-detail-grid">
                      @foreach ($event['details'] as $label => $value)
                      <div class="lifecycle-detail-item">
                        <span class="lifecycle-detail-label">{{ $label }}</span>
                        <span class="lifecycle-detail-value">{{ $value }}</span>
                      </div>
                      @endforeach
                    </div>
                    @else
                    <div class="small text-muted">No additional details were recorded.</div>
                    @endif
                  </div>
                </details>
              </div>
            </div>
            @endforeach
          </div>
          @else
          <div class="lifecycle-empty">
            <i class="bi bi-clock-history fs-2 d-block mb-3"></i>
            <h6 class="fw-bold text-dark">No Lifecycle Records Available</h6>
            <p class="small mb-0">
              No historical receiving, assignment, transfer, repair or adjustment
              records are currently available for this device.
            </p>
          </div>
          @endif

          <div class="alert alert-light border small mt-3 mb-0">
            <i class="bi bi-info-circle text-primary me-1"></i>
            Event dates are taken from saved database records. Issue and return times
            are displayed using their respective Admin approval timestamps.
            Other event times are shown when a timestamp exists in the database.
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Bottom Actions --}}
  <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
    <a href="{{ route('devices.index') }}" class="btn btn-light border px-4">
      <i class="bi bi-arrow-left me-1"></i> Back to Devices
    </a>

    @if (auth()->check() && auth()->user()->isAdmin())
    <a href="{{ route('devices.edit', $device->id) }}" class="btn btn-primary px-4">
      <i class="bi bi-pencil-square me-1"></i> Edit Device
    </a>
    @endif
  </div>
</div>

@endsection