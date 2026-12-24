<x-app-layout>
  <x-slot name="header">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h2 class="fw-semibold fs-4 mb-1">Global Search</h2>
        <p class="text-muted mb-0">
          Search across your inventory and operational records.
        </p>
      </div>

      @if($term !== '')
      <span class="badge bg-primary">
        {{ $totalResults }} result(s) found
      </span>
      @endif
    </div>
  </x-slot>

  <div class="container-fluid py-4">
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body p-3 p-md-4">
        <form action="{{ route('global-search') }}" method="GET">
          <div class="input-group input-group-lg">
            <span class="input-group-text bg-white">
              <i class="bi bi-search"></i>
            </span>

            <input
              type="search"
              name="q"
              class="form-control"
              placeholder="Search serial number, MAC, product, organization..."
              value="{{ $term }}"
              maxlength="100"
              autofocus>

            <button type="submit" class="btn btn-primary px-4">
              Search
            </button>
          </div>

          <div class="form-text mt-2">
            Search devices, products, organizations, warehouses,
            usage records and other inventory activities.
          </div>
        </form>
      </div>
    </div>

    @if($term === '')
    <div class="card border-0 shadow-sm">
      <div class="card-body text-center py-5">
        <i class="bi bi-search display-4 text-muted"></i>
        <h5 class="mt-3 mb-2">Search your inventory</h5>
        <p class="text-muted mb-0">
          Enter a keyword to find matching records across the system.
        </p>
      </div>
    </div>

    @elseif($totalResults === 0)
    <div class="card border-0 shadow-sm">
      <div class="card-body text-center py-5">
        <i class="bi bi-inbox display-4 text-muted"></i>
        <h5 class="mt-3 mb-2">No results found</h5>
        <p class="text-muted mb-0">
          No records matched "{{ $term }}". Try another keyword.
        </p>
      </div>
    </div>

    @else
    <div class="mb-3">
      <h5 class="fw-semibold mb-1">
        Search results for "{{ $term }}"
      </h5>
      <p class="text-muted small mb-0">
        Found {{ $totalResults }} matching record(s).
      </p>
    </div>

    @foreach($results as $category => $items)
    @if($items->isNotEmpty())
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
          <h6 class="fw-semibold mb-0">
            {{ $category }}
          </h6>

          <span class="badge bg-light text-dark">
            {{ $items->count() }}
          </span>
        </div>
      </div>

      <div class="list-group list-group-flush">
        @foreach($items as $item)
        @php
        $href = '#';
        $title = 'Record #' . $item->id;
        $description = '';

        switch ($category) {
        case 'Devices':
        $href = route('devices.show', $item->id);
        $title = optional($item->product)->model_name ?? 'Device';
        $description = 'Serial: ' . ($item->serial_number ?? 'N/A')
        . ' | MAC: ' . ($item->mac_address ?? 'N/A')
        . ' | Status: ' . ($item->status ?? 'N/A')
        . ' | Warehouse: ' . (optional($item->warehouse)->name ?? 'N/A');
        break;

        case 'Products':
        $href = route('products.show', $item->id);
        $title = $item->model_name;
        $description = ($item->brand ?? 'N/A')
        . ' | Type: ' . ($item->type ?? 'N/A');
        break;

        case 'Organizations':
        $href = route('organizations.show', $item->id);
        $title = $item->name;
        $description = ($item->address ?? 'No address')
        . ' | Phone: ' . ($item->phone ?? 'N/A');
        break;

        case 'Warehouses':
        $href = route('warehouses.show', $item->id);
        $title = $item->name;
        $description = ($item->location ?? 'No location')
        . ' | Contact: ' . ($item->contact_person ?? 'N/A');
        break;

        case 'Usage Infos':
        $href = route('usage-infos.index');
        $title = $item->received_by ?: 'Usage Record #' . $item->id;
        $description = 'Organization: '
        . (optional($item->organization)->name ?? 'N/A')
        . ' | Device: '
        . (optional($item->device)->serial_number ?? 'N/A')
        . ' | Issue date: '
        . ($item->issue_date ?? 'N/A');
        break;

        case 'Stock Receipts':
        $href = route('stock-receipts.index');
        $title = 'Stock Receipt #' . $item->id;
        $description = 'Device: '
        . (optional($item->device)->serial_number ?? 'N/A')
        . ' | Warehouse: '
        . (optional($item->warehouse)->name ?? 'N/A')
        . ' | Date: '
        . ($item->received_date ?? 'N/A');
        break;

        case 'Router Transactions':
        $href = route('router-transactions.index');
        $title = 'Router Transaction #' . $item->id;
        $description = 'Device: '
        . (optional($item->device)->serial_number ?? 'N/A')
        . ' | Organization: '
        . (optional($item->organization)->name ?? 'N/A')
        . ' | Status: '
        . ($item->status ?? 'N/A');
        break;

        case 'Faulty Devices':
        $href = route('faulty-devices.index');
        $title = 'Faulty Device #' . $item->id;
        $description = 'Device: '
        . (optional($item->device)->serial_number ?? 'N/A')
        . ' | Fault: '
        . ($item->fault_description ?? 'N/A')
        . ' | Status: '
        . ($item->resolution_status ?? 'N/A');
        break;

        case 'Warehouse Transfers':
        $href = route('warehouse-transfers.index');
        $title = 'Warehouse Transfer #' . $item->id;
        $description = 'Device: '
        . (optional($item->device)->serial_number ?? 'N/A')
        . ' | From: '
        . (optional($item->fromWarehouse)->name ?? 'N/A')
        . ' | To: '
        . (optional($item->toWarehouse)->name ?? 'N/A')
        . ' | Status: '
        . ($item->approval_status ?? 'N/A');
        break;

        case 'Stock Adjustments':
        $href = route('stock-adjustments.index');
        $title = 'Stock Adjustment #' . $item->id;
        $description = 'Serial: '
        . ($item->serial_number ?? 'N/A')
        . ' | Type: '
        . ($item->adjustment_type ?? 'N/A')
        . ' | Status: '
        . ($item->approval_status ?? 'N/A')
        . ' | Reason: '
        . ($item->reason ?? 'N/A');
        break;

        case 'Wastages':
        $href = route('wastages.index');
        $title = 'Wastage #' . $item->id;
        $description = 'Device: '
        . (optional($item->device)->serial_number ?? 'N/A')
        . ' | Reason: '
        . ($item->reason ?? 'N/A')
        . ' | Date: '
        . ($item->wastage_date ?? 'N/A');
        break;
        }
        @endphp

        <a
          href="{{ $href }}"
          class="list-group-item list-group-item-action py-3">
          <div class="d-flex justify-content-between align-items-start gap-3">
            <div class="min-w-0">
              <div class="fw-semibold text-dark">
                {{ $title }}
              </div>

              <div class="text-muted small mt-1">
                {{ $description }}
              </div>
            </div>

            <i class="bi bi-arrow-up-right text-primary mt-1"></i>
          </div>
        </a>
        @endforeach
      </div>
    </div>
    @endif
    @endforeach
    @endif
  </div>
</x-app-layout>