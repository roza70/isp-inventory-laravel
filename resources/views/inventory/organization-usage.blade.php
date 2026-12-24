<x-app-layout>
  <x-slot name="header">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h2 class="fw-semibold fs-4 mb-1">Organization Usage Details</h2>
        <p class="text-muted mb-0">
          Currently assigned devices and receiver information.
        </p>
      </div>

      <button type="button"
        onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='{{ route('inventory.index') }}'; }"
        class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Inventory
      </button>
    </div>
  </x-slot>

  <section class="container-fluid py-4">

    {{-- Organization Information --}}
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3">
          <div class="rounded-circle bg-primary bg-opacity-10 p-3">
            <i class="bi bi-building text-primary fs-3"></i>
          </div>

          <div>
            <h4 class="fw-bold mb-1">
              {{ $organization->name }}
            </h4>

            <div class="text-muted small">
              <i class="bi bi-telephone me-1"></i>
              {{ $organization->phone ?: 'No phone provided' }}
            </div>

            @if($organization->address)
            <div class="text-muted small mt-1">
              <i class="bi bi-geo-alt me-1"></i>
              {{ $organization->address }}
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>

    {{-- Usage Summary --}}
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted small mb-1">Currently Assigned Devices</p>
              <h3 class="fw-bold text-primary mb-0">
                {{ number_format($usageInfos->count()) }}
              </h3>
            </div>

            <i class="bi bi-box-arrow-up-right fs-2 text-primary"></i>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted small mb-1">Unique Product Models</p>
              <h3 class="fw-bold text-success mb-0">
                {{ number_format($usageInfos->pluck('device.product_id')->filter()->unique()->count()) }}
              </h3>
            </div>

            <i class="bi bi-diagram-3 fs-2 text-success"></i>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted small mb-1">Organization ID</p>
              <h3 class="fw-bold text-secondary mb-0">
                #{{ $organization->id }}
              </h3>
            </div>

            <i class="bi bi-hash fs-2 text-secondary"></i>
          </div>
        </div>
      </div>
    </div>

    {{-- Currently Assigned Devices --}}
    <div class="card border-0 shadow-sm">

      <div class="card-header bg-white py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="fw-semibold mb-1">
              Currently Assigned Devices
            </h5>
            <small class="text-muted">
              Devices currently in use by this organization.
            </small>
          </div>

          <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
            {{ number_format($usageInfos->count()) }} Devices
          </span>
        </div>
      </div>

      <div class="card-body p-0">
        @if($usageInfos->isNotEmpty())
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="ps-3">#</th>
                <th>Brand</th>
                <th>Product Model</th>
                <th>Device Type</th>
                <th>Serial Number</th>
                <th>MAC Address</th>
                <th>Receiver</th>
                <th>Designation</th>
                <th>Contact</th>
                <th>Issue Date</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>

            <tbody>
              @foreach($usageInfos as $index => $usage)
              @php
              $device = $usage->device;
              $product = $device?->product;
              @endphp

              <tr>
                <td class="ps-3">
                  {{ $index + 1 }}
                </td>

                <td>
                  {{ $product?->brand ?: 'N/A' }}
                </td>

                <td class="fw-semibold">
                  {{ $product?->model_name ?: 'N/A' }}
                </td>

                <td>
                  {{ $product?->type ?: 'N/A' }}
                </td>

                <td>
                  {{ $device?->serial_number ?: 'N/A' }}
                </td>

                <td>
                  {{ $device?->mac_address ?: 'N/A' }}
                </td>

                <td>
                  {{ $usage->received_by ?: 'Not provided' }}
                </td>

                <td>
                  {{ $usage->received_by_designation ?: 'N/A' }}
                </td>

                <td>
                  {{ $usage->received_by_contact ?: 'N/A' }}
                </td>

                <td class="text-nowrap">
                  {{ $usage->issue_date?->format('d-m-Y') ?? 'N/A' }}
                </td>

                <td class="text-center">
                  @if($device)
                  <a href="{{ route('devices.show', $device->id) }}"
                    class="btn btn-sm btn-outline-primary text-nowrap">
                    <i class="bi bi-eye me-1"></i>
                    View Details
                  </a>
                  @else
                  <span class="text-muted">Unavailable</span>
                  @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @else
        <div class="text-center py-5">
          <i class="bi bi-inbox fs-1 text-muted"></i>
          <h6 class="mt-3">No Currently Assigned Devices</h6>
          <p class="text-muted mb-0">
            No active device assignments were found for this organization.
          </p>
        </div>
        @endif
      </div>
    </div>

  </section>
</x-app-layout>