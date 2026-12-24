@extends('layouts.app')

@section('content')

<div class="isp-warehouses-page">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Warehouse Management</h2>
            <p class="text-muted mb-0">
                Manage warehouse locations and information.
            </p>
        </div>

        @if (auth()->user()->isAdmin())
        <a href="{{ route('warehouses.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-circle me-1"></i>
            Add New Warehouse
        </a>
        @endif
    </div>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>
    </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        {{ session('error') }}

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>
    </div>
    @endif

    {{-- Warehouse Table Card --}}
    <div class="card isp-warehouses-card">

        <div class="card-header bg-white px-4 py-3">
            <div>
                <h5 class="fw-bold mb-1">All Warehouses</h5>
                <p class="text-muted small mb-0">
                    View and manage registered warehouses.
                </p>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table isp-warehouses-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Warehouse Name</th>
                            <th>Location</th>
                            <th>Contact Person</th>
                            <th>Contact Number</th>
                            <th>Remarks</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($warehouses as $warehouse)

                        <tr>

                            {{-- Serial Number --}}
                            <td>
                                <span class="warehouse-sl">
                                    {{ $loop->iteration }}
                                </span>
                            </td>

                            {{-- Warehouse Name --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">

                                    <div class="warehouse-icon">
                                        <i class="bi bi-house-door"></i>
                                    </div>

                                    <span class="fw-semibold">
                                        {{ $warehouse->name }}
                                    </span>

                                </div>
                            </td>

                            {{-- Location --}}
                            <td>
                                <i class="bi bi-geo-alt text-primary me-1"></i>
                                {{ $warehouse->location ?: 'Not provided' }}
                            </td>

                            {{-- Contact Person --}}
                            <td>
                                <i class="bi bi-person text-primary me-1"></i>
                                {{ $warehouse->contact_person ?: 'Not provided' }}
                            </td>

                            {{-- Contact Number --}}
                            <td class="text-nowrap">
                                @if($warehouse->contact_number)
                                <i class="bi bi-telephone text-primary me-1"></i>
                                {{ $warehouse->contact_number }}
                                @else
                                Not provided
                                @endif
                            </td>

                            {{-- Remarks --}}
                            <td>
                                {{ $warehouse->remarks ?: '—' }}
                            </td>

                            {{-- Actions --}}
                            <td class="text-nowrap">
                                <div class="d-flex justify-content-center align-items-center gap-2 flex-nowrap">

                                    {{-- View --}}
                                    <a href="{{ route('warehouses.show', $warehouse->id) }}"
                                        class="btn btn-sm btn-light border">
                                        <i class="bi bi-eye text-primary me-1"></i>
                                        <span class="text-primary fw-semibold">View</span>
                                    </a>

                                    @if (auth()->user()->isAdmin())

                                    {{-- Edit --}}
                                    <a href="{{ route('warehouses.edit', $warehouse->id) }}"
                                        class="btn btn-sm btn-light border">
                                        <i class="bi bi-pencil-square text-warning me-1"></i>
                                        <span class="text-warning fw-semibold">Edit</span>
                                    </a>

                                    {{-- Delete --}}
                                    <form
                                        class="d-inline-flex m-0"
                                        action="{{ route('warehouses.destroy', $warehouse->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this warehouse?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-light border">
                                            <i class="bi bi-trash text-danger me-1"></i>
                                            <span class="text-danger fw-semibold">Delete</span>
                                        </button>

                                    </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                        @empty

                        {{-- Empty State --}}
                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <i class="bi bi-house-door display-5 text-muted"></i>

                                <h6 class="fw-semibold mt-3">
                                    No Warehouses Found
                                </h6>

                                <p class="text-muted small mb-3">
                                    Start by adding your first warehouse.
                                </p>

                                @if (auth()->user()->isAdmin())
                                <a href="{{ route('warehouses.create') }}"
                                    class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Add Warehouse
                                </a>
                                @endif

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