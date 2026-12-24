@extends('layouts.app')

@section('content')
<div class="isp-devices-page">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Faulty Device Register</h2>
            <p class="text-muted mb-0">Track faulty devices and monitor their repair status.</p>
        </div>

        <a href="{{ route('faulty-devices.create') }}" class="btn btn-primary px-4">
            <i class="bi bi-plus-circle me-1"></i> Register Faulty Device
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                <i class="bi bi-tools fs-4"></i>
            </div>
            <div>
                <div class="text-muted small fw-semibold">CURRENTLY FAULTY DEVICES</div>
                <h3 class="fw-bold mb-0">{{ $totalFaulty }}</h3>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Faulty Device Records</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">Product</th>
                            <th>Serial Number</th>
                            <th>MAC Address</th>
                            <th>Fault Date</th>
                            <th>Fault Description</th>
                            <th>Photo</th>
                            <th>Resolution Status</th>
                            <th>Remarks</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($faultyDevices as $faulty)
                        <tr>
                            <td class="px-3 fw-semibold">
                                {{ $faulty->device->product->model_name ?? 'N/A' }}
                            </td>

                            <td>{{ $faulty->device->serial_number ?? 'N/A' }}</td>

                            <td>{{ $faulty->device->mac_address ?? 'N/A' }}</td>

                            <td>{{ $faulty->fault_date }}</td>

                            <td>{{ $faulty->fault_description }}</td>

                            <td>
                                @if ($faulty->image_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('cloudinary')->url($faulty->image_path) }}"
                                    target="_blank"
                                    rel="noopener noreferrer">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('cloudinary')->url($faulty->image_path) }}"
                                        alt="Faulty Device Photo"
                                        class="rounded border"
                                        style="width: 65px; height: 55px; object-fit: cover;">
                                </a>
                                @else
                                <span class="text-muted small">No Photo</span>
                                @endif
                            </td>

                            <td>
                                @php
                                $status = $faulty->resolution_status;

                                $statusClass = match($status) {
                                'pending' => 'bg-warning-subtle text-warning-emphasis',
                                'under_repair' => 'bg-info-subtle text-info-emphasis',
                                'repaired' => 'bg-success-subtle text-success-emphasis',
                                'written_off' => 'bg-secondary-subtle text-secondary-emphasis',
                                default => 'bg-light text-dark border',
                                };
                                @endphp

                                <span class="badge {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>

                            <td>{{ $faulty->remarks ?? 'N/A' }}</td>

                            <td>
                                <a href="{{ route('faulty-devices.edit', $faulty->id) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i>
                                    Update Resolution
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No faulty devices found.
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