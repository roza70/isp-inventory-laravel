@extends('layouts.app')

@section('content')

<div class="isp-warehouse-form-page">

  {{-- Page Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

    <div>
      <h2 class="fw-bold mb-1">Edit Warehouse</h2>
      <p class="text-muted mb-0">
        Update warehouse location and information.
      </p>
    </div>

    <a href="{{ route('warehouses.index') }}"
      class="btn btn-light border px-3">
      <i class="bi bi-arrow-left me-1"></i>
      Back to Warehouses
    </a>

  </div>

  {{-- Validation Errors --}}
  @if($errors->any())
  <div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle me-2"></i>
    Please correct the errors below and try again.
  </div>
  @endif

  {{-- Form Card --}}
  <div class="card isp-warehouse-form-card">

    <div class="card-header bg-white px-4 py-3">

      <div class="d-flex align-items-center gap-3">

        <div class="warehouse-form-icon">
          <i class="bi bi-pencil-square"></i>
        </div>

        <div>
          <h5 class="fw-bold mb-1">Warehouse Information</h5>
          <p class="text-muted small mb-0">
            Modify the existing warehouse details.
          </p>
        </div>

      </div>

    </div>

    <div class="card-body p-4">

      <form action="{{ route('warehouses.update', $warehouse->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="row g-4">

          {{-- Warehouse Name --}}
          <div class="col-md-12">

            <label for="name" class="form-label fw-semibold">
              Warehouse Name
              <span class="text-danger">*</span>
            </label>

            <input
              type="text"
              id="name"
              name="name"
              class="form-control @error('name') is-invalid @enderror"
              value="{{ old('name', $warehouse->name) }}"
              placeholder="e.g. Dhaka Main Warehouse"
              maxlength="255"
              required>

            @error('name')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
            @enderror

          </div>

          {{-- Location --}}
          <div class="col-md-12">

            <label for="location" class="form-label fw-semibold">
              Location
            </label>

            <textarea
              id="location"
              name="location"
              rows="3"
              class="form-control @error('location') is-invalid @enderror"
              placeholder="Enter warehouse address or location">{{ old('location', $warehouse->location) }}</textarea>

            @error('location')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
            @enderror

          </div>

          {{-- Contact Person --}}
          <div class="col-md-6">

            <label for="contact_person" class="form-label fw-semibold">
              Contact Person
            </label>

            <input
              type="text"
              id="contact_person"
              name="contact_person"
              class="form-control @error('contact_person') is-invalid @enderror"
              value="{{ old('contact_person', $warehouse->contact_person) }}"
              placeholder="Enter contact person's name"
              maxlength="255">

            @error('contact_person')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
            @enderror

          </div>

          {{-- Contact Number --}}
          <div class="col-md-6">

            <label for="contact_number" class="form-label fw-semibold">
              Contact Number
            </label>

            <input
              type="tel"
              id="contact_number"
              name="contact_number"
              class="form-control @error('contact_number') is-invalid @enderror"
              value="{{ old('contact_number', $warehouse->contact_number) }}"
              placeholder="Enter contact number"
              maxlength="30">

            @error('contact_number')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
            @enderror

          </div>

          {{-- Remarks --}}
          <div class="col-md-12">

            <label for="remarks" class="form-label fw-semibold">
              Remarks
            </label>

            <textarea
              id="remarks"
              name="remarks"
              rows="3"
              class="form-control @error('remarks') is-invalid @enderror"
              placeholder="Additional information (optional)">{{ old('remarks', $warehouse->remarks) }}</textarea>

            @error('remarks')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
            @enderror

          </div>

        </div>

        {{-- Form Actions --}}
        <div class="d-flex flex-wrap justify-content-end gap-2 mt-4 pt-3 border-top">

          <a href="{{ route('warehouses.index') }}"
            class="btn btn-light border px-4">
            <i class="bi bi-x-circle me-1"></i>
            Cancel
          </a>

          <button type="submit"
            class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i>
            Update Warehouse
          </button>

        </div>

      </form>

    </div>

  </div>

</div>

@endsection