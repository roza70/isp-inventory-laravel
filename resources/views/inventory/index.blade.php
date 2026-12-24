<x-app-layout>
  <x-slot name="header">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h2 class="fw-semibold fs-4 mb-1">Inventory Overview</h2>
        <p class="text-muted mb-0">
          Complete inventory summary, device distribution and stock status.
        </p>
      </div>
      <a href="{{ route('reports.available-stock') }}" class="btn btn-outline-primary">
        <i class="bi bi-file-earmark-pdf me-1"></i> Available Stock Report
      </a>
    </div>
  </x-slot>

  <section class="container-fluid py-4 inventory-dashboard">
    @php
    $cardColors = ['blue', 'purple', 'teal', 'orange', 'pink', 'green'];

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

    {{-- 1. Search and Advanced Filters --}}
    <div class="card border-0 shadow-sm mb-4 inventory-section">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">
          <i class="bi bi-search me-2 text-primary"></i>
          Search Inventory
        </h5>
        <p class="text-muted small mb-0 mt-1">
          Search by Serial Number, MAC Address, Brand, Product Model,
          Device Type, Status, Warehouse or Organization.
        </p>
      </div>

      <div class="card-body">
        <form action="{{ route('inventory.index') }}" method="GET">

          {{-- Search Input --}}
          <div class="inventory-search-layout">
            <div>
              <label for="inventoryGlobalSearch" class="form-label fw-semibold">
                Global Search
              </label>

              <div class="input-group inventory-search-input">
                <span class="input-group-text bg-light">
                  <i class="bi bi-search text-primary"></i>
                </span>

                <input
                  type="text"
                  id="inventoryGlobalSearch"
                  name="search"
                  class="form-control"
                  value="{{ request('search') }}"
                  placeholder="Search serial, MAC, brand, model, type, status, warehouse or organization...">
              </div>
            </div>

            <button type="submit" class="btn btn-primary inventory-search-submit">
              <i class="bi bi-search me-2"></i>
              Search Inventory
            </button>
          </div>

          {{-- Advanced Filters --}}
          <div class="inventory-advanced-filters">
            <div class="d-flex align-items-center gap-2 mb-3">
              <i class="bi bi-funnel text-primary"></i>
              <h6 class="fw-semibold mb-0">Advanced Filters</h6>
            </div>

            <div class="inventory-filter-layout">

              <div>
                <label class="form-label">Brand</label>
                <input
                  type="text"
                  name="brand"
                  class="form-control"
                  list="inventory-brands"
                  value="{{ request('brand') }}"
                  placeholder="Search brand">

                <datalist id="inventory-brands">
                  @foreach($brands as $brand)
                  <option value="{{ $brand }}">
                    @endforeach
                </datalist>
              </div>

              <div>
                <label class="form-label">Model Name</label>
                <input
                  type="text"
                  name="model_name"
                  class="form-control"
                  value="{{ request('model_name') }}"
                  placeholder="Search model">
              </div>

              <div>
                <label class="form-label">Device Type</label>
                <select name="device_type" class="form-select">
                  <option value="">All Types</option>
                  @foreach($deviceTypes as $type)
                  <option value="{{ $type }}" @selected(request('device_type')==$type)>
                    {{ $type }}
                  </option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                  <option value="">All Statuses</option>
                  <option value="in_stock" @selected(request('status')=='in_stock' )>In Stock</option>
                  <option value="in_use" @selected(request('status')=='in_use' )>In Use</option>
                  <option value="faulty" @selected(request('status')=='faulty' )>Faulty</option>
                  <option value="written_off" @selected(request('status')=='written_off' )>Written Off</option>
                  <option value="wasted" @selected(request('status')=='wasted' )>Wasted</option>
                </select>
              </div>

              <div>
                <label class="form-label">Condition</label>
                <select name="condition" class="form-select">
                  <option value="">All Conditions</option>
                  <option value="new" @selected(request('condition')=='new' )>New</option>
                  <option value="old" @selected(request('condition')=='old' )>Old</option>
                </select>
              </div>

            </div>

            <div class="inventory-filter-actions">
              <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-funnel me-1"></i>
                Apply Search & Filters
              </button>

              <a href="{{ route('inventory.index') }}"
                class="btn btn-light border px-4"
                onclick="sessionStorage.setItem('inventoryResetScroll', window.scrollY)">
                <i class="bi bi-arrow-counterclockwise me-1"></i>
                Reset
              </a>
            </div>
          </div>
        </form>
      </div>
    </div>

    {{-- Global Search Results --}}
    @if(request()->filled('search'))
    <div class="card border-0 shadow-sm mb-4 inventory-section">
      <div class="card-header bg-white py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="fw-semibold mb-1">
              <i class="bi bi-list-ul text-primary me-2"></i> Search Results
            </h5>
            <p class="text-muted small mb-0">
              Matching devices for "{{ request('search') }}"
            </p>
          </div>
          <span class="badge bg-primary rounded-pill px-3 py-2">
            {{ number_format($devices->count()) }} Results
          </span>
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="ps-3">#</th>
                <th>Brand</th>
                <th>Product Model</th>
                <th>Serial Number</th>
                <th>MAC Address</th>
                <th>Device Type</th>
                <th>Status</th>
                <th>Warehouse</th>
                <th class="text-end pe-3">Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($devices as $device)
              <tr>
                <td class="ps-3">{{ $loop->iteration }}</td>
                <td class="fw-medium">{{ $device->product?->brand ?: 'Unknown' }}</td>
                <td class="fw-semibold">{{ $device->product?->model_name ?: 'Unknown Model' }}</td>
                <td>{{ $device->serial_number ?: 'N/A' }}</td>
                <td>{{ $device->mac_address ?: 'N/A' }}</td>
                <td>{{ $device->product?->type ?: 'N/A' }}</td>
                <td>
                  <span class="badge bg-light text-dark border">
                    {{ \Illuminate\Support\Str::headline($device->status ?? 'unknown') }}
                  </span>
                </td>
                <td>{{ $device->warehouse?->name ?? 'Not Assigned' }}</td>
                <td class="text-end pe-3">
                  <a href="{{ route('devices.show', $device->id) }}"
                    class="btn btn-sm btn-outline-primary text-nowrap">
                    <i class="bi bi-eye me-1"></i> View
                  </a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="9" class="text-center py-4 text-muted">
                  <i class="bi bi-search fs-4 d-block mb-2"></i>
                  No matching devices found.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    @endif

    {{-- 2. Inventory Summary --}}
    <div class="row g-3 mb-4">
      @php
      $summaryCards = [
      ['title'=>'Total Devices','count'=>$totalDevices,'category'=>'total','value'=>null,'icon'=>'bi-hdd-stack','color'=>'primary'],
      ['title'=>'In Stock','count'=>$inStock,'category'=>'status','value'=>'in_stock','icon'=>'bi-box-seam','color'=>'success'],
      ['title'=>'In Use','count'=>$inUse,'category'=>'status','value'=>'in_use','icon'=>'bi-router','color'=>'info'],
      ['title'=>'Faulty','count'=>$faulty,'category'=>'status','value'=>'faulty','icon'=>'bi-exclamation-triangle','color'=>'danger'],
      ['title'=>'New Devices','count'=>$newDevices,'category'=>'condition','value'=>'new','icon'=>'bi-stars','color'=>'warning'],
      ['title'=>'Old Devices','count'=>$oldDevices,'category'=>'condition','value'=>'old','icon'=>'bi-clock-history','color'=>'secondary'],
      ];
      @endphp

      @foreach($summaryCards as $card)
      <div class="col-12 col-sm-6 col-xl-4 col-xxl-2">
        <a href="{{ route('inventory.details', array_merge(
            array_filter([
                'category' => $card['category'],
                'value' => $card['value'],
            ], fn ($value) => $value !== null),
            $inventoryFilters
        )) }}" class="text-decoration-none text-reset">
          <div class="card border-0 shadow-sm h-100 inventory-summary-card summary-{{ $card['color'] }}">
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="text-muted small mb-2">{{ $card['title'] }}</div>
                  <div class="fs-3 fw-bold text-{{ $card['color'] }}">
                    {{ number_format($card['count']) }}
                  </div>
                </div>
                <div class="inventory-icon text-{{ $card['color'] }}">
                  <i class="bi {{ $card['icon'] }}"></i>
                </div>
              </div>
              <div class="small text-muted mt-3">
                View devices <i class="bi bi-arrow-up-right ms-1"></i>
              </div>
            </div>
          </div>
        </a>
      </div>
      @endforeach
    </div>

    {{-- 3. Warehouse-wise Inventory --}}
    <div class="card border-0 shadow-sm mb-4 inventory-section">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">
          <i class="bi bi-building text-primary me-2"></i> Warehouse-wise Inventory
        </h5>
        <p class="text-muted small mb-0 mt-1">
          Device distribution across warehouses and unassigned stock.
        </p>
      </div>
      <div class="card-body">
        <div class="row g-3">
          @forelse($warehouseBreakdown as $item)
          <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <a href="{{ route('inventory.details', array_merge([
                'category' => 'warehouse',
                'value' => $item->warehouse_id ?? 'not-assigned',
            ], $inventoryFilters)) }}" class="text-decoration-none">
              <div class="inventory-color-card warehouse-card color-{{ $cardColors[$loop->index % count($cardColors)] }} h-100">
                <div class="d-flex justify-content-between align-items-start">
                  <div class="inventory-card-icon"><i class="bi bi-house-gear"></i></div>
                  <span class="inventory-card-arrow"><i class="bi bi-arrow-up-right"></i></span>
                </div>
                <div class="inventory-card-name mt-3">{{ $item->label }}</div>
                <div class="inventory-card-count">
                  {{ number_format($item->total) }} <small>Devices</small>
                </div>
                <div class="inventory-card-footer">View warehouse devices</div>
              </div>
            </a>
          </div>
          @empty
          <div class="col-12 text-muted">No warehouse records found.</div>
          @endforelse
        </div>
      </div>
    </div>

    {{-- 4. Recent Inventory Movements --}}
    <div class="card border-0 shadow-sm mb-4 inventory-section">
      <div class="card-header bg-white py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="mb-1 fw-semibold">
              <i class="bi bi-clock-history text-primary me-2"></i>
              Recent Inventory Movements
            </h5>
            <p class="text-muted small mb-0">
              Latest stock receipts, device issues, returns, transfers and adjustments.
            </p>
          </div>
          <span class="badge bg-light text-secondary border">
            Latest {{ $recentMovements->count() }} Activities
          </span>
        </div>
      </div>

      <div class="card-body p-0">
        @forelse($recentMovements as $movement)
        @php
        $movementStyles = [
        'Received' => ['icon' => 'bi-box-arrow-in-down', 'class' => 'success'],
        'Issued' => ['icon' => 'bi-box-arrow-up-right', 'class' => 'primary'],
        'Returned' => ['icon' => 'bi-arrow-return-left', 'class' => 'info'],
        'Transferred' => ['icon' => 'bi-arrow-left-right', 'class' => 'warning'],
        'Stock Increased' => ['icon' => 'bi-plus-circle', 'class' => 'success'],
        'Stock Decreased' => ['icon' => 'bi-dash-circle', 'class' => 'danger'],
        ];

        $style = $movementStyles[$movement['type']] ?? [
        'icon' => 'bi-activity',
        'class' => 'secondary',
        ];

        $device = $movement['device'];
        $productName = $movement['product_name']
        ?? ($device?->product
        ? trim(($device->product->brand ?? '') . ' ' . ($device->product->model_name ?? ''))
        : 'Device');
        @endphp

        <div class="d-flex align-items-start gap-3 p-3 border-bottom">
          <div class="rounded-circle bg-light text-{{ $style['class'] }} d-flex align-items-center justify-content-center flex-shrink-0"
            style="width:42px;height:42px;">
            <i class="bi {{ $style['icon'] }} fs-5"></i>
          </div>

          <div class="flex-grow-1">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
              <div>
                <div class="fw-semibold text-dark">
                  {{ $movement['type'] }}
                </div>
                <div class="small text-muted">
                  {{ $movement['description'] ?: 'Inventory activity' }}
                </div>
              </div>

              <span class="badge bg-{{ $style['class'] }}-subtle text-{{ $style['class'] }}">
                {{ $movement['type'] }}
              </span>
            </div>

            <div class="mt-2 small">
              <span class="fw-semibold">{{ $productName }}</span>

              @if($device?->serial_number)
              <span class="text-muted ms-2">
                SN: {{ $device->serial_number }}
              </span>
              @endif
            </div>

            <div class="d-flex flex-wrap gap-3 mt-2 text-muted small">
              <span>
                <i class="bi bi-geo-alt me-1"></i>
                {{ $movement['location'] }}
              </span>
              <span>
                <i class="bi bi-calendar3 me-1"></i>
                {{ $movement['date']->format('d M Y') }}
              </span>
            </div>

            @if(!empty($movement['details']))
            <div class="small text-muted mt-1">
              {{ $movement['details'] }}
            </div>
            @endif
          </div>
        </div>
        @empty
        <div class="text-center py-5 text-muted">
          <i class="bi bi-inbox fs-2 d-block mb-2"></i>
          No recent inventory movements found.
        </div>
        @endforelse
      </div>
    </div>

    {{-- 5. Brand-wise Inventory --}}
    <div class="card border-0 shadow-sm mb-4 inventory-section">
      <div class="card-header bg-white py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
          <div>
            <h5 class="mb-1 fw-semibold">
              <i class="bi bi-cpu text-primary me-2"></i> Model-wise Inventory
            </h5>
            <p class="text-muted small mb-0">
              Select a model to view its individual devices.
            </p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <select id="modelTypeFilter" class="form-select form-select-sm" style="min-width:145px">
              <option value="">All Device Types</option>
              @foreach($typeBreakdown as $typeItem)
              <option value="{{ strtolower($typeItem->label) }}">{{ $typeItem->label }}</option>
              @endforeach
            </select>
            <select id="modelSort" class="form-select form-select-sm" style="min-width:145px">
              <option value="brand">Sort: Brand</option>
              <option value="type">Sort: Device Type</option>
            </select>
          </div>
        </div>
        <div class="mt-3">
          <input type="search" id="modelSearchInput" class="form-control"
            placeholder="Search brand or product model...">
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 inventory-model-table" id="modelQuantityTable">
            <thead class="table-light">
              <tr>
                <th class="ps-3">#</th>
                <th>Brand</th>
                <th>Product Model</th>
                <th>Device Type</th>
                <th class="text-center pe-3">Quantity</th>
              </tr>
            </thead>
            <tbody>
              @forelse($modelBreakdown as $item)
              <tr class="model-click-row" tabindex="0" role="link"
                style="cursor:pointer;"
                onclick="window.location.href=this.dataset.url"
                onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.location.href=this.dataset.url;}"
                data-url="{{ route('inventory.details', array_merge([
                    'category' => 'model',
                    'value' => $item->product_id,
                ], $inventoryFilters)) }}"
                data-brand="{{ strtolower($item->brand ?? 'unknown') }}"
                data-model="{{ strtolower($item->model_name ?? 'unknown model') }}"
                data-type="{{ strtolower($item->device_type ?? '') }}">
                <td class="ps-3">{{ $loop->iteration }}</td>
                <td class="fw-medium">{{ $item->brand ?: 'Unknown' }}</td>
                <td class="fw-semibold text-primary">
                  {{ $item->model_name ?: 'Unknown Model' }}
                  <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                </td>
                <td>
                  <span class="badge bg-light text-dark border">
                    {{ $item->device_type ?: 'N/A' }}
                  </span>
                </td>
                <td class="text-center pe-3">
                  <span class="badge bg-primary rounded-pill px-3 py-2">
                    {{ number_format($item->total) }} Pcs
                  </span>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center py-4 text-muted">No model records found.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div id="modelNoResults" class="text-center text-muted py-4 d-none">
          No models match the selected search or filter.
        </div>
      </div>
    </div>

    {{-- 6. Device Type Breakdown --}}
    <div class="card border-0 shadow-sm mb-4 inventory-section">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">
          <i class="bi bi-diagram-3 text-primary me-2"></i> Device Type Breakdown
        </h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          @forelse($typeBreakdown as $item)
          <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route('inventory.details', array_merge([
                'category' => 'type',
                'value' => $item->label,
            ], $inventoryFilters)) }}"
              class="text-decoration-none">
              <div class="inventory-color-card type-card color-{{ $cardColors[$loop->index % count($cardColors)] }}">
                <div class="d-flex justify-content-between">
                  <div class="inventory-card-icon"><i class="bi bi-router"></i></div>
                  <i class="bi bi-arrow-up-right inventory-card-arrow"></i>
                </div>
                <div class="inventory-card-name mt-3">{{ $item->label ?: 'Unknown' }}</div>
                <div class="inventory-card-count">
                  {{ number_format($item->total) }} <small>Devices</small>
                </div>
              </div>
            </a>
          </div>
          @empty
          <div class="col-12 text-muted">No device type records found.</div>
          @endforelse
        </div>
      </div>
    </div>

    {{-- 7. Status Breakdown --}}
    <div class="card border-0 shadow-sm mb-4 inventory-section">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">
          <i class="bi bi-clipboard2-check text-primary me-2"></i> Status Breakdown
        </h5>
      </div>
      <div class="card-body">
        @php
        $statusColors = [
        'in_stock' => 'green',
        'in_use' => 'blue',
        'faulty' => 'red',
        'written_off' => 'gray',
        'wasted' => 'orange',
        ];
        @endphp
        <div class="row g-3">
          @forelse($statusBreakdown as $item)
          <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route('inventory.details', array_merge([
                'category' => 'status',
                'value' => $item->label,
            ], $inventoryFilters)) }}"
              class="text-decoration-none">
              <div class="inventory-color-card status-card status-{{ $statusColors[$item->label] ?? 'purple' }}">
                <div class="d-flex justify-content-between">
                  <div class="inventory-card-icon"><i class="bi bi-check2-circle"></i></div>
                  <i class="bi bi-arrow-up-right inventory-card-arrow"></i>
                </div>
                <div class="inventory-card-name mt-3">
                  {{ \Illuminate\Support\Str::headline($item->label) }}
                </div>
                <div class="inventory-card-count">
                  {{ number_format($item->total) }} <small>Devices</small>
                </div>
              </div>
            </a>
          </div>
          @empty
          <div class="col-12 text-muted">No status records found.</div>
          @endforelse
        </div>
      </div>
    </div>

    {{-- 8. Organization-wise Device Usage --}}
    <div class="card border-0 shadow-sm mb-4 inventory-section">
      <div class="card-header bg-white py-3">
        <h5 class="mb-1 fw-semibold">
          <i class="bi bi-people text-primary me-2"></i> Organization-wise Device Usage
        </h5>
        <p class="text-muted small mb-0">
          Active devices currently assigned to each organization.
        </p>
        <div class="mt-3">
          <input type="search" id="organizationSearchInput" class="form-control"
            placeholder="Search organization or branch name...">
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" id="organizationUsageTable">
            <thead class="table-light">
              <tr>
                <th class="ps-3">#</th>
                <th>Organization / Branch</th>
                <th class="text-center">Devices in Use</th>
                <th class="text-end pe-3">Details</th>
              </tr>
            </thead>
            <tbody>
              @forelse($organizations as $organization)
              <tr class="organization-search-row"
                data-search="{{ strtolower($organization->name . ' ' . ($organization->address ?? '')) }}">
                <td class="ps-3">{{ $loop->iteration }}</td>
                <td>
                  <div class="fw-semibold">{{ $organization->name }}</div>
                  @if($organization->address)
                  <small class="text-muted">{{ $organization->address }}</small>
                  @endif
                </td>
                <td class="text-center">
                  <span class="badge bg-primary rounded-pill px-3 py-2">
                    {{ number_format($organization->active_devices_count) }}
                  </span>
                </td>
                <td class="text-end pe-3">
                  <a href="{{ route('inventory.organizations.show', $organization) }}{{ count($inventoryFilters) ? '?' . http_build_query($inventoryFilters) : '' }}"
                    class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-eye me-1"></i> View Devices
                  </a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="4" class="text-center py-4 text-muted">No organization records found.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="text-center text-muted py-3 d-none" id="organizationNoResults">
          No matching organizations found.
        </div>
      </div>
    </div>

  </section>

  <style>
    /* ==========================================
     ISP INVENTORY — STITCH INSPIRED DASHBOARD
     Bootstrap 5 compatible
  ========================================== */

    .inventory-dashboard {
      --inv-primary: #004ac6;
      --inv-blue: #2563eb;
      --inv-text: #111c2d;
      --inv-muted: #475569;
      --inv-border: #e2e8f0;
      --inv-bg: #f8fafc;
      --inv-surface: #ffffff;

      color: var(--inv-text);
      background: var(--inv-bg);
      padding: 24px !important;
      font-size: 14px;
    }

    /* Page sections */

    .inventory-dashboard .inventory-section {
      background: var(--inv-surface);
      border: 1px solid var(--inv-border) !important;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 1px 3px rgba(15, 23, 42, .06) !important;
      margin-bottom: 24px !important;
    }

    .inventory-dashboard .card-header {
      background: #fff !important;
      border-bottom: 1px solid var(--inv-border);
      padding: 17px 20px !important;
    }

    .inventory-dashboard .card-body {
      padding: 20px;
    }

    .inventory-dashboard h2,
    .inventory-dashboard h5,
    .inventory-dashboard h6 {
      color: var(--inv-text);
      letter-spacing: -.2px;
    }

    .inventory-dashboard h5 {
      font-size: 17px;
      font-weight: 700 !important;
    }

    .inventory-dashboard .text-muted {
      color: var(--inv-muted) !important;
    }

    /* General form controls */

    .inventory-dashboard .form-control,
    .inventory-dashboard .form-select,
    .inventory-dashboard .input-group-text {
      border-color: #cbd5e1;
      border-radius: 8px;
      color: var(--inv-text);
      font-size: 14px;
      min-height: 41px;
    }

    .inventory-dashboard .input-group .form-control {
      border-radius: 0 8px 8px 0;
    }

    .inventory-dashboard .input-group-text {
      border-radius: 8px 0 0 8px;
    }

    .inventory-dashboard .form-control:focus,
    .inventory-dashboard .form-select:focus {
      border-color: var(--inv-blue);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .inventory-dashboard .form-label {
      color: #334155;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 7px;
    }

    .inventory-dashboard .btn {
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      transition: all .18s ease;
    }

    .inventory-dashboard .btn-primary {
      background: var(--inv-primary);
      border-color: var(--inv-primary);
    }

    .inventory-dashboard .btn-primary:hover {
      background: #003da5;
      border-color: #003da5;
    }

    /* Search and Advanced Filters */

    .inventory-dashboard .inventory-search-layout {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 210px;
      gap: 16px;
      align-items: end;
    }

    .inventory-dashboard .inventory-search-input {
      width: 100%;
    }

    .inventory-dashboard .inventory-search-input .form-control,
    .inventory-dashboard .inventory-search-input .input-group-text {
      min-height: 48px;
    }

    .inventory-dashboard .inventory-search-submit {
      min-height: 48px;
      white-space: nowrap;
    }

    .inventory-dashboard .inventory-advanced-filters {
      border-top: 1px solid var(--inv-border);
      margin-top: 24px;
      padding-top: 20px;
    }

    .inventory-dashboard .inventory-filter-layout {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
      gap: 16px;
    }

    .inventory-dashboard .inventory-filter-layout>div {
      min-width: 0;
    }

    .inventory-dashboard .inventory-filter-layout .form-control,
    .inventory-dashboard .inventory-filter-layout .form-select {
      width: 100%;
      min-width: 0;
      min-height: 44px;
    }

    .inventory-dashboard .inventory-filter-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 20px;
    }

    /* Summary cards */

    .inventory-summary-card {
      position: relative;
      background: #fff;
      border: 1px solid var(--inv-border) !important;
      border-radius: 12px;
      overflow: hidden;
      min-height: 145px;
      transition: transform .18s ease, box-shadow .18s ease,
        border-color .18s ease;
    }

    .inventory-summary-card:hover {
      transform: translateY(-3px);
      border-color: #93b4ed !important;
      box-shadow: 0 7px 20px rgba(15, 23, 42, .09) !important;
    }

    .inventory-summary-card .card-body {
      padding: 20px !important;
    }

    .inventory-summary-card .text-muted {
      font-size: 13px;
      font-weight: 600;
      color: #475569 !important;
    }

    .inventory-summary-card .fs-3 {
      font-size: 30px !important;
      line-height: 1.2;
      font-weight: 750 !important;
      color: var(--inv-text);
    }

    .inventory-summary-card .inventory-icon {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 45px;
      height: 45px;
      border-radius: 11px;
      font-size: 21px;
      opacity: 1;
    }

    .summary-primary .inventory-icon {
      background: #eff6ff;
      color: #2563eb !important;
    }

    .summary-success .inventory-icon {
      background: #f0fdf4;
      color: #16a34a !important;
    }

    .summary-info .inventory-icon {
      background: #f0fdfa;
      color: #0d9488 !important;
    }

    .summary-danger .inventory-icon {
      background: #fef2f2;
      color: #dc2626 !important;
    }

    .summary-warning .inventory-icon {
      background: #fff7ed;
      color: #ea580c !important;
    }

    .summary-secondary .inventory-icon {
      background: #f1f5f9;
      color: #64748b !important;
    }

    .inventory-summary-card .small {
      font-size: 12px;
      font-weight: 600;
      color: #64748b !important;
    }

    /* Warehouse and breakdown cards */

    .inventory-color-card {
      position: relative;
      min-height: 155px;
      height: 100%;
      padding: 18px;
      border: 1px solid var(--inv-border);
      border-radius: 12px;
      color: var(--inv-text);
      transition: transform .18s ease, box-shadow .18s ease,
        border-color .18s ease;
    }

    .inventory-color-card:hover {
      transform: translateY(-3px);
      border-color: #93b4ed;
      box-shadow: 0 7px 20px rgba(15, 23, 42, .09);
    }

    .inventory-card-icon {
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 10px;
      background: rgba(255, 255, 255, .85);
      border: 1px solid rgba(148, 163, 184, .2);
      font-size: 19px;
    }

    .inventory-card-arrow {
      color: #64748b;
      font-size: 14px;
    }

    .inventory-card-name {
      color: #243247;
      font-size: 15px;
      font-weight: 700;
      overflow-wrap: anywhere;
    }

    .inventory-card-count {
      color: #111c2d;
      font-size: 27px;
      font-weight: 750;
      line-height: 1.3;
      margin-top: 7px;
    }

    .inventory-card-count small {
      color: #64748b;
      font-size: 12px;
      font-weight: 500;
    }

    .inventory-card-footer {
      color: #64748b;
      font-size: 12px;
      margin-top: 8px;
    }

    /* Soft category backgrounds */

    .color-blue {
      background: #eff6ff;
    }

    .color-purple {
      background: #f5f3ff;
    }

    .color-teal {
      background: #f0fdfa;
    }

    .color-orange {
      background: #fff7ed;
    }

    .color-pink {
      background: #fdf2f8;
    }

    .color-green {
      background: #f0fdf4;
    }

    .status-green {
      background: #f0fdf4;
    }

    .status-blue {
      background: #eff6ff;
    }

    .status-red {
      background: #fef2f2;
    }

    .status-gray {
      background: #f1f5f9;
    }

    .status-orange {
      background: #fff7ed;
    }

    .status-purple {
      background: #f5f3ff;
    }

    /* Recent Inventory Movements */

    .inventory-dashboard .inventory-section .border-bottom {
      border-color: #edf1f5 !important;
    }

    .inventory-dashboard .inventory-section .rounded-circle {
      border: 1px solid #e2e8f0;
    }

    .inventory-dashboard .badge {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .1px;
      padding: 6px 10px;
    }

    .inventory-dashboard .bg-success-subtle {
      background: #f0fdf4 !important;
    }

    .inventory-dashboard .bg-primary-subtle {
      background: #eff6ff !important;
    }

    .inventory-dashboard .bg-info-subtle {
      background: #f0fdfa !important;
    }

    .inventory-dashboard .bg-warning-subtle {
      background: #fff7ed !important;
    }

    .inventory-dashboard .bg-danger-subtle {
      background: #fef2f2 !important;
    }

    /* Tables */

    .inventory-dashboard .table {
      color: var(--inv-text);
      margin-bottom: 0;
      font-size: 13px;
    }

    .inventory-dashboard .table thead th {
      background: #f8fafc;
      color: #475569;
      border-bottom: 1px solid var(--inv-border);
      border-top: 0;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .45px;
      padding: 13px 12px;
      text-transform: uppercase;
      vertical-align: middle;
    }

    .inventory-dashboard .table tbody td {
      border-color: #edf1f5;
      padding: 13px 12px;
      vertical-align: middle;
    }

    .inventory-dashboard .table-hover tbody tr:hover {
      background: #f8fbff;
    }

    .inventory-dashboard .table .badge {
      white-space: nowrap;
    }

    /* Model table */

    .inventory-model-table th,
    .inventory-model-table td {
      vertical-align: middle;
      white-space: nowrap;
    }

    .inventory-model-table tbody tr.model-click-row {
      cursor: pointer;
      transition: background-color .15s ease;
    }

    .inventory-model-table tbody tr.model-click-row:hover,
    .inventory-model-table tbody tr.model-click-row:focus {
      background: #eff6ff;
      outline: none;
    }

    .inventory-model-table tbody tr.model-click-row:active {
      background: #dbeafe;
    }

    /* Organization search */

    #organizationSearchInput,
    #modelSearchInput {
      max-width: 100%;
      min-height: 40px;
    }

    #organizationNoResults,
    #modelNoResults {
      font-size: 13px;
    }

    /* Empty states */

    .inventory-dashboard .text-center.py-4,
    .inventory-dashboard .text-center.py-5 {
      color: #64748b;
    }

    /* Report action */

    .inventory-dashboard a.btn-outline-primary {
      color: var(--inv-primary);
      border-color: #93b4ed;
      background: #fff;
    }

    .inventory-dashboard a.btn-outline-primary:hover {
      color: #fff;
      background: var(--inv-primary);
      border-color: var(--inv-primary);
    }

    /* Responsive layout */

    @media (min-width: 1400px) {
      .inventory-dashboard {
        padding: 28px !important;
      }
    }

    @media (max-width: 991px) {
      .inventory-dashboard {
        padding: 18px !important;
      }

      .inventory-dashboard .card-body {
        padding: 16px;
      }
    }

    @media (max-width: 767.98px) {
      .inventory-dashboard {
        padding: 13px !important;
      }

      .inventory-dashboard .card-header {
        padding: 15px !important;
      }

      .inventory-dashboard .card-body {
        padding: 14px;
      }

      .inventory-dashboard .inventory-search-layout {
        grid-template-columns: 1fr;
      }

      .inventory-dashboard .inventory-search-submit {
        width: 100%;
      }

      .inventory-dashboard .inventory-filter-layout {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .inventory-summary-card {
        min-height: 125px;
      }

      .inventory-summary-card .fs-3 {
        font-size: 25px !important;
      }

      .inventory-color-card {
        min-height: 140px;
        padding: 14px;
      }

      .inventory-card-count {
        font-size: 23px;
      }

      .inventory-model-table {
        font-size: 12px;
      }

      .inventory-dashboard .table thead th {
        font-size: 10px;
      }

      .inventory-dashboard .table tbody td {
        padding: 11px 9px;
      }
    }

    @media (max-width: 480px) {
      .inventory-dashboard .inventory-filter-layout {
        grid-template-columns: 1fr;
      }

      .inventory-dashboard .inventory-filter-actions {
        flex-direction: column;
      }

      .inventory-dashboard .inventory-filter-actions .btn {
        width: 100%;
      }
    }
  </style>
  <script>
    (() => {
      const savedScroll = sessionStorage.getItem('inventoryResetScroll');

      if (savedScroll !== null) {
        sessionStorage.removeItem('inventoryResetScroll');

        window.addEventListener('load', () => {
          window.scrollTo({
            top: Number(savedScroll),
            behavior: 'instant'
          });
        }, {
          once: true
        });
      }
    })();
  </script>

</x-app-layout>