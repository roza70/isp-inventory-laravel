@extends('layouts.app')

@section('content')

<div class="isp-organization-details-page">

    {{-- Page Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Organization Details</h2>
            <p class="text-muted mb-0">
                Organization information and assigned device records.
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

    {{-- Organization Profile --}}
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

    {{-- Organization Information --}}
    <div class="card organization-information-card mb-4">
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

    {{-- Usage Summary --}}
    <div class="mb-4">
        <div class="mb-3">
            <h5 class="fw-bold mb-1">Device Usage Summary</h5>
            <p class="text-muted small mb-0">
                Overview of device assignments recorded for this organization.
            </p>
        </div>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1">Total Assignments</p>
                                <h3 class="fw-bold mb-0">{{ $totalAssigned }}</h3>
                            </div>
                            <i class="bi bi-collection fs-2 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1">Currently Assigned</p>
                                <h3 class="fw-bold mb-0">{{ $currentlyInUse }}</h3>
                            </div>
                            <i class="bi bi-box-arrow-up-right fs-2 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1">Returned</p>
                                <h3 class="fw-bold mb-0">{{ $totalReturned }}</h3>
                            </div>
                            <i class="bi bi-arrow-return-left fs-2 text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Currently Assigned Devices --}}
    <div class="card mb-4">
        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-1">Currently Assigned Devices</h5>
            <p class="text-muted small mb-0">
                Devices with no recorded return date.
            </p>
        </div>

        <div class="card-body p-0">
            @if ($activeUsageInfos->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">Product Model</th>
                            <th>Serial Number</th>
                            <th>MAC Address</th>
                            <th>Receiver</th>
                            <th>Designation</th>
                            <th>Contact</th>
                            <th>Issue Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($activeUsageInfos as $usage)
                        <tr>
                            <td class="px-3 fw-semibold">
                                {{ $usage->device?->product?->name ?? 'Device unavailable' }}
                            </td>
                            <td>{{ $usage->device?->serial_number ?? '—' }}</td>
                            <td>{{ $usage->device?->mac_address ?? '—' }}</td>
                            <td>{{ $usage->received_by ?: 'Not provided' }}</td>
                            <td>{{ $usage->received_by_designation ?: '—' }}</td>
                            <td>{{ $usage->received_by_contact ?: '—' }}</td>
                            <td>
                                {{ $usage->issue_date?->format('d M Y') ?? '—' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                No currently assigned devices found.
            </div>
            @endif
        </div>
    </div>

    {{-- Complete Device Usage History --}}
    <div class="card">
        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-1">Device Usage History</h5>
            <p class="text-muted small mb-0">
                Complete issue and return records for this organization.
            </p>
        </div>

        <div class="card-body p-0">
            @if ($usageInfos->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">Product Model</th>
                            <th>Serial Number</th>
                            <th>Receiver</th>
                            <th>Issue Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($usageInfos as $usage)
                        <tr>
                            <td class="px-3 fw-semibold">
                                {{ $usage->device?->product?->name ?? 'Device unavailable' }}
                            </td>

                            <td>{{ $usage->device?->serial_number ?? '—' }}</td>

                            <td>{{ $usage->received_by ?: 'Not provided' }}</td>

                            <td>
                                {{ $usage->issue_date?->format('d M Y') ?? '—' }}
                            </td>

                            <td>
                                {{ $usage->return_date?->format('d M Y') ?? '—' }}
                            </td>

                            <td>
                                @if (is_null($usage->return_date))
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    Currently Assigned
                                </span>
                                @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                    Returned
                                </span>
                                @endif
                            </td>

                            <td>{{ $usage->remarks ?: '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center text-muted py-5">
                <i class="bi bi-clock-history fs-2 d-block mb-2"></i>
                No device usage history found.
            </div>
            @endif
        </div>
    </div>

    <div class="text-muted small mt-3">
        <i class="bi bi-info-circle me-1"></i>
        Organization ID: {{ $organization->id }}
    </div>

</div>

@endsection