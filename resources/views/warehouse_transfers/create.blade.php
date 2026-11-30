@extends('layouts.app')
@section('content')
<div class="isp-devices-page">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Transfer Device Between Warehouses</h2>
        <p class="text-muted mb-0">Request a device transfer to another warehouse.</p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-arrow-left-right me-2 text-primary"></i>
                Transfer Information
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('warehouse-transfers.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="device_id" class="form-label fw-semibold">
                        Device <span class="text-danger">*</span>
                    </label>
                    <select name="device_id" id="device_id"
                        class="form-select @error('device_id') is-invalid @enderror" required>
                        <option value="">Select Device</option>
                        @foreach ($devices as $device)
                            <option value="{{ $device->id }}"
                                {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->product->brand }} -
                                {{ $device->product->model_name }}
                                ({{ $device->serial_number ?? $device->mac_address ?? 'No Identifier' }})
                            </option>
                        @endforeach
                    </select>
                    @error('device_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="to_warehouse_id" class="form-label fw-semibold">
                        Destination Warehouse <span class="text-danger">*</span>
                    </label>
                    <select name="to_warehouse_id" id="to_warehouse_id"
                        class="form-select @error('to_warehouse_id') is-invalid @enderror" required>
                        <option value="">Select Warehouse</option>
                        @foreach ($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}"
                                {{ old('to_warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('to_warehouse_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="transfer_date" class="form-label fw-semibold">
                        Transfer Date <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="transfer_date" id="transfer_date"
                        class="form-control @error('transfer_date') is-invalid @enderror"
                        value="{{ old('transfer_date') }}" required>
                    @error('transfer_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="remarks" class="form-label fw-semibold">Remarks</label>
                    <textarea name="remarks" id="remarks"
                        class="form-control @error('remarks') is-invalid @enderror"
                        rows="3" placeholder="Optional transfer remarks">{{ old('remarks') }}</textarea>
                    @error('remarks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('warehouse-transfers.index') }}" class="btn btn-light border">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-arrow-left-right me-1"></i>
                        Transfer Device
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
