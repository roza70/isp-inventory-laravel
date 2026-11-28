
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Product</h3>
            <p class="text-muted mb-0">
                Update the product information in your inventory.
            </p>
        </div>

        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Back to Products
        </a>
    </div>

    {{-- Edit Product Form --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 px-4 pt-4">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-pencil-square text-primary me-2"></i>
                Product Information
            </h5>

            <p class="text-muted small mb-0">
                Update the details for {{ $product->model_name }}.
            </p>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('products.update', $product->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- Model Name --}}
                    <div class="col-md-6">

                        <label for="model_name" class="form-label fw-semibold">
                            Product Model Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control @error('model_name') is-invalid @enderror"
                            id="model_name"
                            name="model_name"
                            value="{{ old('model_name', $product->model_name) }}"
                            placeholder="e.g. DIR-825"
                            maxlength="255"
                            required>

                        @error('model_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Brand --}}
                    <div class="col-md-6">

                        <label for="brand" class="form-label fw-semibold">
                            Brand <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control @error('brand') is-invalid @enderror"
                            id="brand"
                            name="brand"
                            value="{{ old('brand', $product->brand) }}"
                            placeholder="e.g. TP-Link"
                            maxlength="255"
                            required>

                        @error('brand')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Product Type --}}
                    <div class="col-md-6">

                        <label for="type" class="form-label fw-semibold">
                            Product Type <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control @error('type') is-invalid @enderror"
                            id="type"
                            name="type"
                            value="{{ old('type', $product->type) }}"
                            placeholder="e.g. Router, ONU, Network Switch"
                            maxlength="255"
                            required>

                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

                <hr class="my-4">

                {{-- Form Actions --}}
                <div class="d-flex flex-wrap justify-content-end gap-2">

                    <a href="{{ route('products.index') }}"
                       class="btn btn-light border px-4">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-2"></i>
                        Update Product
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
