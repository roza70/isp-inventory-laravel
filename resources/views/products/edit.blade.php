@extends('layouts.app')
@section('content')
<div class="product-form-page">
    {{-- Page Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit Product</h2>
            <p class="text-muted mb-0">
                Update the product information in your inventory.
            </p>
        </div>
        <a href="{{ route('products.index') }}"
           class="btn btn-outline-secondary px-3">
            <i class="bi bi-arrow-left me-2"></i>
            Back to Products
        </a>
    </div>
    {{-- Product Form Card --}}
    <div class="card border-0 shadow-sm product-form-card">
        <div class="card-header bg-white border-0 px-4 pt-4 pb-3">
            <div class="d-flex align-items-center gap-3">
                <div class="product-form-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Product Information</h5>
                    <p class="text-muted small mb-0">
                        Update the details for {{ $product->model_name }}.
                    </p>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            {{-- Validation Summary --}}
            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <div class="fw-semibold mb-2">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Please correct the following errors:
                    </div>
                    <ul class="mb-0 ps-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <x-image-upload :current-url="$product->image_url" :removable="(bool) $product->image_path" />
                    {{-- Model Name --}}
                    <div class="col-md-6">
                        <label for="model_name" class="form-label fw-semibold">
                            Product Model Name <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control form-control-lg @error('model_name') is-invalid @enderror"
                            id="model_name"
                            name="model_name"
                            value="{{ old('model_name', $product->model_name) }}"
                            placeholder="e.g. DIR-825"
                            maxlength="255"
                            required>
                        @error('model_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Enter the exact model name printed on the device.
                        </small>
                    </div>
                    {{-- Brand --}}
                    <div class="col-md-6">
                        <label for="brand" class="form-label fw-semibold">
                            Brand <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control form-control-lg @error('brand') is-invalid @enderror"
                            id="brand"
                            name="brand"
                            value="{{ old('brand', $product->brand) }}"
                            placeholder="e.g. TP-Link"
                            maxlength="255"
                            required>
                        @error('brand')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Specify the manufacturer or brand.
                        </small>
                    </div>
                    {{-- Product Type --}}
                    <div class="col-md-6">
                        <label for="type" class="form-label fw-semibold">
                            Product Type <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control form-control-lg @error('type') is-invalid @enderror"
                            id="type"
                            name="type"
                            value="{{ old('type', $product->type) }}"
                            placeholder="e.g. Router, ONU, Network Switch"
                            maxlength="255"
                            required>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Specify the category of this product.
                        </small>
                    </div>
                </div>
                <hr class="my-4">
                {{-- Form Actions --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <small class="text-muted">
                        <span class="text-danger">*</span>
                        Required fields
                    </small>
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
                </div>
            </form>
        </div>
    </div>
</div>
<style>
    .product-form-card {
        border-radius: 14px;
        overflow: hidden;
    }
    .product-form-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eaf1ff;
        color: #2563eb;
        font-size: 21px;
    }
    .product-form-page .form-label {
        color: #344766;
        font-size: 14px;
        margin-bottom: 8px;
    }
    .product-form-page .form-control {
        border-color: #dce3ed;
        border-radius: 8px;
        font-size: 14px;
    }
    .product-form-page .form-control-lg {
        min-height: 46px;
        padding: 10px 13px;
    }
    .product-form-page .form-control:focus {
        border-color: #86aefb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.10);
    }
    .product-form-page small.text-muted {
        display: inline-block;
        margin-top: 7px;
        font-size: 12px;
    }
    @media (max-width: 767px) {
        .product-form-card .card-body {
            padding: 20px !important;
        }
    }
</style>
@endsection
