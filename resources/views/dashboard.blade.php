@extends('layouts.app')

@section('content')

@php
    $dashboardStats = [
        ['label' => 'Total Devices', 'value' => $totalDevicesCount, 'caption' => 'All recorded devices', 'icon' => 'bi-hdd-stack', 'tone' => 'dashboard-tone-navy'],
        ['label' => 'In Stock', 'value' => $inStockCount, 'caption' => 'Available for assignment', 'icon' => 'bi-box-seam', 'tone' => 'dashboard-tone-blue'],
        ['label' => 'In Use', 'value' => $inUseCount, 'caption' => 'Currently assigned', 'icon' => 'bi-router', 'tone' => 'dashboard-tone-cyan'],
        ['label' => 'Faulty Devices', 'value' => $faultyCount, 'caption' => 'Recorded as faulty', 'icon' => 'bi-exclamation-triangle', 'tone' => 'dashboard-tone-red'],
        ['label' => 'Written Off', 'value' => $writtenOffCount, 'caption' => 'Resolved through write-off', 'icon' => 'bi-archive', 'tone' => 'dashboard-tone-slate'],
        ['label' => 'Wasted', 'value' => $wastedCount, 'caption' => 'Recorded as wastage', 'icon' => 'bi-trash3', 'tone' => 'dashboard-tone-slate'],
    ];
    $statusChartLabels = ['In Stock', 'In Use', 'Faulty', 'Written Off', 'Wasted'];
    $statusChartValues = [$inStockCount, $inUseCount, $faultyCount, $writtenOffCount, $wastedCount];
    $productChartLabels = $stockByProduct
        ->map(fn ($product) => trim(($product['brand'] ?? '') . ' · ' . ($product['model_name'] ?? '')))
        ->values();
    $productChartValues = $stockByProduct->pluck('stock_count')->values();
    $warehouseChartLabels = $stockByWarehouse->pluck('name')->values();
    $warehouseChartValues = $stockByWarehouse->pluck('stock_count')->map(fn ($count) => (int) $count)->values();
    $monthlyTrendLabels = $monthlyUsageTrend->pluck('month')->values();
    $monthlyIssuedValues = $monthlyUsageTrend->pluck('issued')->values();
    $monthlyReturnedValues = $monthlyUsageTrend->pluck('returned')->values();
@endphp

<div class="isp-dashboard-page" id="dashboardCharts"
     data-dashboard-charts
     data-status-labels="{{ json_encode($statusChartLabels) }}"
     data-status-values="{{ json_encode($statusChartValues) }}"
     data-product-labels="{{ json_encode($productChartLabels) }}"
     data-product-values="{{ json_encode($productChartValues) }}"
     data-warehouse-labels="{{ json_encode($warehouseChartLabels) }}"
     data-warehouse-values="{{ json_encode($warehouseChartValues) }}"
     data-monthly-labels="{{ json_encode($monthlyTrendLabels) }}"
     data-monthly-issued="{{ json_encode($monthlyIssuedValues) }}"
     data-monthly-returned="{{ json_encode($monthlyReturnedValues) }}">

    <div class="dashboard-page-heading">
        <div>
            <span class="dashboard-eyebrow">INVENTORY OVERVIEW</span>
            <h1>Dashboard</h1>
            <p>Monitor device availability and inventory activity.</p>
        </div>
        <div class="dashboard-heading-date">
            <i class="bi bi-calendar3"></i>
            {{ now()->format('d M Y') }}
        </div>
    </div>

    {{-- Live device totals from the existing dashboard query. --}}
    <section class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 row-cols-xxl-4 g-3 mb-4" aria-label="Device totals">
        @foreach($dashboardStats as $stat)
            @php
                $detailKey = match ($stat['label']) {
                    'Total Devices' => 'all',
                    'In Stock' => 'in_stock',
                    'In Use' => 'in_use',
                    'Faulty Devices' => 'faulty',
                    'Written Off' => 'written_off',
                    'Wasted' => 'wasted',
                    default => null,
                };
                $statUrl = $detailKey
                    ? route('dashboard', ['details' => $detailKey]) . '#dashboard-device-details'
                    : null;
            @endphp
            <div class="col">
                <a href="{{ $statUrl }}" class="dashboard-stat-link text-decoration-none">
                    <article class="card dashboard-stat-card h-100">
                        <div class="card-body">
                            <div class="dashboard-stat-topline">
                                <span>{{ $stat['label'] }}</span>
                                <span class="dashboard-stat-icon {{ $stat['tone'] }}" aria-hidden="true">
                                    <i class="bi {{ $stat['icon'] }}"></i>
                                </span>
                            </div>
                            <div class="dashboard-stat-number">{{ number_format($stat['value']) }}</div>
                            <div class="dashboard-stat-caption">{{ $stat['caption'] }}</div>
                        </div>
                    </article>
                </a>
            </div>
        @endforeach
    </section>

    {{-- Selected device details --}}
    @if($selectedStatus)
        <section class="card dashboard-stock-card mb-4" id="dashboard-device-details"
                 aria-labelledby="dashboard-device-details-title">
            <div class="card-body">
                <div class="dashboard-section-heading mb-3">
                    <div>
                        <h2 id="dashboard-device-details-title">{{ $selectedStatusLabel }} Details</h2>
                        <p>Device quantities by model and individual device information.</p>
                    </div>
                    <span class="dashboard-stock-badge">{{ number_format($selectedDevices->count()) }} Devices</span>
                </div>
                <h3 class="h6 fw-semibold mb-3">Model-wise Quantity</h3>
                <div class="table-responsive mb-4">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Brand</th>
                                <th>Model</th>
                                <th>Device Type</th>
                                <th class="text-end">Old Quantity</th>
                                <th class="text-end">New Quantity</th>
                                <th class="text-end">Total Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($selectedModelSummary as $model)
                                <tr>
                                    <td>{{ $model['brand'] }}</td>
                                    <td>{{ $model['model_name'] }}</td>
                                    <td>{{ $model['type'] }}</td>
                                    <td class="text-end">{{ number_format($model['old_quantity']) }}</td>
                                    <td class="text-end">{{ number_format($model['new_quantity']) }}</td>
                                    <td class="text-end fw-semibold">{{ number_format($model['quantity']) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">No devices found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <h3 class="h6 fw-semibold mb-3">Device Details</h3>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Brand / Model</th>
                                <th>Device Type</th>
                                <th>Serial Number</th>
                                <th>MAC Address</th>
                                <th>Condition</th>
                                <th>Status</th>
                                <th>Warehouse</th>
                                <th>Organization</th>
                                <th>Receiver</th>
                                <th>Issue Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($selectedDevices as $device)
                                @php
                                    $activeUsage = $device->usageInfos->first();
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $device->product?->brand ?? '—' }} / {{ $device->product?->model_name ?? '—' }}</td>
                                    <td>{{ $device->product?->type ?? '—' }}</td>
                                    <td>{{ $device->serial_number ?? '—' }}</td>
                                    <td>{{ $device->mac_address ?? '—' }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $device->condition ?? '—')) }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $device->status)) }}</td>
                                    <td>{{ $device->warehouse?->name ?? '—' }}</td>
                                    <td>{{ $activeUsage?->organization?->name ?? '—' }}</td>
                                    <td>
                                        @if($activeUsage)
                                            {{ $activeUsage->received_by ?? '—' }}
                                            @if($activeUsage->received_by_designation)
                                                <small class="d-block text-muted">{{ $activeUsage->received_by_designation }}</small>
                                            @endif
                                            @if($activeUsage->received_by_contact)
                                                <small class="d-block text-muted">{{ $activeUsage->received_by_contact }}</small>
                                            @endif
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $activeUsage?->issue_date?->format('d M Y') ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-3">No devices found for this category.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endif

    {{-- Quick links use existing authenticated routes only. --}}
    <section class="card dashboard-quick-actions mb-4" aria-labelledby="dashboard-actions-title">
        <div class="card-body">
            <div class="dashboard-section-heading">
                <div>
                    <h2 id="dashboard-actions-title">Quick Actions</h2>
                    <p>Open a common inventory task.</p>
                </div>
                <i class="bi bi-lightning-charge" aria-hidden="true"></i>
            </div>
            <div class="dashboard-action-list">
                <a href="{{ route('stock-receipts.create') }}" class="dashboard-action-link">
                    <i class="bi bi-box-arrow-in-down"></i><span>Receive Stock</span><i class="bi bi-arrow-up-right"></i>
                </a>
                <a href="{{ route('usage-infos.create') }}" class="dashboard-action-link">
                    <i class="bi bi-router"></i><span>Issue Device</span><i class="bi bi-arrow-up-right"></i>
                </a>
                <a href="{{ route('usage-infos.index') }}" class="dashboard-action-link">
                    <i class="bi bi-arrow-return-left"></i><span>Manage Returns</span><i class="bi bi-arrow-up-right"></i>
                </a>
                <a href="{{ route('warehouse-transfers.create') }}" class="dashboard-action-link">
                    <i class="bi bi-arrow-left-right"></i><span>Transfer Device</span><i class="bi bi-arrow-up-right"></i>
                </a>
                <a href="{{ route('reports.available-stock') }}" class="dashboard-action-link">
                    <i class="bi bi-clipboard-data"></i><span>Available Stock Report</span><i class="bi bi-arrow-up-right"></i>
                </a>
                <a href="{{ route('reports.usage') }}" class="dashboard-action-link">
                    <i class="bi bi-file-earmark-bar-graph"></i><span>Usage Report</span><i class="bi bi-arrow-up-right"></i>
                </a>
                <a href="{{ route('faulty-devices.create') }}" class="dashboard-action-link">
                    <i class="bi bi-exclamation-triangle"></i><span>Report Fault</span><i class="bi bi-arrow-up-right"></i>
                </a>
                <a href="{{ route('stock-adjustments.create') }}" class="dashboard-action-link">
                    <i class="bi bi-sliders"></i><span>Request Adjustment</span><i class="bi bi-arrow-up-right"></i>
                </a>
                @if (auth()->user()->isAdmin())
                <a href="{{ route('wastages.create') }}" class="dashboard-action-link">
                    <i class="bi bi-trash3"></i><span>Record Wastage</span><i class="bi bi-arrow-up-right"></i>
                </a>
                @endif
            </div>
        </div>
    </section>

    <section class="row g-3 mb-4" aria-label="Recent activity and pending approvals">
        <div class="col-12 col-xxl-7">
            <article class="card dashboard-analytics-card h-100">
                <div class="card-header dashboard-card-header">
                    <div>
                        <h2>Recent Activity</h2>
                        <p>Latest recorded inventory events.</p>
                    </div>
                    <span class="dashboard-stock-badge"><i class="bi bi-clock-history me-1"></i>Live Records</span>
                </div>
                <div class="table-responsive dashboard-activity-table-wrap">
                    <table class="table align-middle mb-0 dashboard-activity-table">
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Activity</th>
                                <th scope="col">Device</th>
                                <th scope="col">Details</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentActivities as $activity)
                                <tr>
                                    <td class="text-nowrap">{{ $activity['date']->format('d M Y') }}</td>
                                    <td class="fw-semibold">{{ $activity['activity'] }}</td>
                                    <td>
                                        <span class="dashboard-activity-device">{{ $activity['device'] }}</span>
                                        <small class="d-block text-muted">{{ $activity['identifier'] }}</small>
                                    </td>
                                    <td>{{ $activity['details'] }}</td>
                                    <td><span class="dashboard-status-pill dashboard-status-{{ $activity['tone'] }}">{{ $activity['status'] }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="dashboard-table-empty">
                                            <i class="bi bi-clock-history"></i>
                                            <strong>No activity recorded</strong>
                                            <span>New receipts, assignments, and inventory actions will appear here.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        </div>

        <div class="col-12 col-xxl-5">
            <article class="card dashboard-analytics-card h-100">
                <div class="card-header dashboard-card-header">
                    <div>
                        <h2>Pending Approvals</h2>
                        <p>Requests awaiting an administrator decision.</p>
                    </div>
                    <span class="dashboard-card-icon"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <div class="card-body dashboard-approval-body">
                    <section class="dashboard-approval-group" aria-labelledby="pending-transfers-title">
                        <div class="dashboard-approval-heading">
                            <h3 id="pending-transfers-title">Warehouse Transfers</h3>
                            <span class="dashboard-approval-count">{{ number_format($pendingWarehouseTransfersCount) }}</span>
                        </div>
                        @forelse($pendingWarehouseTransfers as $transfer)
                            <div class="dashboard-pending-row">
                                <div>
                                    <strong>{{ $transfer->device?->product?->model_name ?? 'Device' }}</strong>
                                    <small>{{ $transfer->device?->serial_number ?? 'Identifier unavailable' }}</small>
                                    <small>{{ $transfer->fromWarehouse?->name ?? 'Unknown' }} to {{ $transfer->toWarehouse?->name ?? 'Unknown' }}</small>
                                </div>
                                <span class="dashboard-status-pill dashboard-status-warning">Pending</span>
                            </div>
                        @empty
                            <p class="dashboard-approval-empty">No pending transfer requests.</p>
                        @endforelse
                        <a href="{{ route('warehouse-transfers.index') }}" class="dashboard-approval-link">View transfer requests <i class="bi bi-arrow-right"></i></a>
                    </section>

                    <section class="dashboard-approval-group" aria-labelledby="pending-adjustments-title">
                        <div class="dashboard-approval-heading">
                            <h3 id="pending-adjustments-title">Stock Adjustments</h3>
                            <span class="dashboard-approval-count">{{ number_format($pendingStockAdjustmentsCount) }}</span>
                        </div>
                        @forelse($pendingStockAdjustments as $adjustment)
                            <div class="dashboard-pending-row">
                                <div>
                                    <strong>{{ ucfirst($adjustment->adjustment_type) }} · {{ $adjustment->product?->model_name ?? $adjustment->device?->product?->model_name ?? 'Inventory item' }}</strong>
                                    <small>{{ $adjustment->serial_number ?? $adjustment->device?->serial_number ?? 'Identifier pending approval' }}</small>
                                    <small>{{ $adjustment->reason }}</small>
                                </div>
                                <span class="dashboard-status-pill dashboard-status-warning">Pending</span>
                            </div>
                        @empty
                            <p class="dashboard-approval-empty">No pending stock adjustments.</p>
                        @endforelse
                        <a href="{{ route('stock-adjustments.index') }}" class="dashboard-approval-link">View adjustment requests <i class="bi bi-arrow-right"></i></a>
                    </section>
                </div>
            </article>
        </div>
    </section>

    {{-- Charts render only when their real source collections contain data. --}}
    <section class="row g-3 mb-4" aria-label="Inventory analytics">
        <div class="col-12 col-xl-4">
            <article class="card dashboard-analytics-card h-100">
                <div class="card-body">
                    <div class="dashboard-section-heading">
                        <div>
                            <h2>Device Status</h2>
                            <p>Distribution across recorded device states.</p>
                        </div>
                        <span class="dashboard-card-icon"><i class="bi bi-pie-chart"></i></span>
                    </div>
                    @if($totalDevicesCount > 0)
                        <div class="dashboard-doughnut-wrap">
                            <canvas id="dashboardStatusChart" role="img" aria-label="Doughnut chart showing the distribution of device statuses"></canvas>
                        </div>
                    @else
                        <div class="dashboard-chart-empty">
                            <i class="bi bi-pie-chart"></i>
                            <strong>No device records to chart</strong>
                            <span>Status analytics will appear when devices are recorded.</span>
                        </div>
                    @endif
                </div>
            </article>
        </div>

        <div class="col-12 col-xl-8">
            <article class="card dashboard-analytics-card h-100">
                <div class="card-body">
                    <div class="dashboard-section-heading">
                        <div>
                            <h2>Available Stock by Product</h2>
                            <p>In-stock device counts grouped by product.</p>
                        </div>
                        <span class="dashboard-card-icon"><i class="bi bi-bar-chart-line"></i></span>
                    </div>
                    @if($stockByProduct->isNotEmpty())
                        <div class="dashboard-product-chart-scroll dashboard-product-chart-frame">
                            <div class="dashboard-product-chart-inner" style="height: {{ max(180, $stockByProduct->count() * 42 + 20) }}px">
                                <canvas id="dashboardProductChart" role="img" aria-label="Horizontal bar chart showing in-stock devices by product"></canvas>
                            </div>
                        </div>
                    @else
                        <div class="dashboard-chart-empty">
                            <i class="bi bi-box-seam"></i>
                            <strong>No available product stock</strong>
                            <span>Product stock analytics will appear when devices are in stock.</span>
                        </div>
                    @endif
                </div>
            </article>
        </div>
    </section>

    {{-- New real-data warehouse and monthly usage analytics. --}}
    <section class="row g-3 mb-4" aria-label="Warehouse and usage trends">
        <div class="col-12 col-xl-6">
            <article class="card dashboard-analytics-card h-100">
                <div class="card-body">
                    <div class="dashboard-section-heading">
                        <div>
                            <h2>Available Stock by Warehouse</h2>
                            <p>In-stock devices currently assigned to each warehouse.</p>
                        </div>
                        <span class="dashboard-card-icon"><i class="bi bi-building"></i></span>
                    </div>
                    @if($stockByWarehouse->isNotEmpty() && $stockByWarehouse->sum('stock_count') > 0)
                        <div class="dashboard-warehouse-chart-scroll">
                            <div class="dashboard-warehouse-chart-inner" style="width: {{ max(360, $stockByWarehouse->count() * 90) }}px">
                                <canvas id="dashboardWarehouseChart" role="img" aria-label="Bar chart comparing in-stock device counts across warehouses"></canvas>
                            </div>
                        </div>
                    @else
                        <div class="dashboard-chart-empty">
                            <i class="bi bi-building"></i>
                            <strong>No warehouse stock to compare</strong>
                            <span>There are no in-stock devices assigned to warehouses.</span>
                        </div>
                    @endif
                </div>
            </article>
        </div>

        <div class="col-12 col-xl-6">
            <article class="card dashboard-analytics-card h-100">
                <div class="card-body">
                    <div class="dashboard-section-heading">
                        <div>
                            <h2>Monthly Device Issue &amp; Return Trend</h2>
                            <p>Monthly counts using recorded issue and return dates.</p>
                        </div>
                        <span class="dashboard-card-icon"><i class="bi bi-graph-up"></i></span>
                    </div>
                    @if($monthlyUsageTrend->isNotEmpty())
                        <div class="dashboard-monthly-chart-wrap">
                            <canvas id="dashboardMonthlyTrendChart" role="img" aria-label="Line chart comparing monthly device issues and returns"></canvas>
                        </div>
                    @else
                        <div class="dashboard-chart-empty">
                            <i class="bi bi-graph-up"></i>
                            <strong>No dated usage records available</strong>
                            <span>Monthly issue and return trends will appear when usage records are recorded.</span>
                        </div>
                    @endif
                </div>
            </article>
        </div>
    </section>

    {{-- Keep the existing detailed product inventory table. --}}
    <section class="card dashboard-stock-card" aria-labelledby="dashboard-stock-title">
        <div class="card-header dashboard-card-header">
            <div>
                <h2 id="dashboard-stock-title">Product Stock Details</h2>
                <p>Current in-stock devices grouped by product.</p>
            </div>
            <span class="dashboard-stock-badge"><i class="bi bi-box-seam me-1"></i>Stock Summary</span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0 dashboard-stock-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Brand</th>
                        <th scope="col">Model Name</th>
                        <th scope="col">Device Type</th>
                        <th scope="col" class="text-end">Available Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockByProduct as $index => $product)
                        <tr>
                            <td><span class="dashboard-sl">{{ $index + 1 }}</span></td>
                            <td><span class="fw-semibold dashboard-product-brand">{{ $product['brand'] }}</span></td>
                            <td><span class="dashboard-product-model">{{ $product['model_name'] }}</span></td>
                            <td><span class="dashboard-type-badge">{{ $product['type'] }}</span></td>
                            <td class="text-end"><span class="dashboard-quantity-badge">{{ $product['stock_count'] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="dashboard-table-empty">
                                    <i class="bi bi-box-seam"></i>
                                    <strong>No available stock</strong>
                                    <span>There are currently no devices available in stock.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

@endsection
