@extends('layouts.app')
@section('content')
<div class="isp-devices-page">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Register Device Wastage</h2>
        <p class="text-muted mb-0">Record a device that is being marked as wasted.</p>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div class="fw-semibold mb-2">
                <i class="bi bi-exclamation-circle me-2"></i>
                Please correct the following errors:
            </div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-trash3 me-2 text-primary"></i>
                Wastage Information
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('wastages.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="device_id" class="form-label fw-semibold">
                        Select Device <span class="text-danger">*</span>
                    </label>
                    <select name="device_id" id="device_id"
                        class="form-select @error('device_id') is-invalid @enderror" required>
                        <option value="">Select Device</option>
                        @foreach ($devices as $device)
                            <option value="{{ $device->id }}"
                                {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->product->model_name }}
                                | SN: {{ $device->serial_number ?? 'N/A' }}
                                | MAC: {{ $device->mac_address ?? 'N/A' }}
                                | Warehouse: {{ $device->warehouse->name ?? 'Not Assigned' }}
                            </option>
                        @endforeach
                    </select>
                    @error('device_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="wastage_date" class="form-label fw-semibold">
                        Wastage Date <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="wastage_date" id="wastage_date"
                        class="form-control @error('wastage_date') is-invalid @enderror"
                        value="{{ old('wastage_date', date('Y-m-d')) }}" required>
                    @error('wastage_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="reason" class="form-label fw-semibold">
                        Wastage Reason <span class="text-danger">*</span>
                    </label>
                    <textarea name="reason" id="reason" rows="3"
                        class="form-control @error('reason') is-invalid @enderror"
                        placeholder="Enter the reason for device wastage" required>{{ old('reason') }}</textarea>
                    @error('reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="remarks" class="form-label fw-semibold">Remarks</label>
                    <textarea name="remarks" id="remarks" rows="3"
                        class="form-control @error('remarks') is-invalid @enderror"
                        placeholder="Optional additional remarks">{{ old('remarks') }}</textarea>
                    @error('remarks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('wastages.index') }}" class="btn btn-light border">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-1"></i>
                        Register Wastage
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
