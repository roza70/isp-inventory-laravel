@extends('layouts.app')

@section('content')

<div class="isp-devices-page">

  {{-- Page Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h2 class="mb-1">Edit Device</h2>
      <p class="text-muted mb-0">
        Update the registered device information.
      </p>
    </div>

    <a href="{{ route('devices.index') }}" class="btn btn-light border">
      <i class="bi bi-arrow-left me-1"></i> Back to Devices
    </a>
  </div>

  {{-- Validation Errors --}}
  @if ($errors->any())
  <div class="alert alert-danger">
    <strong>Please check the following errors:</strong>
    <ul class="mb-0 mt-2">
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  {{-- Edit Device Card --}}
  <div class="card border-0 shadow-sm">

    <div class="card-header bg-white border-bottom py-3">
      <h5 class="mb-0">
        <i class="bi bi-pencil-square text-primary me-2"></i>
        Device Information
      </h5>
    </div>

    <div class="card-body p-4">

      <form action="{{ route('devices.update', $device->id) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-4">

          <x-image-upload :current-url="$device->image_url" :removable="(bool) $device->image_path" label="Individual device image" />

          {{-- Product --}}
          <div class="col-md-6">
            <label for="product_id" class="form-label fw-semibold">
              Product Model <span class="text-danger">*</span>
            </label>

            <select
              name="product_id"
              id="product_id"
              class="form-select @error('product_id') is-invalid @enderror"
              required>
              @foreach($products as $product)
              <option
                value="{{ $product->id }}"
                {{ old('product_id', $device->product_id) == $product->id ? 'selected' : '' }}>
                {{ $product->brand }} - {{ $product->model_name }}
              </option>
              @endforeach
            </select>

            @error('product_id')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- Condition --}}
          <div class="col-md-6">
            <label for="condition" class="form-label fw-semibold">
              Condition <span class="text-danger">*</span>
            </label>

            <select
              name="condition"
              id="condition"
              class="form-select @error('condition') is-invalid @enderror"
              required>
              <option value="new" {{ old('condition', $device->condition) == 'new' ? 'selected' : '' }}>
                New
              </option>

              <option value="old" {{ old('condition', $device->condition) == 'old' ? 'selected' : '' }}>
                Old
              </option>
            </select>

            @error('condition')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- Serial Number --}}
          <div class="col-md-6">
            <label for="serial_number" class="form-label fw-semibold">
              Serial Number
            </label>

            <input
              type="text"
              name="serial_number"
              id="serial_number"
              class="form-control @error('serial_number') is-invalid @enderror"
              value="{{ old('serial_number', $device->serial_number) }}"
              maxlength="255"
              placeholder="Enter device serial number">

            @error('serial_number')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- MAC Address --}}
          <div class="col-md-6">
            <label for="mac_address" class="form-label fw-semibold">
              MAC Address
            </label>

            <input
              type="text"
              name="mac_address"
              id="mac_address"
              class="form-control @error('mac_address') is-invalid @enderror"
              value="{{ old('mac_address', $device->mac_address) }}"
              maxlength="255"
              placeholder="Enter device MAC address">

            @error('mac_address')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- Identification Note --}}
          <div class="col-12">
            <div class="alert alert-info mb-0">
              <i class="bi bi-info-circle me-2"></i>
              <strong>Device identification:</strong>
              Provide at least one identifier — Serial Number or MAC Address.
            </div>
          </div>

          {{-- Current Status --}}
          <div class="col-md-6">
            <label for="status" class="form-label fw-semibold">
              Current Status
            </label>

            <input
              type="text"
              id="status"
              class="form-control"
              value="{{ ucwords(str_replace('_', ' ', $device->status)) }}"
              readonly>

            <small class="text-muted">
              Status is managed through the relevant inventory workflow.
            </small>
          </div>

          {{-- Warehouse --}}
          <div class="col-md-6">
            <label for="current_warehouse_id" class="form-label fw-semibold">
              Warehouse
            </label>

            <select
              name="current_warehouse_id"
              id="current_warehouse_id"
              class="form-select @error('current_warehouse_id') is-invalid @enderror">
              <option value="">Not Assigned</option>

              @foreach($warehouses as $warehouse)
              <option
                value="{{ $warehouse->id }}"
                {{ old('current_warehouse_id', $device->current_warehouse_id) == $warehouse->id ? 'selected' : '' }}>
                {{ $warehouse->name }}
              </option>
              @endforeach
            </select>

            @error('current_warehouse_id')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- Remarks --}}
          <div class="col-12">
            <label for="remarks" class="form-label fw-semibold">
              Remarks
            </label>

            <textarea
              name="remarks"
              id="remarks"
              rows="4"
              class="form-control @error('remarks') is-invalid @enderror"
              placeholder="Enter additional information (optional)">{{ old('remarks', $device->remarks) }}</textarea>

            @error('remarks')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

        </div>

        <hr class="my-4">

        {{-- Form Actions --}}
        <div class="d-flex flex-wrap justify-content-end gap-2">

          <a href="{{ route('devices.index') }}" class="btn btn-light border px-4">
            Cancel
          </a>

          <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i>
            Update Device
          </button>

        </div>

      </form>

    </div>
  </div>

</div>

@endsection