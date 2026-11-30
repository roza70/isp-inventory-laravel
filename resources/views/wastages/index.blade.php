@extends('layouts.app')
@section('content')
<div class="isp-devices-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Wastage Management</h2>
            <p class="text-muted mb-0">View and manage recorded wastage devices.</p>
        </div>
        @if (auth()->user()->isAdmin())
        <a href="{{ route('wastages.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Register New Wastage
        </a>
        @endif
    </div>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="row mb-4">
        <div class="col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="bi bi-trash3 fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-1">Total Wastage Records</p>
                        <h4 class="fw-bold mb-0">{{ $totalWastages }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-clipboard-data me-2 text-primary"></i>
                Wastage History
            </h5>
        </div>
        <div class="card-body p-0">
            @if ($wastages->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-5 text-muted"></i>
                    <h6 class="fw-semibold mt-3">No wastage records found</h6>
                    <p class="text-muted small mb-0">Registered wastage records will appear here.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3 py-3">ID</th>
                                <th class="py-3">Product</th>
                                <th class="py-3">Serial Number</th>
                                <th class="py-3">MAC Address</th>
                                <th class="py-3">Warehouse</th>
                                <th class="py-3">Wastage Date</th>
                                <th class="py-3">Reason</th>
                                <th class="py-3">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($wastages as $wastage)
                                <tr>
                                    <td class="px-3 text-muted">{{ $wastage->id }}</td>
                                    <td class="fw-semibold">
                                        {{ $wastage->device->product->model_name }}
                                    </td>
                                    <td class="text-nowrap">
                                        {{ $wastage->device->serial_number ?? 'N/A' }}
                                    </td>
                                    <td class="text-nowrap">
                                        {{ $wastage->device->mac_address ?? 'N/A' }}
                                    </td>
                                    <td>
                                        {{ $wastage->device->warehouse->name ?? 'Not Assigned' }}
                                    </td>
                                    <td class="text-nowrap">
                                        {{ $wastage->wastage_date }}
                                    </td>
                                    <td>{{ $wastage->reason }}</td>
                                    <td>{{ $wastage->remarks ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
