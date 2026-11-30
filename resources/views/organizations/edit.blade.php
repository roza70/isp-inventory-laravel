
@extends('layouts.app')

@section('content')

<div class="isp-organization-form-page">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit Organization</h2>
            <p class="text-muted mb-0">Update organization information.</p>
        </div>

        <a href="{{ route('organizations.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Organizations
        </a>
    </div>

    <div class="card organization-form-card">
        <div class="card-header bg-white py-3 px-4">
            <h5 class="mb-0 fw-semibold">Organization Information</h5>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('organizations.update', $organization->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">
                            Organization Name <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $organization->name) }}"
                            placeholder="Enter organization name"
                            maxlength="255"
                            required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Phone Number</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $organization->phone) }}"
                            placeholder="Enter phone number"
                            maxlength="30">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold">Address</label>
                        <textarea
                            id="address"
                            name="address"
                            class="form-control @error('address') is-invalid @enderror"
                            rows="3"
                            placeholder="Enter organization address">{{ old('address', $organization->address) }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="remarks" class="form-label fw-semibold">Remarks</label>
                        <textarea
                            id="remarks"
                            name="remarks"
                            class="form-control @error('remarks') is-invalid @enderror"
                            rows="3"
                            placeholder="Additional information (optional)">{{ old('remarks', $organization->remarks) }}</textarea>

                        @error('remarks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('organizations.index') }}" class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-1"></i> Update Organization
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
