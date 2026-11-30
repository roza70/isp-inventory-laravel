
@extends('layouts.app')

@section('content')

<div class="isp-organization-details-page">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Organization Details</h2>
            <p class="text-muted mb-0">
                View complete organization information.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('organizations.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if (auth()->user()->isAdmin())
            <a href="{{ route('organizations.edit', $organization->id) }}"
               class="btn btn-primary px-3">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Organization
            </a>
            @endif
        </div>
    </div>

    <div class="card organization-profile-card mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3">

                <div class="organization-profile-icon">
                    <i class="bi bi-building"></i>
                </div>

                <div>
                    <h4 class="fw-bold mb-2">
                        {{ $organization->name }}
                    </h4>

                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>
                        Registered Organization
                    </span>
                </div>

            </div>
        </div>
    </div>

    <div class="card organization-information-card">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-1">Organization Information</h5>
            <p class="text-muted small mb-0">
                Registered contact and organizational details.
            </p>
        </div>

        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-lg-6">
                    <label class="organization-info-label">ORGANIZATION NAME</label>
                    <div class="organization-info-value">
                        <i class="bi bi-building"></i>
                        <span>{{ $organization->name }}</span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <label class="organization-info-label">PHONE NUMBER</label>
                    <div class="organization-info-value">
                        <i class="bi bi-telephone"></i>
                        <span>{{ $organization->phone ?: 'Not provided' }}</span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <label class="organization-info-label">ADDRESS</label>
                    <div class="organization-info-value">
                        <i class="bi bi-geo-alt"></i>
                        <span>{{ $organization->address ?: 'Not provided' }}</span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <label class="organization-info-label">REMARKS</label>
                    <div class="organization-info-value">
                        <i class="bi bi-chat-left-text"></i>
                        <span>{{ $organization->remarks ?: 'No remarks available' }}</span>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <div class="text-muted small mt-3">
        <i class="bi bi-info-circle me-1"></i>
        Organization ID: {{ $organization->id }}
    </div>

</div>

@endsection
