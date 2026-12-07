@extends('layouts.app')

@section('content')

<div class="isp-products-page">

    {{-- Page Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Products</h2>
            <p class="text-muted mb-0">
                Manage your ISP inventory products and device models.
            </p>
        </div>

        @if (auth()->user()->isAdmin())
        <a href="{{ route('products.create') }}"
            class="btn btn-primary px-4 py-2 isp-add-product-btn">
            <i class="bi bi-plus-lg me-2"></i>
            Add New Product
        </a>
        @endif
    </div>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Products Card --}}
    <div class="card border-0 shadow-sm isp-products-card">

        {{-- Card Header --}}
        <div class="card-header bg-white border-0 px-4 pt-4 pb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1">All Products</h5>
                    <p class="text-muted small mb-0">
                        View and manage registered product models.
                    </p>
                </div>

                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                    <i class="bi bi-box-seam me-1"></i>
                    {{ $products->total() }} Products
                </span>
            </div>
        </div>

        {{-- Search and Filters --}}
        <div class="card-body px-4 pt-3 pb-4">

            <form action="{{ route('products.index') }}"
                method="GET"
                id="productSearchForm"
                class="row g-3 align-items-end mb-4 isp-list-search-toolbar">

                {{-- Live Search --}}
                <div class="col-lg-5 col-md-12">
                    <label for="productSearch" class="form-label fw-semibold">
                        Search Products
                    </label>

                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>

                        <input type="text"
                            name="search"
                            id="productSearch"
                            class="form-control border-start-0 ps-0"
                            placeholder="Type brand, model or device type..."
                            value="{{ request('search') }}"
                            autocomplete="off">
                    </div>

                    <small class="text-muted">
                        Live search supports multiple words.
                    </small>
                </div>

                {{-- Brand Filter --}}
                <div class="col-lg-2 col-md-6">
                    <label for="brandFilter" class="form-label fw-semibold">
                        Brand
                    </label>

                    <select name="brand"
                        id="brandFilter"
                        class="form-select">

                        <option value="">All Brands</option>

                        @foreach($brands as $brand)
                        <option value="{{ $brand }}"
                            {{ request('brand') == $brand ? 'selected' : '' }}>
                            {{ $brand }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Device Type Filter --}}
                <div class="col-lg-2 col-md-6">
                    <label for="typeFilter" class="form-label fw-semibold">
                        Device Type
                    </label>

                    <select name="type"
                        id="typeFilter"
                        class="form-select">

                        <option value="">All Types</option>

                        @foreach($types as $type)
                        <option value="{{ $type }}"
                            {{ request('type') == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="col-lg-3 col-md-12 d-flex gap-2">

                    <button type="submit"
                        class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i>
                        Apply
                    </button>

                    <a href="{{ route('products.index') }}"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>

                </div>

            </form>

            {{-- Results Information --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">

                <div class="text-muted small">
                    Showing
                    <strong>{{ $products->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $products->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $products->total() }}</strong>
                    products
                </div>

                @if(request()->filled('search') || request()->filled('brand') || request()->filled('type'))
                <span class="badge bg-light text-primary border">
                    <i class="bi bi-funnel-fill me-1"></i>
                    Filters Applied
                </span>
                @endif

            </div>

            {{-- Products Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0 isp-products-table">

                    <thead class="table-light">
                        <tr>
                            <th class="py-3">SL</th>
                            <th class="py-3">Image</th>
                            <th class="py-3">Brand</th>
                            <th class="py-3">Model Name</th>
                            <th class="py-3">Device Type</th>
                            <th class="py-3 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $index => $product)

                        <tr class="isp-product-row">

                            <td class="text-muted">
                                {{ $products->firstItem() + $index }}
                            </td>

                            <td><img src="{{ $product->image_url }}" alt="{{ $product->model_name }}" class="device-table-image"></td>

                            <td class="fw-semibold">
                                {{ $product->brand }}
                            </td>

                            <td>
                                <span class="isp-model-name">
                                    {{ $product->model_name }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border px-3 py-2">
                                    {{ $product->type }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2 isp-product-actions">

                                    {{-- View --}}
                                    <a href="{{ route('products.show', $product->id) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="View Product">
                                        <i class="bi bi-eye"></i>
                                        <span class="d-none d-md-inline">View</span>
                                    </a>

                                    @if (auth()->user()->isAdmin())
                                    {{-- Edit --}}
                                    <a href="{{ route('products.edit', $product->id) }}"
                                        class="btn btn-sm btn-outline-warning"
                                        title="Edit Product">
                                        <i class="bi bi-pencil-square"></i>
                                        <span class="d-none d-md-inline">Edit</span>
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('products.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this product?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete Product">
                                            <i class="bi bi-trash"></i>
                                            <span class="d-none d-md-inline">Delete</span>
                                        </button>

                                    </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center py-5">

                                <i class="bi bi-search text-muted fs-1"></i>

                                <h6 class="fw-bold mt-3">
                                    No Products Found
                                </h6>

                                <p class="text-muted mb-3">
                                    Try changing your search or filter criteria.
                                </p>

                                <a href="{{ route('products.index') }}"
                                    class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                                    Clear Filters
                                </a>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($products->hasPages())

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 isp-list-pagination-footer">

                <div class="text-muted small">
                    Page {{ $products->currentPage() }}
                    of {{ $products->lastPage() }}
                </div>

                <div class="isp-list-pagination-nav">
                    {{ $products->links() }}
                </div>

            </div>

            @endif

        </div>
    </div>

</div>

{{-- Live Search Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const searchInput = document.getElementById('productSearch');
        const searchForm = document.getElementById('productSearchForm');
        const brandFilter = document.getElementById('brandFilter');
        const typeFilter = document.getElementById('typeFilter');

        let searchTimeout;

        if (searchInput && searchForm) {

            searchInput.addEventListener('input', function() {

                clearTimeout(searchTimeout);

                searchTimeout = setTimeout(function() {
                    searchForm.submit();
                }, 350);

            });

        }

        // Apply filters immediately when changed.
        if (brandFilter && searchForm) {
            brandFilter.addEventListener('change', function() {
                searchForm.submit();
            });
        }

        if (typeFilter && searchForm) {
            typeFilter.addEventListener('change', function() {
                searchForm.submit();
            });
        }

    });
</script>

@endsection
