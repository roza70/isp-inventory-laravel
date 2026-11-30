
@extends('layouts.app')

@section('content')

<div class="isp-organizations-page">

    {{-- Page Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Organizations</h2>
            <p class="text-muted mb-0">
                Manage your ISP branches and organizational information.
            </p>
        </div>

        @if (auth()->user()->isAdmin())
        <a href="{{ route('organizations.create') }}"
           class="btn btn-primary px-4 py-2">
            <i class="bi bi-plus-lg me-2"></i>
            Add Organization
        </a>
        @endif
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Organizations Card --}}
    <div class="card border-0 shadow-sm organization-main-card">

        {{-- Card Header --}}
        <div class="card-header bg-white border-0 px-4 pt-4 pb-3">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>
                    <h5 class="fw-bold mb-1">All Organizations</h5>
                    <p class="text-muted small mb-0">
                        View and manage registered organizations.
                    </p>
                </div>

                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                    <i class="bi bi-building me-1"></i>
                    {{ $organizations->total() }} Organizations
                </span>

            </div>

        </div>

        <div class="card-body px-4 pt-3 pb-4">

            {{-- Search --}}
            <form action="{{ route('organizations.index') }}"
                  method="GET"
                  id="organizationSearchForm"
                  class="row g-3 align-items-end mb-4 isp-list-search-toolbar">

                <div class="col-lg-7 col-md-9">

                    <label for="organizationSearch"
                           class="form-label fw-semibold">
                        Search Organizations
                    </label>

                    <div class="input-group organization-search-input">

                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>

                        <input type="text"
                               name="search"
                               id="organizationSearch"
                               class="form-control border-start-0 ps-0"
                               placeholder="Search name, address or phone..."
                               value="{{ request('search') }}"
                               autocomplete="off">

                    </div>

                    <small class="text-muted">
                        <i class="bi bi-lightning-charge me-1"></i>
                        Live search supports multiple words.
                    </small>

                </div>

                <div class="col-lg-2 col-md-3">

                    <button type="submit"
                            class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                </div>

                <div class="col-lg-3 col-md-12">

                    <a href="{{ route('organizations.index') }}"
                       class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset Search
                    </a>

                </div>

            </form>

            {{-- Results Information --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">

                <div class="text-muted small">
                    Showing
                    <strong>{{ $organizations->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $organizations->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $organizations->total() }}</strong>
                    organizations
                </div>

                @if(request()->filled('search'))
                    <span class="badge bg-light text-primary border px-3 py-2">
                        <i class="bi bi-funnel-fill me-1"></i>
                        Search Applied
                    </span>
                @endif

            </div>

            {{-- Organizations Table --}}
            <div class="table-responsive organization-table-wrapper">

                <table class="table align-middle mb-0 organization-table">

                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Organization Name</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Remarks</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($organizations as $index => $organization)

                            <tr>

                                {{-- Serial Number --}}
                                <td>
                                    <span class="organization-sl">
                                        {{ $organizations->firstItem() + $index }}
                                    </span>
                                </td>

                                {{-- Organization Name --}}
                                <td>
                                    <div class="d-flex align-items-center gap-2">

                                        <div class="organization-icon">
                                            <i class="bi bi-building"></i>
                                        </div>

                                        <span class="organization-name">
                                            {{ $organization->name }}
                                        </span>

                                    </div>
                                </td>

                                {{-- Address --}}
                                <td>
                                    <span class="organization-address">
                                        <i class="bi bi-geo-alt text-primary me-1"></i>
                                        {{ $organization->address ?: 'Not provided' }}
                                    </span>
                                </td>

                                {{-- Phone --}}
                                <td>
                                    <span class="organization-phone">
                                        <i class="bi bi-telephone text-muted me-1"></i>
                                        {{ $organization->phone ?: 'Not provided' }}
                                    </span>
                                </td>

                                {{-- Remarks --}}
                                <td>
                                    <span class="organization-remarks">
                                        {{ $organization->remarks ?: '—' }}
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex justify-content-center gap-2 organization-actions">

                                        {{-- View --}}
                                        <a href="{{ route('organizations.show', $organization->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="View Organization">

                                            <i class="bi bi-eye"></i>
                                            <span class="d-none d-md-inline">View</span>

                                        </a>

                                        @if (auth()->user()->isAdmin())
                                        {{-- Edit --}}
                                        <a href="{{ route('organizations.edit', $organization->id) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Edit Organization">

                                            <i class="bi bi-pencil-square"></i>
                                            <span class="d-none d-md-inline">Edit</span>

                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('organizations.destroy', $organization->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this organization?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete Organization">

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

                                    <div class="organization-empty-icon">
                                        <i class="bi bi-building"></i>
                                    </div>

                                    <h6 class="fw-bold mt-3">
                                        No Organizations Found
                                    </h6>

                                    <p class="text-muted mb-3">
                                        Try another search or add a new organization.
                                    </p>

                                    @if (auth()->user()->isAdmin())
                                    <a href="{{ route('organizations.create') }}"
                                       class="btn btn-primary btn-sm">

                                        <i class="bi bi-plus-lg me-1"></i>
                                        Add Organization

                                    </a>
                                    @endif

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($organizations->hasPages())

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 isp-list-pagination-footer">

                    <div class="text-muted small">
                        Page {{ $organizations->currentPage() }}
                        of {{ $organizations->lastPage() }}
                    </div>

                    <div class="isp-list-pagination-nav">
                        {{ $organizations->links() }}
                    </div>

                </div>

            @endif

        </div>

    </div>

</div>

{{-- Organization Page Styling --}}
<style>

    .organization-main-card {
        border-radius: 14px;
        overflow: hidden;
    }

    .organization-search-input .form-control,
    .organization-search-input .input-group-text {
        min-height: 44px;
    }

    .organization-table-wrapper {
        border-radius: 10px;
    }

    .organization-table {
        border-collapse: separate;
        border-spacing: 0 7px;
        min-width: 850px;
    }

    .organization-table thead th {
        background: #eaf1ff;
        color: #344766;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
        padding: 16px 12px;
        border: none;
        white-space: nowrap;
    }

    .organization-table thead th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .organization-table thead th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .organization-table tbody tr {
        background: #ffffff;
        transition: background-color .2s ease;
    }

    .organization-table tbody tr:nth-child(even) {
        background: #f5f8ff;
    }

    .organization-table tbody tr:hover {
        background: #eaf2ff;
    }

    .organization-table tbody td {
        padding: 15px 12px;
        border-top: 1px solid #edf1f7;
        border-bottom: 1px solid #edf1f7;
        vertical-align: middle;
    }

    .organization-table tbody td:first-child {
        border-left: 1px solid #edf1f7;
        border-radius: 9px 0 0 9px;
    }

    .organization-table tbody td:last-child {
        border-right: 1px solid #edf1f7;
        border-radius: 0 9px 9px 0;
    }

    .organization-sl {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #e5efff;
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
    }

    .organization-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        min-width: 38px;
        border-radius: 9px;
        background: #e5efff;
        color: #2563eb;
        font-size: 17px;
    }

    .organization-name {
        color: #17243a;
        font-weight: 650;
        font-size: 14px;
    }

    .organization-address {
        color: #52647e;
        font-size: 13px;
        white-space: nowrap;
    }

    .organization-phone {
        color: #344766;
        font-size: 13px;
        white-space: nowrap;
    }

    .organization-remarks {
        color: #64748b;
        font-size: 13px;
    }

    .organization-actions .btn {
        white-space: nowrap;
    }

    .organization-empty-icon {
        width: 65px;
        height: 65px;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf1ff;
        color: #2563eb;
        border-radius: 16px;
        font-size: 28px;
    }

    @media (max-width: 767px) {
        .organization-main-card .card-body {
            padding: 18px !important;
        }

        .organization-table {
            min-width: 850px;
        }
    }

</style>

{{-- Live Search Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('organizationSearch');
    const searchForm = document.getElementById('organizationSearchForm');

    let searchTimeout;

    if (searchInput && searchForm) {

        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                searchForm.submit();
            }, 350);

        });

    }

});
</script>

@endsection
