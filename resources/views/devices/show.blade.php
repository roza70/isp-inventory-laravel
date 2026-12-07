@extends('layouts.app')

@section('content')

<div class="isp-devices-page">

  {{-- Page Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h2 class="mb-1">Device Details</h2>
      <p class="text-muted mb-0">
        View complete information about this registered device.
      </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('devices.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Back to Devices
      </a>

      @if (auth()->user()->isAdmin())
      <a href="{{ route('devices.edit', $device->id) }}" class="btn btn-primary">
        <i class="bi bi-pencil-square me-1"></i> Edit Device
      </a>
      @endif
    </div>
  </div>

  {{-- Device Information Card --}}
  <div class="card border-0 shadow-sm">

    <div class="card-header bg-white border-bottom py-3">
      <h5 class="mb-0">
        <i class="bi bi-hdd-network text-primary me-2"></i>
        Device Information
      </h5>
    </div>

    <div class="card-body p-4">

      <div class="row g-4">

        <div class="col-12"><img src="{{ $device->image_url }}" alt="{{ $device->product->model_name }}" class="device-detail-image"></div>

        {{-- Product --}}
        <div class="col-md-6">
          <label class="text-muted small fw-semibold">PRODUCT</label>
          <div class="fw-semibold mt-1">
            {{ $device->product->brand }} - {{ $device->product->model_name }}
          </div>
        </div>

        {{-- Device Type --}}
        <div class="col-md-6">
          <label class="text-muted small fw-semibold">DEVICE TYPE</label>
          <div class="fw-semibold mt-1">
            {{ $device->product->type ?? 'N/A' }}
          </div>
        </div>
        {{-- Condition --}}
        <div class="col-md-6">
          <label class="text-muted small fw-semibold">CONDITION</label>
          <div class="mt-1">
            <span class="badge {{ $device->condition == 'new' ? 'bg-success' : 'bg-secondary' }}">
              {{ ucfirst($device->condition) }}
            </span>
          </div>
        </div>

        {{-- Serial Number --}}
        <div class="col-md-6">
          <label class="text-muted small fw-semibold">SERIAL NUMBER</label>
          <div class="mt-1">
            {{ $device->serial_number ?? 'N/A' }}
          </div>
        </div>

        {{-- MAC Address --}}
        <div class="col-md-6">
          <label class="text-muted small fw-semibold">MAC ADDRESS</label>
          <div class="mt-1">
            {{ $device->mac_address ?? 'N/A' }}
          </div>
        </div>

        {{-- Status --}}
        <div class="col-md-6">
          <label class="text-muted small fw-semibold">CURRENT STATUS</label>
          <div class="mt-1">
            <span class="badge bg-primary">
              {{ ucfirst(str_replace('_', ' ', $device->status)) }}
            </span>
          </div>
        </div>

        {{-- Warehouse --}}
        <div class="col-md-6">
          <label class="text-muted small fw-semibold">WAREHOUSE</label>
          <div class="mt-1">
            <i class="bi bi-building text-primary me-1"></i>
            {{ $device->warehouse->name ?? 'Not Assigned' }}
          </div>
        </div>

        {{-- Remarks --}}
        <div class="col-12">
          <label class="text-muted small fw-semibold">REMARKS</label>
          <div class="bg-light rounded p-3 mt-1">
            {{ $device->remarks ?? 'No remarks available.' }}
          </div>
        </div>

      </div>

      <hr class="my-4">
      <h6 class="fw-bold mb-3">Usage history</h6>
      @forelse($device->usageInfos as $usage)
        <div class="border rounded p-3 mb-2">
          <div class="d-flex flex-wrap justify-content-between gap-2"><strong>{{ $usage->organization->name }}</strong><span class="text-muted">Issued {{ $usage->issue_date?->format('M j, Y') ?? 'N/A' }}{{ $usage->return_date ? ' | Returned '.$usage->return_date->format('M j, Y') : ' | Active' }}</span></div>
          @if($usage->remarks)<div class="small text-muted mt-1">{{ $usage->remarks }}</div>@endif
        </div>
      @empty
        <p class="text-muted">No usage history.</p>
      @endforelse

      <hr class="my-4">
      <h6 class="fw-bold mb-3">Router transactions</h6>
      @forelse($device->routerTransactions as $transaction)
        <div class="border rounded p-3 mb-2 d-flex flex-wrap justify-content-between gap-2">
          <strong>{{ $transaction->organization->name }}</strong>
          <span class="text-muted">{{ ucfirst($transaction->status) }} Â· {{ \Illuminate\Support\Carbon::parse($transaction->delivery_date)->format('M j, Y') }}</span>
        </div>
      @empty
        <p class="text-muted">No router transactions.</p>
      @endforelse

      <hr class="my-4">

      {{-- Actions --}}
      <div class="d-flex flex-wrap justify-content-end gap-2">
        <a href="{{ route('devices.index') }}" class="btn btn-light border px-4">
          Back
        </a>

        @if (auth()->user()->isAdmin())
        <a href="{{ route('devices.edit', $device->id) }}" class="btn btn-primary px-4">
          <i class="bi bi-pencil-square me-1"></i>
          Edit Device
        </a>
        @endif
      </div>

    </div>
  </div>

</div>

@endsection

