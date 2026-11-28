
@extends('layouts.app')

@section('content')

<div class="container-fluid isp-dashboard-page">

    {{-- Dashboard Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">Dashboard</h3>
            <p class="text-muted mb-0">
                Welcome to ISP Inventory Management System
            </p>
        </div>

        <span class="dashboard-overview-badge">
            <i class="bi bi-grid-1x2-fill me-2"></i>
            Inventory Overview
        </span>

    </div>

    {{-- Summary Cards --}}
    <div class="row g-4 mb-4">

        {{-- Total Devices --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card dashboard-stat-card h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="dashboard-stat-label mb-2">
                                Total Devices
                            </p>

                            <h2 class="dashboard-stat-number mb-0">
                                {{ number_format($totalDevicesCount) }}
                            </h2>

                            <small class="dashboard-stat-caption">
                                Registered devices
                            </small>
                        </div>

                        <div class="dashboard-stat-icon icon-blue">
                            <i class="bi bi-hdd-stack"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{-- Available Stock --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card dashboard-stat-card h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="dashboard-stat-label mb-2">
                                Available Stock
                            </p>

                            <h2 class="dashboard-stat-number text-success mb-0">
                                {{ number_format($inStockCount) }}
                            </h2>

                            <small class="dashboard-stat-caption">
                                Ready for assignment
                            </small>
                        </div>

                        <div class="dashboard-stat-icon icon-green">
                            <i class="bi bi-box-seam"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{-- Devices In Use --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card dashboard-stat-card h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="dashboard-stat-label mb-2">
                                Devices In Use
                            </p>

                            <h2 class="dashboard-stat-number text-info mb-0">
                                {{ number_format($inUseCount) }}
                            </h2>

                            <small class="dashboard-stat-caption">
                                Currently assigned
                            </small>
                        </div>

                        <div class="dashboard-stat-icon icon-cyan">
                            <i class="bi bi-router"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{-- Faulty Devices --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card dashboard-stat-card h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="dashboard-stat-label mb-2">
                                Faulty Devices
                            </p>

                            <h2 class="dashboard-stat-number text-danger mb-0">
                                {{ number_format($faultyCount) }}
                            </h2>

                            <small class="dashboard-stat-caption">
                                Require attention
                            </small>
                        </div>

                        <div class="dashboard-stat-icon icon-red">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- Product Stock Summary --}}
    <div class="card dashboard-stock-card">

        {{-- Card Header --}}
        <div class="card-header bg-white border-0 px-4 pt-4 pb-3">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>
                    <h5 class="fw-bold mb-1">
                        Available Stock by Product
                    </h5>

                    <p class="text-muted small mb-0">
                        Current available devices grouped by product
                    </p>
                </div>

                <span class="dashboard-stock-badge">
                    <i class="bi bi-box-seam me-1"></i>
                    Stock Summary
                </span>

            </div>

        </div>

        <div class="card-body px-4 pt-2 pb-4">

            <div class="table-responsive">

                <table class="table align-middle mb-0 dashboard-stock-table">

                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Brand</th>
                            <th>Model Name</th>
                            <th>Device Type</th>
                            <th class="text-end">Available Quantity</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($stockByProduct as $index => $product)

                            <tr>

                                <td>
                                    <span class="dashboard-sl">
                                        {{ $index + 1 }}
                                    </span>
                                </td>

                                <td>
                                    <span class="fw-semibold dashboard-product-brand">
                                        {{ $product['brand'] }}
                                    </span>
                                </td>

                                <td>
                                    <span class="dashboard-product-model">
                                        {{ $product['model_name'] }}
                                    </span>
                                </td>

                                <td>
                                    <span class="dashboard-type-badge">
                                        {{ $product['type'] }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    <span class="dashboard-quantity-badge">
                                        {{ $product['stock_count'] }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-5">

                                    <div class="dashboard-empty-icon">
                                        <i class="bi bi-box-seam"></i>
                                    </div>

                                    <h6 class="fw-bold mt-3">
                                        No Available Stock
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        There are currently no available devices in stock.
                                    </p>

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
