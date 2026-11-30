@extends('layouts.app')
@section('content')
<div class="isp-devices-page">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Register Faulty Device</h2>
        <p class="text-muted mb-0">Record a device that requires inspection or repair.</p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-tools text-primary me-2"></i>
                Fault Information
            </h5>
        </div>
        <div class="card-body p-4">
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
            <form action="{{ route('faulty-devices.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="device_id" class="form-label fw-semibold">Select Device <span class="text-danger">*</span></label>
                    <select name="device_id" id="device_id"
                        class="form-select @error('device_id') is-invalid @enderror" required>
                        <option value="">Select an in-stock device</option>
                        @foreach ($devices as $device)
                            <option value="{{ $device->id }}"
                                {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->product->model_name }}
                                | SN: {{ $device->serial_number ?? 'N/A' }}
                                | MAC: {{ $device->mac_address ?? 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                    @error('device_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="fault_date" class="form-label fw-semibold">Fault Date <span class="text-danger">*</span></label>
                    <input type="date" name="fault_date" id="fault_date"
                        class="form-control @error('fault_date') is-invalid @enderror"
                        value="{{ old('fault_date') }}" required>
                    @error('fault_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="fault_description" class="form-label fw-semibold">Fault Description <span class="text-danger">*</span></label>
                    <textarea name="fault_description" id="fault_description"
                        class="form-control @error('fault_description') is-invalid @enderror"
                        rows="4" required>{{ old('fault_description') }}</textarea>
                    @error('fault_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="remarks" class="form-label fw-semibold">Remarks</label>
                    <textarea name="remarks" id="remarks"
                        class="form-control @error('remarks') is-invalid @enderror"
                        rows="3">{{ old('remarks') }}</textarea>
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
                        Register Faulty Device
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
