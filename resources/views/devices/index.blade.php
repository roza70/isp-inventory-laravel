@extends('layouts.app')

@section('content')

<div class="isp-devices-page">

  {{-- PAGE HEADER --}}
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
      <h2 class="fw-bold mb-1">Device Management</h2>
      <p class="text-muted mb-0">
        Manage and monitor your physical inventory devices.
      </p>
    </div>

    @if (auth()->user()->isAdmin())
    <a href="{{ route('devices.create') }}" class="btn btn-primary px-4">
      <i class="bi bi-plus-circle me-1"></i>
      Add New Device
    </a>
    @endif
  </div>

  {{-- SUCCESS / ERROR MESSAGES --}}
  @if(session('success'))
  <div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  @endif

  @if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-circle me-2"></i>
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  @endif

  {{-- INVENTORY SUMMARY --}}
  <div class="d-flex align-items-center gap-2 mb-3">
    <i class="bi bi-bar-chart-line text-primary fs-5"></i>
    <h5 class="fw-bold mb-0">Inventory Summary</h5>
  </div>

  <div class="row g-3 mb-4">

    <div class="col-6 col-md-4 col-xl-2">
      <div class="card device-summary-card">
        <div class="card-body">
          <div class="device-summary-icon icon-blue">
            <i class="bi bi-hdd-stack"></i>
          </div>
          <p>Total Devices</p>
          <h3>{{ $totalDevices }}</h3>
        </div>
      </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
      <div class="card device-summary-card">
        <div class="card-body">
          <div class="device-summary-icon icon-green">
            <i class="bi bi-box-seam"></i>
          </div>
          <p>In Stock</p>
          <h3>{{ $inStock }}</h3>
        </div>
      </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
      <div class="card device-summary-card">
        <div class="card-body">
          <div class="device-summary-icon icon-purple">
            <i class="bi bi-router"></i>
          </div>
          <p>In Use</p>
          <h3>{{ $inUse }}</h3>
        </div>
      </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
      <div class="card device-summary-card">
        <div class="card-body">
          <div class="device-summary-icon icon-red">
            <i class="bi bi-exclamation-triangle"></i>
          </div>
          <p>Faulty</p>
          <h3>{{ $faulty }}</h3>
        </div>
      </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
      <div class="card device-summary-card">
        <div class="card-body">
          <div class="device-summary-icon icon-teal">
            <i class="bi bi-stars"></i>
          </div>
          <p>New Devices</p>
          <h3>{{ $newDevices }}</h3>
        </div>
      </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
      <div class="card device-summary-card">
        <div class="card-body">
          <div class="device-summary-icon icon-orange">
            <i class="bi bi-arrow-repeat"></i>
          </div>
          <p>Old Devices</p>
          <h3>{{ $oldDevices }}</h3>
        </div>
      </div>
    </div>

  </div>

  {{-- AVAILABLE STOCK SUMMARY --}}
  <div class="card isp-device-stock-card mb-4">

    <div class="card-header bg-white px-4 py-3">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-boxes text-primary fs-5"></i>
        <div>
          <h5 class="fw-bold mb-0">Available Stock Summary</h5>
          <small class="text-muted">Product-wise available inventory</small>
        </div>
      </div>
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table isp-devices-table">

          <thead>
            <tr>
              <th>SL</th>
              <th>Product / Model</th>
              <th>New Quantity</th>
              <th>Old Quantity</th>
              <th>Total Quantity</th>
            </tr>
          </thead>

          <tbody>
            @forelse($stockSummary as $summary)
            <tr>
              <td>{{ $loop->iteration }}</td>

              <td class="fw-semibold">
                {{ $summary['product']->model_name }}
              </td>

              <td>
                <span class="quantity-badge quantity-new">
                  {{ $summary['new_quantity'] }}
                </span>
              </td>

              <td>
                <span class="quantity-badge quantity-old">
                  {{ $summary['old_quantity'] }}
                </span>
              </td>

              <td class="fw-bold">
                {{ $summary['total_quantity'] }}
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center py-4 text-muted">
                <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                No available stock found.
              </td>
            </tr>
            @endforelse
          </tbody>

        </table>
      </div>
    </div>

  </div>

  {{-- SEARCH AND FILTER --}}
  <div class="card isp-device-filter-card mb-4">

    <div class="card-header bg-white px-4 py-3">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-funnel text-primary fs-5"></i>
        <div>
          <h5 class="fw-bold mb-0">Search & Filter Devices</h5>
          <small class="text-muted">Find devices using available filters</small>
        </div>
      </div>
    </div>

    <div class="card-body p-4">

      <form action="{{ route('devices.index') }}" method="GET">

        <div class="row g-3">

          <div class="col-md-6 col-xl-3">
            <label class="form-label">Model Name</label>
            <input
              type="text"
              name="model_name"
              class="form-control"
              value="{{ request('model_name') }}"
              placeholder="Enter model name">
          </div>

          <div class="col-md-6 col-xl-3">
            <label class="form-label">Serial Number</label>
            <input
              type="text"
              name="serial_number"
              class="form-control"
              value="{{ request('serial_number') }}"
              placeholder="Enter serial number">
          </div>

          <div class="col-md-6 col-xl-3">
            <label class="form-label">Device Status</label>
            <select name="status" class="form-select">
              <option value="">All Statuses</option>
              <option value="in_stock" {{ request('status') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
              <option value="in_use" {{ request('status') == 'in_use' ? 'selected' : '' }}>In Use</option>
              <option value="faulty" {{ request('status') == 'faulty' ? 'selected' : '' }}>Faulty</option>
              <option value="written_off" {{ request('status') == 'written_off' ? 'selected' : '' }}>Written Off</option>
              <option value="wasted" {{ request('status') == 'wasted' ? 'selected' : '' }}>Wasted</option>
            </select>
          </div>

          <div class="col-md-6 col-xl-3">
            <label class="form-label">Organization</label>
            <select name="organization_id" class="form-select">
              <option value="">All Organizations</option>

              @foreach($organizations as $organization)
              <option
                value="{{ $organization->id }}"
                {{ request('organization_id') == $organization->id ? 'selected' : '' }}>
                {{ $organization->name }}
              </option>
              @endforeach
            </select>
          </div>

        </div>

        <div class="d-flex flex-wrap gap-2 mt-4">
          <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-search me-1"></i>
            Search / Filter
          </button>

          <a href="{{ route('devices.index') }}" class="btn btn-light border px-4">
            <i class="bi bi-arrow-counterclockwise me-1"></i>
            Clear Filters
          </a>
        </div>

      </form>

    </div>
  </div>

  {{-- ALL DEVICES --}}
  <div class="card isp-devices-list-card">

    <div class="card-header bg-white px-4 py-3">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
          <h5 class="fw-bold mb-1">All Devices</h5>
          <small class="text-muted">
            Matching Devices: {{ $devices->count() }}
          </small>
        </div>

        <span class="badge bg-primary-subtle text-primary px-3 py-2">
          <i class="bi bi-hdd-stack me-1"></i>
          Device Inventory
        </span>
      </div>
    </div>

    <div class="card-body p-0">

      <div class="table-responsive">

        <table class="table isp-devices-table">

          <thead>
            <tr>
              <th>SL</th>
              <th>Product</th>
              <th>Serial Number</th>
              <th>MAC Address</th>
              <th>Condition</th>
              <th>Status</th>
              <th>Warehouse</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>

          <tbody>

            @forelse($devices as $device)

            <tr>

              <td>{{ $loop->iteration }}</td>

              <td class="fw-semibold">
                {{ $device->product->model_name }}
              </td>

              <td>
                {{ $device->serial_number ?? 'N/A' }}
              </td>

              <td>
                {{ $device->mac_address ?? 'N/A' }}
              </td>

              <td>
                <span class="condition-badge">
                  {{ ucfirst($device->condition) }}
                </span>
              </td>

              <td>
                @php
                $statusClass = match($device->status) {
                'in_stock' => 'status-stock',
                'in_use' => 'status-use',
                'faulty' => 'status-faulty',
                'written_off' => 'status-written',
                'wasted' => 'status-wasted',
                default => 'status-default',
                };
                @endphp

                <span class="device-status-badge {{ $statusClass }}">
                  {{ ucfirst(str_replace('_', ' ', $device->status)) }}
                </span>
              </td>

              <td>
                {{ $device->warehouse->name ?? 'Not Assigned' }}
              </td>

              <td>
                <div class="d-flex justify-content-center align-items-center gap-2">

                  <a
                    href="{{ route('devices.show', $device->id) }}"
                    class="device-action action-view"
                    title="View Device">
                    <i class="bi bi-eye"></i>
                    View
                  </a>

                  @if (auth()->user()->isAdmin())
                  <a
                    href="{{ route('devices.edit', $device->id) }}"
                    class="device-action action-edit"
                    title="Edit Device">
                    <i class="bi bi-pencil-square"></i>
                    Edit
                  </a>

                  <form
                    action="{{ route('devices.destroy', $device->id) }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this device?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="device-action action-delete">
                      <i class="bi bi-trash"></i>
                      Delete
                    </button>

                  </form>
                  @endif

                </div>
              </td>

            </tr>

            @empty

            <tr>
              <td colspan="8" class="text-center py-5">
                <i class="bi bi-hdd-stack text-muted fs-2 d-block mb-2"></i>
                <span class="text-muted">No devices found.</span>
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
