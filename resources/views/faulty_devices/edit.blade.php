@extends('layouts.app')
@section('content')
<div class="isp-devices-page">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Update Faulty Device Resolution</h2>
        <p class="text-muted mb-0">Review device information and update its repair status.</p>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-router text-primary me-2"></i>
                Device Information
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted small">Product</div>
                    <div class="fw-semibold">{{ $faultyDevice->device->product->model_name }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Serial Number</div>
                    <div class="fw-semibold">{{ $faultyDevice->device->serial_number ?? 'N/A' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">MAC Address</div>
                    <div class="fw-semibold">{{ $faultyDevice->device->mac_address ?? 'N/A' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Current Resolution</div>
                    <div class="fw-semibold">
                        {{ ucfirst(str_replace('_', ' ', $faultyDevice->resolution_status)) }}
                    </div>
                </div>
                <div class="col-12">
                    <div class="text-muted small">Fault Description</div>
                    <div>{{ $faultyDevice->fault_description }}</div>
                </div>
            </div>
        </div>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (in_array($faultyDevice->resolution_status, ['repaired', 'written_off']))
        <div class="alert alert-warning">
            <i class="bi bi-lock-fill me-2"></i>
            This faulty record is already closed and cannot be updated.
        </div>
        <a href="{{ route('faulty-devices.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Faulty Devices
        </a>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-clipboard-check text-primary me-2"></i>
                    Resolution Details
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('faulty-devices.update', $faultyDevice->id) }}"
                    method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="resolution_status" class="form-label fw-semibold">
                            Resolution Status <span class="text-danger">*</span>
                        </label>
                        <select name="resolution_status" id="resolution_status"
                            class="form-select @error('resolution_status') is-invalid @enderror" required>
                            <option value="pending"
                                {{ old('resolution_status', $faultyDevice->resolution_status) == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="under_repair"
                                {{ old('resolution_status', $faultyDevice->resolution_status) == 'under_repair' ? 'selected' : '' }}>
                                Under Repair
                            </option>
                            <option value="repaired"
                                {{ old('resolution_status', $faultyDevice->resolution_status) == 'repaired' ? 'selected' : '' }}>
                                Repaired
                            </option>
                            @if (auth()->user()->isAdmin())
                            <option value="written_off"
                                {{ old('resolution_status', $faultyDevice->resolution_status) == 'written_off' ? 'selected' : '' }}>
                                Written Off
                            </option>
                            @endif
                        </select>
                        @error('resolution_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="warehouse_id" class="form-label fw-semibold">
                            Return Warehouse (Required if Repaired)
                        </label>
                        <select name="warehouse_id" id="warehouse_id"
                            class="form-select @error('warehouse_id') is-invalid @enderror">
                            <option value="">Select Warehouse</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}"
                                    {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('warehouse_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="remarks" class="form-label fw-semibold">Remarks</label>
                        <textarea name="remarks" id="remarks"
                            class="form-control @error('remarks') is-invalid @enderror"
                            rows="3">{{ old('remarks', $faultyDevice->remarks) }}</textarea>
                        @error('remarks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex flex-wrap justify-content-end gap-2">
                        <a href="{{ route('faulty-devices.index') }}" class="btn btn-light border">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-1"></i>
                            Update Resolution
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
