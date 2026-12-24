<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-semibold fs-4 mb-0">
                Register Faulty Device
            </h2>
        </div>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Faulty Device Information</h5>
            </div>

            <div class="card-body">
                <form
                    action="{{ route('faulty-devices.store') }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="device_id" class="form-label">
                            Select Device <span class="text-danger">*</span>
                        </label>

                        <select
                            name="device_id"
                            id="device_id"
                            class="form-select @error('device_id') is-invalid @enderror"
                            required>
                            <option value="">Select a device</option>

                            @foreach ($devices as $device)
                            <option
                                value="{{ $device->id }}"
                                {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->product->name ?? 'Unknown Product' }}
                                -
                                {{ $device->serial_number ?? $device->mac_address ?? 'No Identifier' }}
                            </option>
                            @endforeach
                        </select>

                        @error('device_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="fault_date" class="form-label">
                            Fault Date <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="fault_date"
                            id="fault_date"
                            class="form-control @error('fault_date') is-invalid @enderror"
                            value="{{ old('fault_date', date('Y-m-d')) }}"
                            required>

                        @error('fault_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="fault_description" class="form-label">
                            Fault Description <span class="text-danger">*</span>
                        </label>

                        <textarea
                            name="fault_description"
                            id="fault_description"
                            rows="4"
                            class="form-control @error('fault_description') is-invalid @enderror"
                            placeholder="Describe the device fault..."
                            required>{{ old('fault_description') }}</textarea>

                        @error('fault_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="remarks" class="form-label">
                            Remarks
                        </label>

                        <textarea
                            name="remarks"
                            id="remarks"
                            rows="3"
                            class="form-control @error('remarks') is-invalid @enderror"
                            placeholder="Additional remarks (optional)">{{ old('remarks') }}</textarea>

                        @error('remarks')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label">
                            Faulty Device Photo (Optional)
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="image"
                            class="form-control @error('image') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png,.webp">

                        <small class="text-muted">
                            Supported formats: JPG, JPEG, PNG, WEBP. Maximum size: 5 MB.
                        </small>

                        @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a
                            href="{{ route('faulty-devices.index') }}"
                            class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Register Faulty Device
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>