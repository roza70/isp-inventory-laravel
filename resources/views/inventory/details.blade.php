<x-app-layout>
  @php
  $inventoryFilters = array_filter(
  request()->only([
  'search',
  'brand',
  'model_name',
  'device_type',
  'status',
  'condition',
  ]),
  fn ($value) => filled($value)
  );
  @endphp

  <x-slot name="header">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h2 class="fw-semibold fs-4 mb-1">Inventory Details</h2>
        <p class="text-muted mb-0">
          {{ $title }}
        </p>
      </div>

      <a href="{{ route('inventory.index', $inventoryFilters) }}"
        class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Inventory
      </a>
    </div>
  </x-slot>

  <section class="container-fluid py-4">

    {{-- New / Old condition filters --}}
    @if($showConditionFilters)
    <div class="row g-3 mb-4">

      <div class="col-md-6">
        <a href="{{ route('inventory.details', array_merge(
            [
                'category' => $category,
                'value' => $value,
            ],
            $inventoryFilters,
            ['condition' => 'new']
        )) }}"
          class="text-decoration-none">

          <div class="card border-0 shadow-sm h-100
                            {{ $conditionFilter === 'new' ? 'border border-primary' : '' }}">
            <div class="card-body d-flex justify-content-between align-items-center">
              <div>
                <h6 class="text-muted mb-1">New Devices</h6>
                <h3 class="fw-bold text-primary mb-0">
                  {{ number_format($newCount) }}
                </h3>
              </div>

              <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                <i class="bi bi-box-seam text-primary fs-4"></i>
              </div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-6">
        <a href="{{ route('inventory.details', array_merge(
            [
                'category' => $category,
                'value' => $value,
            ],
            $inventoryFilters,
            ['condition' => 'old']
        )) }}"
          class="text-decoration-none">

          <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
              <div>
                <h6 class="text-muted mb-1">Old Devices</h6>
                <h3 class="fw-bold text-secondary mb-0">
                  {{ number_format($oldCount) }}
                </h3>
              </div>

              <div class="rounded-circle bg-secondary bg-opacity-10 p-3">
                <i class="bi bi-boxes text-secondary fs-4"></i>
              </div>
            </div>
          </div>
        </a>
      </div>

    </div>
    @endif

    {{-- Model-wise quantity breakdown --}}
    @if($showModelBreakdown)

    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div>
            <h5 class="fw-semibold mb-1">Model-wise Inventory</h5>
            <small class="text-muted">
              Select a model to view its individual devices.
            </small>
          </div>

          <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
            {{ $modelBreakdown->count() }} Models
          </span>
        </div>
      </div>

      <div class="card-body p-0">
        @if($modelBreakdown->isNotEmpty())

        {{-- Model-wise Search --}}
        <div class="p-3 border-bottom">
          <input
            type="search"
            id="inventoryModelDetailSearch"
            class="form-control"
            placeholder="Search brand, product model or device type..."
            autocomplete="off">
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="ps-3">#</th>
                <th>Brand</th>
                <th>Product Model</th>
                <th>Device Type</th>
                <th class="text-center">Quantity</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>

            <tbody>
              @foreach($modelBreakdown as $index => $model)
              <tr>
                <td class="ps-3">
                  {{ $index + 1 }}
                </td>

                <td>
                  {{ $model->brand ?: 'Unknown' }}
                </td>

                <td class="fw-semibold">
                  {{ $model->model_name ?: 'Unknown Model' }}
                </td>

                <td>
                  {{ $model->device_type ?: 'Unknown' }}
                </td>

                <td class="text-center">
                  <span class="badge bg-primary">
                    {{ number_format($model->total) }} pcs
                  </span>
                </td>

                <td class="text-center">
                  <a href="{{ route('inventory.details', array_merge(
                      [
                          'category' => 'model',
                          'value' => $model->product_id,
                      ],
                      $inventoryFilters
                  )) }}"
                    class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye me-1"></i>
                    View Devices
                  </a>
                </td>
              </tr>
              @endforeach
            </tbody>

            <tfoot class="table-light">
              <tr>
                <th colspan="4" class="text-end">
                  Total Devices
                </th>
                <th class="text-center">
                  {{ number_format($modelBreakdown->sum('total')) }}
                </th>
                <th></th>
              </tr>
            </tfoot>
          </table>
        </div>
        @else
        <div class="text-center py-5">
          <i class="bi bi-inbox fs-1 text-muted"></i>
          <p class="text-muted mt-2 mb-0">
            No model records found.
          </p>
        </div>
        @endif
      </div>
    </div>

    @else

    {{-- Individual device list --}}
    <div class="card border-0 shadow-sm">

      <div class="card-header bg-white py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="fw-semibold mb-1">
              Individual Device List
            </h5>
            <small class="text-muted">
              Device records matching the selected inventory category.
            </small>
          </div>

          <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
            {{ number_format($devices->count()) }} Devices
          </span>
        </div>
      </div>

      <div class="card-body p-0">
        @if($devices->isNotEmpty())

        {{-- Individual Device Search --}}
        <div class="p-3 border-bottom">
          <input
            type="search"
            id="inventoryDeviceDetailSearch"
            class="form-control"
            placeholder="Search brand, model, serial, MAC, status or warehouse..."
            autocomplete="off">
        </div>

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
                <th>Condition</th>
                <th>Status</th>
                <th>Warehouse</th>
                <th>Added Date & Time</th>
                <th>Organization</th>
                <th>Receiver Name</th>
                <th>Designation</th>
                <th>Contact</th>
                <th>Issue Date</th>
                <th>Return Date</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>

            <tbody>
              @foreach($devices as $index => $device)
              @php
              $latestUsage = $device->usageInfos->first();

              $statusClasses = [
              'in_stock' => 'bg-success',
              'in_use' => 'bg-primary',
              'faulty' => 'bg-danger',
              'written_off' => 'bg-dark',
              'wasted' => 'bg-secondary',
              ];

              $statusClass = $statusClasses[$device->status] ?? 'bg-secondary';
              @endphp

              <tr>
                <td class="ps-3">
                  {{ $index + 1 }}
                </td>

                <td>
                  {{ $device->product?->brand ?? 'N/A' }}
                </td>

                <td class="fw-semibold">
                  {{ $device->product?->model_name ?? 'N/A' }}
                </td>

                <td>
                  {{ $device->product?->type ?? 'N/A' }}
                </td>

                <td>
                  {{ $device->serial_number ?: 'N/A' }}
                </td>

                <td>
                  {{ $device->mac_address ?: 'N/A' }}
                </td>

                <td>
                  <span class="badge bg-light text-dark">
                    {{ ucfirst($device->condition ?? 'N/A') }}
                  </span>
                </td>

                <td>
                  <span class="badge {{ $statusClass }}">
                    {{ Str::headline($device->status) }}
                  </span>
                </td>

                <td>
                  {{ $device->warehouse?->name ?? 'Not Assigned' }}
                </td>

                <td class="text-nowrap">
                  {{ $device->created_at
                      ? $device->created_at->format('d-m-Y h:i A')
                      : 'N/A' }}
                </td>

                <td>
                  {{ $latestUsage?->organization?->name ?? 'N/A' }}
                </td>

                <td>
                  {{ $latestUsage?->received_by ?: 'N/A' }}
                </td>

                <td>
                  {{ $latestUsage?->received_by_designation ?: 'N/A' }}
                </td>

                <td>
                  {{ $latestUsage?->received_by_contact ?: 'N/A' }}
                </td>

                <td class="text-nowrap">
                  {{ $latestUsage?->issue_date
                      ? \Carbon\Carbon::parse($latestUsage->issue_date)->format('d-m-Y')
                      : 'N/A' }}
                </td>

                <td class="text-nowrap">
                  {{ $latestUsage?->return_date
                      ? \Carbon\Carbon::parse($latestUsage->return_date)->format('d-m-Y')
                      : 'N/A' }}
                </td>

                <td class="text-center">
                  <a href="{{ route('devices.show', $device->id) }}"
                    class="btn btn-sm btn-outline-primary text-nowrap">
                    <i class="bi bi-eye me-1"></i>
                    View Details
                  </a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @else
        <div class="text-center py-5">
          <i class="bi bi-inbox fs-1 text-muted"></i>
          <h6 class="mt-3">No Devices Found</h6>
          <p class="text-muted mb-0">
            There are no devices matching this selection.
          </p>
        </div>
        @endif
      </div>
    </div>

    @endif

  </section>

  <script>
    document.addEventListener('DOMContentLoaded', function() {

      // Model-wise Inventory Search
      const modelSearch = document.getElementById('inventoryModelDetailSearch');

      if (modelSearch) {
        const modelTable = modelSearch.closest('.card-body')
          .querySelector('table');

        const modelRows = modelTable.querySelectorAll('tbody tr');

        modelSearch.addEventListener('input', function() {
          const query = this.value.trim().toLowerCase();

          modelRows.forEach(function(row) {
            row.hidden = !row.textContent.toLowerCase().includes(query);
          });
        });
      }

      // Individual Device List Search
      const deviceSearch = document.getElementById('inventoryDeviceDetailSearch');

      if (deviceSearch) {
        const deviceTable = deviceSearch.closest('.card-body')
          .querySelector('table');

        const deviceRows = deviceTable.querySelectorAll('tbody tr');

        deviceSearch.addEventListener('input', function() {
          const query = this.value.trim().toLowerCase();

          deviceRows.forEach(function(row) {
            row.hidden = !row.textContent.toLowerCase().includes(query);
          });
        });
      }

    });
  </script>
</x-app-layout>