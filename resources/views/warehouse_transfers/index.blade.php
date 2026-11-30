@extends('layouts.app')
@section('content')
<div class="isp-devices-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Warehouse Transfer History</h2>
            <p class="text-muted mb-0">Track device transfers between warehouses and review approval status.</p>
        </div>
        <a href="{{ route('warehouse-transfers.create') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left-right me-1"></i>
            Transfer Device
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
                <i class="bi bi-arrow-left-right me-2 text-primary"></i>
                Transfer Records
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 1400px;">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">Product</th>
                            <th>Serial / MAC</th>
                            <th>From Warehouse</th>
                            <th>To Warehouse</th>
                            <th>Transfer Date</th>
                            <th>Remarks</th>
                            <th>Approval Status</th>
                            <th>Approved By</th>
                            <th>Approval Remarks</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transfers as $transfer)
                            <tr>
                                <td class="px-3 fw-semibold">
                                    {{ $transfer->device->product->brand }}
                                    -
                                    {{ $transfer->device->product->model_name }}
                                </td>
                                <td>
                                    {{ $transfer->device->serial_number
                                        ?? $transfer->device->mac_address
                                        ?? 'N/A' }}
                                </td>
                                <td>{{ $transfer->fromWarehouse->name }}</td>
                                <td>{{ $transfer->toWarehouse->name }}</td>
                                <td class="text-nowrap">{{ $transfer->transfer_date }}</td>
                                <td>{{ $transfer->remarks ?? 'N/A' }}</td>
                                <td>
                                    @if ($transfer->approval_status === 'pending')
                                        <span class="badge bg-warning-subtle text-warning-emphasis">
                                            Pending
                                        </span>
                                    @elseif ($transfer->approval_status === 'approved')
                                        <span class="badge bg-success-subtle text-success-emphasis">
                                            Approved
                                        </span>
                                    @elseif ($transfer->approval_status === 'rejected')
                                        <span class="badge bg-danger-subtle text-danger-emphasis">
                                            Rejected
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                            {{ ucfirst($transfer->approval_status) }}
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $transfer->approver->name ?? 'N/A' }}</td>
                                <td>{{ $transfer->approval_remarks ?? 'N/A' }}</td>
                                <td class="text-center">
                                    @if ($transfer->approval_status === 'pending')
                                        @if (auth()->user()->isAdmin())
                                            <div class="d-flex flex-column gap-2" style="min-width: 170px;">
                                                <form
                                                    action="{{ route('warehouse-transfers.approve', $transfer) }}"
                                                    method="POST">
                                                    @csrf
                                                    <input
                                                        type="text"
                                                        name="approval_remarks"
                                                        class="form-control form-control-sm mb-2"
                                                        placeholder="Approval remarks">
                                                    <button type="submit" class="btn btn-success btn-sm w-100">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Approve
                                                    </button>
                                                </form>
                                                <form
                                                    action="{{ route('warehouse-transfers.reject', $transfer) }}"
                                                    method="POST">
                                                    @csrf
                                                    <input
                                                        type="text"
                                                        name="approval_remarks"
                                                        class="form-control form-control-sm mb-2"
                                                        placeholder="Rejection reason">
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
                                <td colspan="10" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <span class="text-muted">No transfer history found.</span>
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
