
@extends('layouts.app')

@section('content')

<div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Product Details</h2>
            <p class="text-muted mb-0">View registered product information</p>
        </div>

        <div class="d-flex gap-2 mt-3 mt-md-0">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if (auth()->user()->isAdmin())
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-1"></i> Edit Product
            </a>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-box-seam me-2 text-primary"></i>
                Product Information
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-12"><img src="{{ $product->image_url }}" alt="{{ $product->model_name }}" class="device-detail-image"></div>

                <div class="col-md-6">
                    <label class="text-muted small mb-2">Product Model Name</label>
                    <h5 class="fw-semibold">{{ $product->model_name }}</h5>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small mb-2">Brand</label>
                    <h5 class="fw-semibold">{{ $product->brand }}</h5>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small mb-2">Product Type</label>
                    <h5 class="fw-semibold">{{ $product->type }}</h5>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small mb-2">Product ID</label>
                    <h5 class="fw-semibold">#{{ $product->id }}</h5>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
