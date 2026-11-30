@extends('layouts.app')
@section('content')
<div class="isp-devices-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Stock Receiving History</h2>
            <p class="text-muted mb-0">View the history of devices received into inventory.</p>
        </div>
        <a href="{{ route('stock-receipts.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Receive New Device
        </a>
    </div>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-box-arrow-in-down text-primary me-2"></i>
                Receiving Records
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">Product</th>
                            <th>Serial Number</th>
                            <th>MAC Address</th>
                            <th>Condition</th>
                            <th>Warehouse</th>
                            <th>Received Date</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockReceipts as $receipt)
                            <tr>
                                <td class="px-3 fw-semibold">
                                    {{ $receipt->device->product->brand }}
                                    - {{ $receipt->device->product->model_name }}
                                </td>
                                <td>{{ $receipt->device->serial_number ?? 'N/A' }}</td>
                                <td>{{ $receipt->device->mac_address ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ ucfirst($receipt->device->condition) }}
                                    </span>
                                </td>
                                <td>{{ $receipt->warehouse->name }}</td>
                                <td>{{ $receipt->received_date }}</td>
                                <td>{{ $receipt->remarks ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox fs-2 text-muted d-block mb-2"></i>
                                    <span class="text-muted">No receiving records found.</span>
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
