@extends('layouts.app')
@section('content')
<div class="isp-devices-page">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Receive New Device</h2>
        <p class="text-muted mb-0">Register a newly received device into inventory.</p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-box-arrow-in-down text-primary me-2"></i>
                Device Receiving Information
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
            <form action="{{ route('stock-receipts.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="product_id" class="form-label fw-semibold">
                        Product <span class="text-danger">*</span>
                    </label>
                    <select name="product_id" id="product_id"
                        class="form-select @error('product_id') is-invalid @enderror" required>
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
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="serial_number" class="form-label fw-semibold">Serial Number</label>
                        <input type="text" name="serial_number" id="serial_number"
                            class="form-control @error('serial_number') is-invalid @enderror" value="{{ old('serial_number') }}"
                            placeholder="Enter serial number">
                        @error('serial_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="mac_address" class="form-label fw-semibold">MAC Address</label>
                        <input type="text" name="mac_address" id="mac_address"
                            class="form-control @error('mac_address') is-invalid @enderror" value="{{ old('mac_address') }}"
                            placeholder="Enter MAC address">
                        @error('mac_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="alert alert-info py-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Provide at least one identifier: Serial Number or MAC Address.
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="condition" class="form-label fw-semibold">
                            Condition <span class="text-danger">*</span>
                        </label>
                        <select name="condition" id="condition"
                            class="form-select @error('condition') is-invalid @enderror" required>
                            <option value="new" {{ old('condition', 'new') == 'new' ? 'selected' : '' }}>New</option>
                            <option value="old" {{ old('condition') == 'old' ? 'selected' : '' }}>Old</option>
                        </select>
                        @error('condition')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="warehouse_id" class="form-label fw-semibold">
                            Warehouse <span class="text-danger">*</span>
                        </label>
                        <select name="warehouse_id" id="warehouse_id"
                            class="form-select @error('warehouse_id') is-invalid @enderror" required>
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
                </div>
                <div class="mb-3">
                    <label for="received_date" class="form-label fw-semibold">
                        Received Date <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="received_date" id="received_date"
                        class="form-control @error('received_date') is-invalid @enderror"
                        value="{{ old('received_date', date('Y-m-d')) }}" required>
                    @error('received_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="remarks" class="form-label fw-semibold">Remarks</label>
                    <textarea name="remarks" id="remarks" class="form-control"
                        rows="3" placeholder="Optional remarks">{{ old('remarks') }}</textarea>
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('stock-receipts.index') }}" class="btn btn-light border">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-1"></i>
                        Receive Device
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
