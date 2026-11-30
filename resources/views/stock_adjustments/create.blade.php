@extends('layouts.app')
@section('content')
<div class="isp-devices-page">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Create Stock Adjustment</h2>
        <p class="text-muted mb-0">Record an increase or decrease in available inventory.</p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-sliders me-2 text-primary"></i>
                Adjustment Information
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('stock-adjustments.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="adjustment_type" class="form-label fw-semibold">
                        Adjustment Type <span class="text-danger">*</span>
                    </label>
                    <select name="adjustment_type" id="adjustment_type"
                        class="form-select @error('adjustment_type') is-invalid @enderror" required>
                        <option value="">Select Type</option>
                        <option value="increase"
                            {{ old('adjustment_type') == 'increase' ? 'selected' : '' }}>
                            Increase (+)
                        </option>
                        <option value="decrease"
                            {{ old('adjustment_type') == 'decrease' ? 'selected' : '' }}>
                            Decrease (-)
                        </option>
                    </select>
                    @error('adjustment_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Increase Fields --}}
                <div id="increase_fields" class="border rounded-3 p-3 p-md-4 mb-4">
                    <h5 class="fw-semibold mb-3">
                        <i class="bi bi-plus-circle text-success me-2"></i>
                        Add New Device
                    </h5>
                    <div class="alert alert-info py-2">
                        <i class="bi bi-info-circle me-1"></i>
                        Enter the new device information to request a stock increase.
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="product_id" class="form-label fw-semibold">Product</label>
                            <select name="product_id" id="product_id"
                                class="form-select @error('product_id') is-invalid @enderror">
                                <option value="">Select Product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->brand }} - {{ $product->model_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="condition" class="form-label fw-semibold">Condition</label>
                            <select name="condition" id="condition"
                                class="form-select @error('condition') is-invalid @enderror">
                                <option value="">Select Condition</option>
                                <option value="new" {{ old('condition') == 'new' ? 'selected' : '' }}>New</option>
                                <option value="old" {{ old('condition') == 'old' ? 'selected' : '' }}>Old</option>
                            </select>
                            @error('condition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="serial_number" class="form-label fw-semibold">Serial Number</label>
                            <input type="text" name="serial_number" id="serial_number"
                                class="form-control @error('serial_number') is-invalid @enderror"
                                value="{{ old('serial_number') }}" placeholder="Enter serial number">
                            @error('serial_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="mac_address" class="form-label fw-semibold">MAC Address</label>
                            <input type="text" name="mac_address" id="mac_address"
                                class="form-control @error('mac_address') is-invalid @enderror"
                                value="{{ old('mac_address') }}" placeholder="Enter MAC address">
                            @error('mac_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="current_warehouse_id" class="form-label fw-semibold">Warehouse</label>
                            <select name="current_warehouse_id" id="current_warehouse_id"
                                class="form-select @error('current_warehouse_id') is-invalid @enderror">
                                <option value="">Not Assigned</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}"
                                        {{ old('current_warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                        {{ $warehouse->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('current_warehouse_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                {{-- Decrease Fields --}}
                <div id="decrease_fields" class="border rounded-3 p-3 p-md-4 mb-4">
                    <h5 class="fw-semibold mb-3">
                        <i class="bi bi-dash-circle text-danger me-2"></i>
                        Remove Device From Available Stock
                    </h5>
                    <div class="alert alert-warning py-2">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Select the available device that needs a stock decrease.
                    </div>
                    <div class="mb-3">
                        <label for="device_id" class="form-label fw-semibold">Available Device</label>
                        <select name="device_id" id="device_id"
                            class="form-select @error('device_id') is-invalid @enderror">
                            <option value="">Select Device</option>
                            @foreach ($devices as $device)
                                <option value="{{ $device->id }}"
                                    {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                    ID: {{ $device->id }} |
                                    {{ $device->product->brand }} -
                                    {{ $device->product->model_name }} |
                                    {{ $device->serial_number ?? $device->mac_address ?? 'No Identifier' }} |
                                    Warehouse: {{ $device->warehouse->name ?? 'Not Assigned' }}
                                </option>
                            @endforeach
                        </select>
                        @error('device_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- Common Fields --}}
                <h5 class="fw-semibold mb-3">Additional Information</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="adjustment_date" class="form-label fw-semibold">
                            Adjustment Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="adjustment_date" id="adjustment_date"
                            class="form-control @error('adjustment_date') is-invalid @enderror"
                            value="{{ old('adjustment_date') }}" required>
                        @error('adjustment_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="reason" class="form-label fw-semibold">
                            Reason <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="reason" id="reason"
                            class="form-control @error('reason') is-invalid @enderror"
                            value="{{ old('reason') }}" placeholder="Enter adjustment reason" required>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mb-4">
                    <label for="remarks" class="form-label fw-semibold">Remarks</label>
                    <textarea name="remarks" id="remarks"
                        class="form-control @error('remarks') is-invalid @enderror"
                        rows="3" placeholder="Optional remarks">{{ old('remarks') }}</textarea>
                    @error('remarks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('stock-adjustments.index') }}" class="btn btn-light border">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-1"></i>
                        Save Adjustment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    const adjustmentType = document.getElementById('adjustment_type');
    const increaseFields = document.getElementById('increase_fields');
    const decreaseFields = document.getElementById('decrease_fields');
    function toggleAdjustmentFields() {
        increaseFields.style.display =
            adjustmentType.value === 'increase' ? 'block' : 'none';
        decreaseFields.style.display =
            adjustmentType.value === 'decrease' ? 'block' : 'none';
    }
    adjustmentType.addEventListener('change', toggleAdjustmentFields);
    toggleAdjustmentFields();
</script>
@endsection
