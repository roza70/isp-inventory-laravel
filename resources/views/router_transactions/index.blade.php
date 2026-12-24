@extends('layouts.app')
@section('content')
<div class="isp-router-index-page">
    {{-- Page Header --}}
    <div class="router-index-header">
        <div class="router-index-heading">
            <div class="router-index-heading-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <span class="router-index-eyebrow">INVENTORY MANAGEMENT</span>
                <h2>Device Transaction History</h2>
                <p>View and manage device delivery records across organizations.</p>
            </div>
        </div>
        <a href="{{ route('router-transactions.create') }}" class="router-index-create-btn">
            <i class="bi bi-plus-lg"></i>
            Record New Device Transaction
        </a>
    </div>
    {{-- Success Message --}}
    @if(session('success'))
        <div class="router-index-success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    {{-- Transaction Records --}}
    <div class="router-index-card">
        <div class="router-index-card-header">
            <div>
                <h4><i class="bi bi-list-ul"></i> Transaction Records</h4>
                <p>Complete history of router and network device deliveries.</p>
            </div>
            <div class="router-index-count">
                <i class="bi bi-file-earmark-text"></i>
                {{ $transactions->count() }} Records
            </div>
        </div>
        <div class="router-index-info">
            <div>
                <i class="bi bi-info-circle"></i>
                Showing all recorded device transactions
            </div>
            <span>Total: {{ $transactions->count() }}</span>
        </div>
        <div class="router-index-table-wrap">
            <table class="router-index-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Serial Number</th>
                        <th>MAC Address</th>
                        <th>Status</th>
                        <th>Delivery Date</th>
                        <th>Organization</th>
                        <th>Address</th>
                        <th>Quantity</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>
                                <div class="router-product-cell">
                                    <div class="router-product-icon">
                                        <i class="bi bi-hdd-network"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $transaction->device->product->brand }}</strong>
                                        <small>{{ $transaction->device->product->model_name }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="router-identifier">
                                    {{ $transaction->device->serial_number ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="router-identifier">
                                    {{ $transaction->device->mac_address ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="router-delivered-badge">
                                    <i class="bi bi-check-circle-fill"></i>
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="router-date-cell">
                                    <i class="bi bi-calendar3"></i>
                                    {{ $transaction->delivery_date }}
                                </span>
                            </td>
                            <td>
                                <span class="router-organization-cell">
                                    <i class="bi bi-building"></i>
                                    {{ $transaction->organization->name }}
                                </span>
                            </td>
                            <td>
                                <span class="router-address-cell">
                                    {{ $transaction->organization->address ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="router-quantity-badge">1 Device</span>
                            </td>
                            <td>
                                <span class="router-remarks-cell">
                                    {{ $transaction->remarks ?? 'N/A' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="router-index-empty">
                                    <div class="router-empty-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>
                                    <h5>No Transactions Found</h5>
                                    <p>No device delivery transactions have been recorded yet.</p>
                                    <a href="{{ route('router-transactions.create') }}">
                                        <i class="bi bi-plus-lg"></i>
                                        Record First Device Transaction
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="router-index-card-footer">
            <span>
                <i class="bi bi-shield-check"></i>
                Device delivery records are maintained for inventory tracking.
            </span>
            <span>{{ $transactions->count() }} total records</span>
        </div>
    </div>
</div>
<style>
.isp-router-index-page {
    padding-bottom: 30px;
}
.router-index-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}
.router-index-heading {
    display: flex;
    align-items: center;
    gap: 16px;
}
.router-index-heading-icon {
    width: 54px;
    height: 54px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 14px;
    background: #eaf1ff;
    color: #2456a6;
    font-size: 25px;
}
.router-index-eyebrow {
    display: block;
    color: #64748b;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.2px;
    margin-bottom: 4px;
}
.router-index-heading h2 {
    color: #172b4d;
    font-size: 25px;
    font-weight: 750;
    margin: 0 0 5px;
}
.router-index-heading p {
    color: #718096;
    font-size: 13px;
    margin: 0;
}
.router-index-create-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 17px;
    border-radius: 9px;
    background: #2456a6;
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 650;
    transition: .2s ease;
}
.router-index-create-btn:hover {
    background: #194582;
    color: #fff;
    box-shadow: 0 4px 10px rgba(36, 86, 166, .2);
}
.router-index-success {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 16px;
    margin-bottom: 20px;
    background: #ecfdf3;
    border: 1px solid #c6f0d5;
    border-left: 4px solid #198754;
    border-radius: 9px;
    color: #187344;
    font-size: 13px;
}
.router-index-success i {
    font-size: 17px;
}
.router-index-card {
    background: #fff;
    border: 1px solid #e5eaf1;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(25, 42, 70, .045);
    overflow: hidden;
}
.router-index-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 22px 24px;
    border-bottom: 1px solid #edf0f5;
}
.router-index-card-header h4 {
    color: #1e3354;
    font-size: 17px;
    font-weight: 700;
    margin: 0 0 5px;
}
.router-index-card-header h4 i {
    color: #3974c6;
    margin-right: 7px;
}
.router-index-card-header p {
    color: #8491a3;
    font-size: 12px;
    margin: 0;
}
.router-index-count {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    border-radius: 8px;
    background: #eef4ff;
    color: #315f9f;
    font-size: 12px;
    font-weight: 650;
    white-space: nowrap;
}
.router-index-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 13px 24px;
    background: #f8faff;
    border-bottom: 1px solid #e8eef7;
    color: #718096;
    font-size: 12px;
}
.router-index-info div {
    display: flex;
    align-items: center;
    gap: 7px;
}
.router-index-info i {
    color: #4778bd;
}
.router-index-info span {
    font-weight: 650;
    color: #52647d;
}
.router-index-table-wrap {
    width: 100%;
    overflow-x: auto;
}
.router-index-table {
    width: 100%;
    min-width: 1250px;
    border-collapse: separate;
    border-spacing: 0;
    margin: 0;
}
.router-index-table thead th {
    padding: 15px 14px;
    background: #edf3fc;
    color: #38577e;
    border-bottom: 1px solid #dce6f3;
    font-size: 11px;
    font-weight: 750;
    letter-spacing: .25px;
    text-align: left;
    white-space: nowrap;
}
.router-index-table tbody td {
    padding: 15px 14px;
    border-bottom: 1px solid #edf0f5;
    color: #526176;
    font-size: 12px;
    vertical-align: middle;
}
.router-index-table tbody tr:nth-child(even) {
    background: #fafbfd;
}
.router-index-table tbody tr:hover {
    background: #f1f6fd;
}
.router-index-table tbody tr:last-child td {
    border-bottom: 0;
}
.router-product-cell {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 160px;
}
.router-product-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    border-radius: 9px;
    background: #eaf1ff;
    color: #3974c6;
    font-size: 16px;
}
.router-product-cell strong {
    display: block;
    color: #34445b;
    font-size: 12px;
    font-weight: 700;
}
.router-product-cell small {
    display: block;
    color: #8996a8;
    font-size: 11px;
    margin-top: 3px;
}
.router-identifier {
    color: #52647d;
    font-size: 11px;
    white-space: nowrap;
}
.router-delivered-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border-radius: 20px;
    background: #eaf8ef;
    color: #187344;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}
.router-date-cell,
.router-organization-cell {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #52647d;
    white-space: nowrap;
}
.router-date-cell i,
.router-organization-cell i {
    color: #7891b3;
}
.router-address-cell,
.router-remarks-cell {
    display: inline-block;
    max-width: 180px;
    color: #64748b;
    line-height: 1.5;
}
.router-quantity-badge {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 7px;
    background: #f0f4f9;
    color: #52647d;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}
.router-index-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 55px 20px;
    text-align: center;
}
.router-empty-icon {
    width: 65px;
    height: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    border-radius: 18px;
    background: #eef4ff;
    color: #6084b8;
    font-size: 29px;
}
.router-index-empty h5 {
    color: #34445b;
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 7px;
}
.router-index-empty p {
    color: #8996a8;
    font-size: 12px;
    margin: 0 0 17px;
}
.router-index-empty a {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 14px;
    border-radius: 8px;
    background: #2456a6;
    color: #fff;
    text-decoration: none;
    font-size: 12px;
    font-weight: 650;
}
.router-index-empty a:hover {
    background: #194582;
    color: #fff;
}
.router-index-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 14px 24px;
    background: #f8fafc;
    border-top: 1px solid #edf0f5;
    color: #8996a8;
    font-size: 11px;
}
.router-index-card-footer i {
    color: #3974c6;
    margin-right: 5px;
}
@media (max-width: 767px) {
    .router-index-header {
        align-items: flex-start;
    }
    .router-index-heading {
        align-items: flex-start;
    }
    .router-index-heading h2 {
        font-size: 21px;
    }
    .router-index-heading p {
        font-size: 12px;
    }
    .router-index-create-btn {
        width: 100%;
    }
    .router-index-card-header {
        align-items: flex-start;
        flex-direction: column;
        padding: 18px;
    }
    .router-index-info {
        align-items: flex-start;
        flex-direction: column;
        padding: 12px 18px;
    }
    .router-index-card-footer {
        align-items: flex-start;
        flex-direction: column;
        padding: 14px 18px;
    }
}
</style>
@endsection
