@extends('layouts.app')
@section('content')
<div class="isp-devices-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Stock Adjustment History</h2>
            <p class="text-muted mb-0">Review and manage stock adjustment requests.</p>
        </div>
        <a href="{{ route('stock-adjustments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            New Stock Adjustment
        </a>
    </div>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please check the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-sliders me-2 text-primary"></i>
                Adjustment Records
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 1500px;">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">Product</th>
                            <th>Serial / MAC</th>
                            <th>Warehouse</th>
                            <th>Adjustment Type</th>
                            <th>Date</th>
                            <th>Reason</th>
                            <th>Remarks</th>
                            <th>Approval Status</th>
                            <th>Action By</th>
                            <th>Approval Remarks</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($adjustments as $adjustment)
                            @php
                                $product = $adjustment->product
                                    ?? $adjustment->device?->product;
                                $warehouse = $adjustment->warehouse
                                    ?? $adjustment->device?->warehouse;
                                $serialOrMac = $adjustment->serial_number
                                    ?? $adjustment->mac_address
                                    ?? $adjustment->device?->serial_number
                                    ?? $adjustment->device?->mac_address;
                            @endphp
                            <tr>
                                <td class="px-3 fw-semibold">
                                    @if ($product)
                                        {{ $product->brand }} - {{ $product->model_name }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ $serialOrMac ?? 'N/A' }}</td>
                                <td>{{ $warehouse->name ?? 'Not Assigned' }}</td>
                                <td>
                                    <span class="badge bg-info-subtle text-info-emphasis">
                                        {{ ucfirst($adjustment->adjustment_type) }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    {{ $adjustment->adjustment_date?->format('Y-m-d') ?? 'N/A' }}
                                </td>
                                <td>{{ $adjustment->reason }}</td>
                                <td>{{ $adjustment->remarks ?? 'N/A' }}</td>
                                <td>
                                    @if ($adjustment->approval_status === 'pending')
                                        <span class="badge bg-warning-subtle text-warning-emphasis">
                                            Pending
                                        </span>
                                    @elseif ($adjustment->approval_status === 'approved')
                                        <span class="badge bg-success-subtle text-success-emphasis">
                                            Approved
                                        </span>
                                    @elseif ($adjustment->approval_status === 'rejected')
                                        <span class="badge bg-danger-subtle text-danger-emphasis">
                                            Rejected
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                            {{ ucfirst($adjustment->approval_status) }}
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $adjustment->approver->name ?? 'N/A' }}</td>
                                <td>{{ $adjustment->approval_remarks ?? 'N/A' }}</td>
                                <td class="text-center">
                                    @if ($adjustment->approval_status === 'pending')
                                        @if (auth()->user()->isAdmin())
                                            <div class="d-flex flex-column gap-2" style="min-width: 180px;">
                                                <form
                                                    action="{{ route('stock-adjustments.approve', $adjustment->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <textarea
                                                        name="approval_remarks"
                                                        class="form-control form-control-sm mb-2"
                                                        rows="2"
                                                        placeholder="Optional approval remarks"></textarea>
                                                    <button type="submit" class="btn btn-success btn-sm w-100">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Approve
                                                    </button>
                                                </form>
                                                <form
                                                    action="{{ route('stock-adjustments.reject', $adjustment->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <textarea
                                                        name="approval_remarks"
                                                        class="form-control form-control-sm mb-2"
                                                        rows="2"
                                                        placeholder="Reason for rejection"
                                                        required></textarea>
                                                    <button type="submit" class="btn btn-danger btn-sm w-100">
                                                        <i class="bi bi-x-circle me-1"></i>
                                                        Reject
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-muted small">No permission</span>
                                        @endif
                                    @else
                                        <span class="text-muted small">No action available</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <span class="text-muted">No stock adjustments found.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
