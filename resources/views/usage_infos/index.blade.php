@extends('layouts.app')

@section('content')

<div class="isp-usage-index-page">

    {{-- Page Header --}}
    <div class="usage-index-header">
        <div class="usage-index-heading">
            <div class="usage-index-heading-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <div class="usage-index-eyebrow">INVENTORY MANAGEMENT</div>
                <h2>Device Usage History</h2>
                <p>Monitor device assignments, receiver details and returns.</p>
            </div>
        </div>

        <a href="{{ route('usage-infos.create') }}" class="usage-issue-new-btn">
            <i class="bi bi-plus-lg"></i>
            <span>Issue New Device</span>
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="usage-index-success-alert">
        <div class="usage-success-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="usage-success-text">
            <strong>Success</strong>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" class="usage-alert-dismiss" onclick="this.parentElement.remove()">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Please check the following:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Records Card --}}
    <div class="usage-index-card">

        {{-- Card Header --}}
        <div class="usage-index-card-header">
            <div class="usage-records-title">
                <div class="usage-records-icon">
                    <i class="bi bi-list-ul"></i>
                </div>
                <div>
                    <h4>Usage Records</h4>
                    <p>Device issue, receiver and return history</p>
                </div>
            </div>

            <div class="usage-total-badge">
                <span class="usage-total-number">{{ $usageInfos->count() }}</span>
                <span>{{ $usageInfos->count() === 1 ? 'Record' : 'Records' }}</span>
            </div>
        </div>

        {{-- Table Information --}}
        <div class="usage-table-info-bar">
            <div class="usage-table-info-left">
                <i class="bi bi-info-circle"></i>
                <span>All device assignment records are listed below.</span>
            </div>
            <div class="usage-table-info-right">
                <i class="bi bi-arrow-left-right"></i>
                Horizontal scroll available
            </div>
        </div>

        {{-- Table --}}
        <div class="table-responsive usage-index-table-wrap">
            <table class="table align-middle mb-0 usage-index-table">
                <thead>
                    <tr>
                        <th>Device</th>
                        <th>Serial Number</th>
                        <th>MAC Address</th>
                        <th>Organization</th>
                        <th>From Warehouse</th>
                        <th>Return Warehouse</th>
                        <th>Received By</th>
                        <th>Designation</th>
                        <th>Contact Number</th>
                        <th>Issue Date</th>
                        <th>Issue Approval</th>
                        <th>Return Status</th>
                        <th>Remarks</th>
                        <th class="usage-index-action-th">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($usageInfos as $usage)
                    <tr>
                        {{-- Device --}}
                        <td>
                            <div class="usage-index-device">
                                <div class="usage-index-device-icon">
                                    <i class="bi bi-router"></i>
                                </div>
                                <div class="usage-index-device-info">
                                    <strong>{{ $usage->device->product->brand ?? 'N/A' }}</strong>
                                    <span>{{ $usage->device->product->model_name ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </td>

                        {{-- Serial --}}
                        <td>
                            <span class="usage-index-code">
                                {{ $usage->device->serial_number ?? 'N/A' }}
                            </span>
                        </td>

                        {{-- MAC --}}
                        <td>
                            <span class="usage-index-code">
                                {{ $usage->device->mac_address ?? 'N/A' }}
                            </span>
                        </td>

                        {{-- Organization --}}
                        <td>
                            <div class="usage-index-organization">
                                <i class="bi bi-building"></i>
                                <span>{{ $usage->organization->name ?? 'N/A' }}</span>
                            </div>
                        </td>

                        {{-- From Warehouse --}}
                        <td>
                            <div class="usage-index-organization">
                                <i class="bi bi-box-seam"></i>
                                <span>{{ $usage->fromWarehouse->name ?? '—' }}</span>
                            </div>
                        </td>

                        {{-- Return Warehouse --}}
                        <td>
                            <div class="usage-index-organization">
                                <i class="bi bi-building-check"></i>
                                <span>
                                    @if(
                                    !$usage->return_date &&
                                    in_array($usage->return_approval_status, ['pending', 'approved'])
                                    )
                                    {{ $usage->requestedReturnWarehouse->name ?? 'Warehouse unavailable' }}

                                    <small class="d-block {{ $usage->return_approval_status === 'approved' ? 'text-success' : 'text-warning' }}">
                                        {{ $usage->return_approval_status === 'approved' ? 'Approved - Awaiting Receipt' : 'Requested' }}
                                    </small>
                                    @else
                                    {{ $usage->returnWarehouse->name ?? '—' }}
                                    @endif
                                </span>
                            </div>
                        </td>

                        {{-- Receiver Name --}}
                        <td>
                            <div class="usage-index-organization">
                                <i class="bi bi-person"></i>
                                <span>{{ $usage->received_by ?? 'N/A' }}</span>
                            </div>
                        </td>

                        {{-- Receiver Designation --}}
                        <td>
                            {{ $usage->received_by_designation ?? 'N/A' }}
                        </td>

                        {{-- Receiver Contact --}}
                        <td>
                            <span class="usage-index-code">
                                {{ $usage->received_by_contact ?? 'N/A' }}
                            </span>
                        </td>

                        {{-- Issue Date --}}
                        <td>
                            <div class="usage-index-date">
                                <i class="bi bi-calendar3"></i>
                                {{ $usage->issue_date?->format('Y-m-d') ?? 'N/A' }}
                            </div>

                            @if($usage->actual_issued_at)
                            <small class="d-block text-success mt-1">
                                <i class="bi bi-check-circle"></i>
                                {{ $usage->actual_issued_at->format('h:i A') }}
                            </small>
                            @endif
                        </td>

                        {{-- Issue Approval Status --}}
                        <td>
                            @if($usage->issue_approval_status === 'approved')
                            <span class="usage-approval-status status-approved">
                                <i class="bi bi-check-circle-fill"></i>
                                Approved
                            </span>
                            @elseif($usage->issue_approval_status === 'rejected')
                            <span class="usage-approval-status status-rejected">
                                <i class="bi bi-x-circle-fill"></i>
                                Rejected
                            </span>
                            @else
                            <span class="usage-approval-status status-pending">
                                <i class="bi bi-clock-fill"></i>
                                Pending
                            </span>
                            @endif

                            @if($usage->issue_approved_by)
                            <small class="d-block text-muted mt-1">
                                {{ $usage->issueApprover->name ?? 'Admin' }}
                            </small>
                            @endif
                        </td>

                        {{-- Return Status --}}
                        <td>
                            @if($usage->return_date)

                            <div class="usage-index-return-status usage-index-status-returned">
                                <i class="bi bi-check-circle-fill"></i>
                                <div>
                                    <strong>Returned</strong>
                                    <span>{{ $usage->return_date->format('Y-m-d') }}</span>

                                    @if($usage->actual_returned_at)
                                    <span>{{ $usage->actual_returned_at->format('h:i A') }}</span>
                                    @endif
                                </div>
                            </div>

                            @elseif($usage->return_approval_status === 'pending')

                            <span class="usage-approval-status status-pending">
                                <i class="bi bi-clock-fill"></i>
                                Pending Approval
                            </span>

                            @elseif($usage->return_approval_status === 'approved')

                            <span class="usage-approval-status status-approved">
                                <i class="bi bi-check-circle-fill"></i>
                                Approved
                            </span>
                            <small class="d-block text-muted mt-1">
                                Awaiting Physical Receipt
                            </small>

                            @elseif($usage->return_approval_status === 'rejected')

                            <span class="usage-approval-status status-rejected">
                                <i class="bi bi-x-circle-fill"></i>
                                Rejected
                            </span>

                            @elseif($usage->issue_approval_status === 'pending')

                            <span class="usage-approval-status status-neutral">
                                Awaiting Issue Approval
                            </span>

                            @elseif($usage->issue_approval_status === 'rejected')

                            <span class="usage-approval-status status-neutral">
                                Issue Rejected
                            </span>

                            @elseif(!$usage->actual_issued_at && $usage->device && $usage->device->status === 'in_stock')

                            <span class="usage-approval-status status-pending">
                                Awaiting Handover
                            </span>

                            @else

                            <div class="usage-index-return-status usage-index-status-active">
                                <i class="bi bi-clock-fill"></i>
                                <div>
                                    <strong>Not Returned</strong>
                                    <span>Currently assigned</span>
                                </div>
                            </div>

                            @endif
                        </td>

                        {{-- Remarks --}}
                        <td>
                            <div class="usage-index-remarks" title="{{ $usage->remarks ?? 'No remarks' }}">
                                {{ $usage->remarks ?? '—' }}
                            </div>
                        </td>

                        {{-- Action --}}
                        <td class="usage-index-action-td">

                            {{-- Pending Issue --}}
                            @if($usage->issue_approval_status === 'pending')

                            @if(auth()->user()->isAdmin())
                            <div class="usage-approval-actions">
                                <form
                                    action="{{ route('usage-infos.approve-issue', $usage->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Approve this device issue request?');">
                                    @csrf
                                    <button type="submit" class="usage-approve-btn">
                                        <i class="bi bi-check-lg"></i>
                                        Approve Issue
                                    </button>
                                </form>

                                <form
                                    action="{{ route('usage-infos.reject-issue', $usage->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Reject this device issue request?');">
                                    @csrf
                                    <button type="submit" class="usage-reject-btn">
                                        <i class="bi bi-x-lg"></i>
                                        Reject Issue
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="usage-waiting-label">
                                <i class="bi bi-hourglass-split"></i>
                                Awaiting Admin
                            </span>
                            @endif

                            {{-- Rejected Issue --}}
                            @elseif($usage->issue_approval_status === 'rejected')

                            <span class="usage-index-returned-label">
                                <i class="bi bi-x-circle"></i>
                                Issue Rejected
                            </span>

                            {{-- Approved Issue --}}
                            @elseif($usage->issue_approval_status === 'approved')

                            {{-- Already Returned --}}
                            @if($usage->return_date)

                            <span class="usage-index-returned-label">
                                <i class="bi bi-check2-all"></i>
                                Completed
                            </span>

                            {{-- Pending Return --}}
                            @elseif($usage->return_approval_status === 'pending')

                            @if(auth()->user()->isAdmin())
                            <div class="usage-approval-actions">
                                <form
                                    action="{{ route('usage-infos.approve-return', $usage->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Approve this device return request?');">
                                    @csrf
                                    <button type="submit" class="usage-approve-btn">
                                        <i class="bi bi-check-lg"></i>
                                        Approve Return
                                    </button>
                                </form>

                                <form
                                    action="{{ route('usage-infos.reject-return', $usage->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Reject this device return request?');">
                                    @csrf
                                    <button type="submit" class="usage-reject-btn">
                                        <i class="bi bi-x-lg"></i>
                                        Reject Return
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="usage-waiting-label">
                                <i class="bi bi-hourglass-split"></i>
                                Return Awaiting Admin
                            </span>
                            @endif

                            {{-- Approved Return: Confirm Physical Receipt --}}
                            @elseif($usage->return_approval_status === 'approved')

                            @if(auth()->user()->isAdmin())
                            <div class="usage-approval-actions">
                                <form
                                    action="{{ route('usage-infos.confirm-received', $usage->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Confirm that this device has physically been received at the selected warehouse?');">
                                    @csrf
                                    <button type="submit" class="usage-approve-btn">
                                        <i class="bi bi-box-arrow-in-down"></i>
                                        Confirm Received
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="usage-waiting-label">
                                <i class="bi bi-hourglass-split"></i>
                                Awaiting Physical Receipt
                            </span>
                            @endif

                            {{-- Approved Issue: Confirm Physical Handover --}}
                            @elseif(
                            !$usage->actual_issued_at &&
                            $usage->device &&
                            $usage->device->status === 'in_stock'
                            )

                            @if(auth()->user()->isAdmin())
                            <div class="usage-approval-actions">
                                <form
                                    action="{{ route('usage-infos.confirm-handover', $usage->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Confirm that this device has physically been handed over to the receiver?');">
                                    @csrf
                                    <button type="submit" class="usage-approve-btn">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                        Confirm Handover
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="usage-waiting-label">
                                <i class="bi bi-hourglass-split"></i>
                                Awaiting Physical Handover
                            </span>
                            @endif

                            {{-- Device Currently in Use: Request Return --}}
                            @elseif($usage->device && $usage->device->status === 'in_use')

                            <form
                                action="{{ route('usage-infos.return', $usage->id) }}"
                                method="POST"
                                class="usage-index-return-form"
                                onsubmit="return confirm('Submit this device return request for Admin approval?');">
                                @csrf
                                @method('PUT')

                                <select
                                    name="warehouse_id"
                                    class="usage-index-warehouse-select"
                                    required>
                                    <option value="">Select Warehouse</option>
                                    @foreach($warehouses as $warehouse)
                                    <option
                                        value="{{ $warehouse->id }}"
                                        @selected($usage->requested_return_warehouse_id == $warehouse->id)>
                                        {{ $warehouse->name }}
                                    </option>
                                    @endforeach
                                </select>

                                <button type="submit" class="usage-index-return-btn">
                                    <i class="bi bi-arrow-return-left"></i>
                                    {{ $usage->return_approval_status === 'rejected' ? 'Resubmit Return' : 'Request Return' }}
                                </button>
                            </form>

                            @else

                            <span class="usage-waiting-label">
                                <i class="bi bi-info-circle"></i>
                                Device Unavailable
                            </span>

                            @endif

                            @endif

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="14">
                            <div class="usage-index-empty-state">
                                <div class="usage-empty-state-icon">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <h5>No Usage Records Yet</h5>
                                <p>Issued devices and their return records will appear here.</p>
                                <a href="{{ route('usage-infos.create') }}" class="usage-empty-action">
                                    <i class="bi bi-plus-lg"></i>
                                    Issue Your First Device
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Card Footer --}}
        <div class="usage-index-card-footer">
            <i class="bi bi-shield-check"></i>
            <span>Device usage records are maintained for inventory tracking and accountability.</span>
        </div>

    </div>

</div>

<style>
    /* ============================================
       USAGE INDEX - DEVICE HISTORY
    ============================================ */

    .isp-usage-index-page {
        width: 100%;
        padding: 26px 2px 40px;
        color: #243247;
        font-family: inherit;
    }

    /* Page Header */
    .usage-index-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 26px;
    }

    .usage-index-heading {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .usage-index-heading-icon {
        width: 53px;
        height: 53px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
        background: #eaf2ff;
        border: 1px solid #d9e7ff;
        border-radius: 15px;
        font-size: 22px;
    }

    .usage-index-eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.35px;
        color: #7690b0;
        margin-bottom: 5px;
    }

    .usage-index-heading h2 {
        color: #172b4d;
        font-size: 25px;
        font-weight: 750;
        letter-spacing: -.5px;
        margin: 0 0 5px;
    }

    .usage-index-heading p {
        color: #77869a;
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

    /* Issue Button */
    .usage-issue-new-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 44px;
        padding: 11px 18px;
        background: linear-gradient(135deg, #3478ef, #2563eb);
        color: #fff !important;
        border: 1px solid #2563eb;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 750;
        text-decoration: none !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .16);
        transition: all .2s ease;
    }

    .usage-issue-new-btn:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff !important;
        box-shadow: 0 6px 15px rgba(37, 99, 235, .23);
        transform: translateY(-1px);
    }

    /* Success Alert */
    .usage-index-success-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 17px;
        background: #f0fbf5;
        border: 1px solid #ccebd9;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .usage-success-icon {
        color: #16a269;
        font-size: 19px;
    }

    .usage-success-text {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .usage-success-text strong {
        color: #16784d;
        font-size: 12px;
        font-weight: 750;
    }

    .usage-success-text span {
        color: #51856e;
        font-size: 12px;
    }

    .usage-alert-dismiss {
        background: transparent;
        border: none;
        color: #6b947e;
        padding: 5px 8px;
        cursor: pointer;
    }

    /* Main Card */
    .usage-index-card {
        width: 100%;
        background: #fff;
        border: 1px solid #e3eaf2;
        border-radius: 16px;
        box-shadow: 0 5px 24px rgba(27, 48, 79, .045);
        overflow: hidden;
    }

    /* Card Header */
    .usage-index-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 22px 25px;
        background: #fff;
    }

    .usage-records-title {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .usage-records-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        background: #f0f5ff;
        color: #3875dc;
        font-size: 18px;
    }

    .usage-records-title h4 {
        color: #233752;
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .usage-records-title p {
        color: #8794a5;
        font-size: 12px;
        margin: 0;
    }

    .usage-total-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 30px;
        background: #edf4ff;
        border: 1px solid #dfebff;
        color: #3168c8;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .usage-total-number {
        font-size: 14px;
        font-weight: 800;
    }

    /* Table Info Bar */
    .usage-table-info-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 18px;
        background: #f8fafd;
        border-top: 1px solid #edf1f6;
        border-bottom: 1px solid #edf1f6;
        color: #8090a5;
        font-size: 11px;
    }

    .usage-table-info-left,
    .usage-table-info-right {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .usage-table-info-bar i {
        color: #7794b8;
    }

    /* Table Wrapper */
    .usage-index-table-wrap {
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-width: thin;
        scrollbar-color: #bdcce0 #f3f6fa;
    }

    /* Table */
    .usage-index-table {
        width: 100%;
        min-width: 1750px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .usage-index-table thead th {
        padding: 14px 13px;
        background: #eff4fb;
        color: #52637b;
        border-bottom: 1px solid #e0e8f2;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .45px;
        white-space: nowrap;
    }

    .usage-index-table tbody td {
        padding: 15px 13px;
        background: #fff;
        border-bottom: 1px solid #edf1f6;
        color: #44546a;
        font-size: 12px;
        vertical-align: middle;
    }

    .usage-index-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .usage-index-table tbody tr {
        transition: background .18s ease;
    }

    .usage-index-table tbody tr:hover td {
        background: #f8fbff;
    }

    /* Device Information */
    .usage-index-device {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 175px;
    }

    .usage-index-device-icon {
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #3b75d8;
        background: #eef4ff;
        border: 1px solid #e0ebff;
        border-radius: 10px;
        font-size: 16px;
    }

    .usage-index-device-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .usage-index-device-info strong {
        color: #2a3d56;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    .usage-index-device-info span {
        color: #8391a4;
        font-size: 11px;
        white-space: nowrap;
    }

    /* Serial and MAC */
    .usage-index-code {
        display: inline-block;
        color: #52647b;
        font-family: Consolas, 'Courier New', monospace;
        font-size: 11px;
        white-space: nowrap;
    }

    /* Organization and Warehouses */
    .usage-index-organization {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #34465e;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
    }

    .usage-index-organization i {
        color: #829bb9;
        font-size: 13px;
    }

    /* Issue Date */
    .usage-index-date {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #64748b;
        font-size: 11px;
        white-space: nowrap;
    }

    .usage-index-date i {
        color: #91a4bd;
    }

    /* Return Status */
    .usage-index-return-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        border-radius: 10px;
        white-space: nowrap;
    }

    .usage-index-return-status>i {
        font-size: 14px;
    }

    .usage-index-return-status div {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .usage-index-return-status strong {
        font-size: 10px;
        font-weight: 800;
    }

    .usage-index-return-status span {
        font-size: 9px;
    }

    .usage-index-status-returned {
        background: #e8f7ef;
        color: #178653;
    }

    .usage-index-status-active {
        background: #fff5dc;
        color: #9b6c08;
    }

    /* Remarks */
    .usage-index-remarks {
        min-width: 110px;
        max-width: 170px;
        color: #718096;
        font-size: 11px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    /* Action Column */
    .usage-index-action-th,
    .usage-index-action-td {
        min-width: 170px;
        width: 170px;
        text-align: center;
    }

    .usage-index-return-form {
        width: 150px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .usage-index-warehouse-select {
        width: 100%;
        min-height: 37px;
        padding: 7px 25px 7px 9px;
        border: 1px solid #dce4ef;
        border-radius: 8px;
        background-color: #fff;
        color: #52647b;
        font-family: inherit;
        font-size: 10px;
    }

    .usage-index-warehouse-select:focus {
        outline: none;
        border-color: #86b7fe;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
    }

    .usage-index-return-btn {
        width: 100%;
        min-height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 10px;
        background: #2563eb;
        border: 1px solid #2563eb;
        border-radius: 8px;
        color: #fff;
        font-family: inherit;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
        cursor: pointer;
        transition: all .2s ease;
    }

    .usage-index-return-btn:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        box-shadow: 0 3px 8px rgba(37, 99, 235, .17);
    }

    .usage-index-returned-label {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 12px;
        background: #e8f7ef;
        color: #178653;
        border: 1px solid #d2efdf;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* Empty State */
    .usage-index-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 55px 20px;
        text-align: center;
    }

    .usage-empty-state-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5fb;
        color: #93a5bd;
        border-radius: 20px;
        font-size: 29px;
        margin-bottom: 18px;
    }

    .usage-index-empty-state h5 {
        color: #30445e;
        font-size: 15px;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .usage-index-empty-state p {
        color: #8794a6;
        font-size: 12px;
        margin: 0 0 18px;
    }

    .usage-empty-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid #d8e5f7;
        border-radius: 9px;
        background: #f4f8ff;
        color: #2865cc;
        text-decoration: none;
        font-size: 11px;
        font-weight: 750;
        transition: .2s ease;
    }

    .usage-empty-action:hover {
        background: #e8f1ff;
        color: #1d4ed8;
    }

    /* Card Footer */
    .usage-index-card-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 13px 19px;
        background: #fbfcfe;
        border-top: 1px solid #edf1f6;
        color: #92a0b1;
        font-size: 10px;
    }

    .usage-index-card-footer i {
        color: #7da0cb;
    }

    /* Approval Workflow */
    .usage-approval-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status-approved {
        background: #e8f7ef;
        color: #178653;
    }

    .status-pending {
        background: #fff5dc;
        color: #9b6c08;
    }

    .status-rejected {
        background: #fff0f0;
        color: #c43d46;
    }

    .status-neutral {
        background: #f0f3f7;
        color: #66758a;
    }

    .usage-approval-actions {
        width: 145px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .usage-approval-actions form {
        width: 100%;
        margin: 0;
    }

    .usage-approve-btn,
    .usage-reject-btn {
        width: 100%;
        min-height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 9px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 750;
        cursor: pointer;
        transition: all .2s ease;
    }

    .usage-approve-btn {
        color: #fff;
        background: #168653;
        border: 1px solid #168653;
    }

    .usage-approve-btn:hover {
        background: #116d43;
        border-color: #116d43;
    }

    .usage-reject-btn {
        color: #c43d46;
        background: #fff;
        border: 1px solid #f0c7ca;
    }

    .usage-reject-btn:hover {
        color: #fff;
        background: #c43d46;
        border-color: #c43d46;
    }

    .usage-waiting-label {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 10px;
        border-radius: 8px;
        background: #fff7e6;
        color: #946b16;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .isp-usage-index-page {
            padding-top: 18px;
        }

        .usage-index-heading h2 {
            font-size: 23px;
        }

        .usage-index-card-header {
            padding: 19px;
        }
    }

    @media (max-width: 768px) {
        .usage-index-header {
            align-items: flex-start;
        }

        .usage-issue-new-btn {
            width: 100%;
        }

        .usage-table-info-right {
            display: none;
        }

        .usage-index-table {
            min-width: 1750px;
        }

        .usage-index-card-header {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 480px) {
        .isp-usage-index-page {
            padding-left: 0;
            padding-right: 0;
        }

        .usage-index-heading {
            align-items: flex-start;
            gap: 12px;
        }

        .usage-index-heading-icon {
            width: 45px;
            height: 45px;
            font-size: 19px;
            border-radius: 12px;
        }

        .usage-index-heading h2 {
            font-size: 21px;
        }

        .usage-index-heading p {
            font-size: 12px;
        }

        .usage-index-card-header {
            padding: 17px;
        }

        .usage-records-title {
            gap: 10px;
        }

        .usage-records-title h4 {
            font-size: 15px;
        }

        .usage-records-title p {
            font-size: 11px;
        }

        .usage-table-info-bar {
            padding: 10px 13px;
            font-size: 10px;
        }

        .usage-index-card-footer {
            align-items: flex-start;
            line-height: 1.7;
        }
    }
</style>

@endsection