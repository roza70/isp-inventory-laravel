@extends('layouts.app')

@section('content')

<div class="isp-warehouse-details-page">

  {{-- Page Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

    <div>
      <h2 class="fw-bold mb-1">Warehouse Details</h2>
      <p class="text-muted mb-0">
        View complete information about this warehouse.
      </p>
    </div>

    <a href="{{ route('warehouses.index') }}"
      class="btn btn-light border px-3">
      <i class="bi bi-arrow-left me-1"></i>
      Back to Warehouses
    </a>

  </div>

  {{-- Warehouse Details Card --}}
  <div class="card isp-warehouse-details-card">

    {{-- Card Header --}}
    <div class="card-header bg-white px-4 py-3">

      <div class="d-flex align-items-center gap-3">

        <div class="warehouse-details-icon">
          <i class="bi bi-house-door"></i>
        </div>

        <div>
          <h5 class="fw-bold mb-1">
            {{ $warehouse->name }}
          </h5>

          <p class="text-muted small mb-0">
            Warehouse Information
          </p>
        </div>

      </div>

    </div>

    {{-- Card Body --}}
    <div class="card-body p-4">

      <div class="row g-4">

        {{-- Warehouse Name --}}
        <div class="col-md-6">

          <div class="warehouse-detail-item">
            <label>
              <i class="bi bi-house-door me-1"></i>
              Warehouse Name
            </label>

            <p>
              {{ $warehouse->name }}
            </p>
          </div>

        </div>

        {{-- Location --}}
        <div class="col-md-6">

          <div class="warehouse-detail-item">
            <label>
              <i class="bi bi-geo-alt me-1"></i>
              Location
            </label>

            <p>
              {{ $warehouse->location ?: 'Not provided' }}
            </p>
          </div>

        </div>

        {{-- Remarks --}}
        <div class="col-md-12">

          <div class="warehouse-detail-item">
            <label>
              <i class="bi bi-chat-left-text me-1"></i>
              Remarks
            </label>

            <p>
              {{ $warehouse->remarks ?: 'No remarks available' }}
            </p>
          </div>

        </div>

      </div>

      {{-- Warehouse ID --}}
      <div class="text-muted small mt-4 pt-3 border-top">
        <i class="bi bi-info-circle me-1"></i>
        Warehouse ID: {{ $warehouse->id }}
      </div>

    </div>

    {{-- Card Footer --}}
    <div class="card-footer bg-white px-4 py-3">

      <div class="d-flex flex-wrap justify-content-end gap-2">

        <a href="{{ route('warehouses.index') }}"
          class="btn btn-light border px-3">
          <i class="bi bi-arrow-left me-1"></i>
          Back
        </a>

        @if (auth()->user()->isAdmin())
        <a href="{{ route('warehouses.edit', $warehouse->id) }}"
          class="btn btn-primary px-3">
          <i class="bi bi-pencil-square me-1"></i>
          Edit Warehouse
        </a>
        @endif

      </div>

    </div>

  </div>

</div>

@endsection
