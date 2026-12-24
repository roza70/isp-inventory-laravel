@extends('layouts.app')

@section('content')
<div class="isp-router-create-page">
    <div class="router-create-header">
        <div class="router-create-heading">
            <div class="router-create-icon">
                <i class="bi bi-hdd-network"></i>
            </div>
            <div>
                <span class="router-create-eyebrow">INVENTORY MANAGEMENT</span>
                <h2>Record Device Transaction</h2>
                <p>Record the delivery of an individually tracked device to an organization.</p>
            </div>
        </div>

        <a href="{{ route('router-transactions.index') }}" class="router-back-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Transactions
        </a>
    </div>

    @if ($errors->any())
    <div class="router-error-alert">
        <div class="router-alert-icon">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div>
            <strong>Please check the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="router-create-card">
        <div class="router-card-header">
            <div>
                <h4><i class="bi bi-clipboard2-plus"></i> Transaction Information</h4>
                <p>Fill in the required information below.</p>
            </div>

            <span class="router-required-note">
                <span>*</span> Required fields
            </span>
        </div>

        <form action="{{ route('router-transactions.store') }}" method="POST">
            @csrf

            <div class="router-form-body">
                <div class="router-section-title">
                    <i class="bi bi-hdd-network"></i>
                    Device & Organization
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="device_id" class="router-form-label">
                            Select Device <span>*</span>
                        </label>

                        <select
                            name="device_id"
                            id="device_id"
                            class="form-select router-form-control @error('device_id') is-invalid @enderror"
                            required>
                            <option value="">Choose an available device</option>

                            @foreach ($devices as $device)
                            <option
                                value="{{ $device->id }}"
                                {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->product->brand }}
                                - {{ $device->product->model_name }}
                                (Serial: {{ $device->serial_number ?? 'N/A' }},
                                MAC: {{ $device->mac_address ?? 'N/A' }})
                            </option>
                            @endforeach
                        </select>

                        @error('device_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="router-field-hint">
                            <i class="bi bi-info-circle"></i>
                            Select one available, individually tracked device.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label for="organization_id" class="router-form-label">
                            Organization <span>*</span>
                        </label>

                        <select
                            name="organization_id"
                            id="organization_id"
                            class="form-select router-form-control @error('organization_id') is-invalid @enderror"
                            required>
                            <option value="">Choose an organization</option>

                            @foreach ($organizations as $organization)
                            <option
                                value="{{ $organization->id }}"
                                {{ old('organization_id') == $organization->id ? 'selected' : '' }}>
                                {{ $organization->name }}
                            </option>
                            @endforeach
                        </select>

                        @error('organization_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="router-field-hint" id="assigned-organization-hint">
                            <i class="bi bi-info-circle"></i>
                            Select a device to see its currently assigned organization.
                        </small>
                    </div>
                </div>

                <div class="router-section-divider"></div>

                <div class="router-section-title">
                    <i class="bi bi-calendar-check"></i>
                    Delivery Details
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="delivery_date" class="router-form-label">
                            Delivery Date <span>*</span>
                        </label>

                        <input
                            type="date"
                            name="delivery_date"
                            id="delivery_date"
                            value="{{ old('delivery_date', date('Y-m-d')) }}"
                            class="form-control router-form-control @error('delivery_date') is-invalid @enderror"
                            required>

                        @error('delivery_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="router-form-label">Quantity</label>

                        <div class="router-readonly-field">
                            <span>1 Device</span>
                            <i class="bi bi-lock-fill"></i>
                        </div>

                        <small class="router-field-hint">
                            One transaction records one individually tracked device.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="router-form-label">Transaction Status</label>

                        <div class="router-status-field">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Delivered (Automatic)</span>
                        </div>

                        <small class="router-field-hint">
                            Status is assigned automatically by the system.
                        </small>
                    </div>

                    <div class="col-md-12">
                        <label for="remarks" class="router-form-label">
                            Remarks <span class="router-optional">(Optional)</span>
                        </label>

                        <textarea
                            name="remarks"
                            id="remarks"
                            rows="4"
                            class="form-control router-form-control"
                            placeholder="Enter any additional transaction notes...">{{ old('remarks') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="router-form-footer">
                <a href="{{ route('router-transactions.index') }}" class="router-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="router-submit-btn">
                    <i class="bi bi-check2-circle"></i>
                    Save Transaction
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deviceSelect = document.getElementById('device_id');
        const organizationSelect = document.getElementById('organization_id');
        const assignmentHint = document.getElementById('assigned-organization-hint');

        const activeAssignments = @json($activeAssignments);
        console.log('Active Assignments:', activeAssignments);
        console.log('Device 57 Assignment:', activeAssignments['57']);

        function updateAssignedOrganization() {
            const deviceId = deviceSelect.value;

            if (!deviceId) {
                assignmentHint.innerHTML =
                    '<i class="bi bi-info-circle"></i> Select a device to see its currently assigned organization.';
                return;
            }

            const assignment = activeAssignments[deviceId];

            if (!assignment) {
                assignmentHint.innerHTML =
                    '<i class="bi bi-exclamation-circle"></i> No active organization assignment was found for this device.';
                return;
            }

            organizationSelect.value = String(assignment.organization_id);

            assignmentHint.innerHTML =
                '<i class="bi bi-check-circle-fill"></i> Currently assigned to: ' +
                assignment.organization_name + '.';
        }

        deviceSelect.addEventListener('change', updateAssignedOrganization);

        // Restore the assignment hint when the form reloads after validation.
        if (deviceSelect.value) {
            updateAssignedOrganization();
        }
    });
</script>

<style>
    .isp-router-create-page {
        padding-bottom: 30px;
    }

    .router-create-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .router-create-heading {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .router-create-icon {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf1ff;
        color: #2456a6;
        border-radius: 14px;
        font-size: 25px;
        flex-shrink: 0;
    }

    .router-create-eyebrow {
        display: block;
        color: #64748b;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        margin-bottom: 4px;
    }

    .router-create-heading h2 {
        color: #172b4d;
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .router-create-heading p {
        color: #718096;
        font-size: 13px;
        margin: 0;
    }

    .router-back-btn,
    .router-cancel-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        border: 1px solid #dce3ed;
        color: #475569;
        background: #fff;
        border-radius: 9px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .router-back-btn:hover,
    .router-cancel-btn:hover {
        background: #f1f5f9;
        color: #1e3a5f;
        border-color: #b9c8dc;
    }

    .router-error-alert {
        display: flex;
        gap: 13px;
        padding: 16px 18px;
        margin-bottom: 20px;
        background: #fff5f5;
        border: 1px solid #fecaca;
        border-left: 4px solid #dc3545;
        border-radius: 10px;
        color: #991b1b;
    }

    .router-alert-icon {
        font-size: 20px;
    }

    .router-error-alert strong {
        font-size: 14px;
    }

    .router-error-alert ul {
        margin: 7px 0 0;
        padding-left: 18px;
        font-size: 13px;
    }

    .router-create-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(25, 42, 70, .045);
        overflow: hidden;
    }

    .router-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 22px 26px;
        border-bottom: 1px solid #edf0f5;
    }

    .router-card-header h4 {
        color: #1e3354;
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .router-card-header h4 i {
        color: #3974c6;
        margin-right: 7px;
    }

    .router-card-header p {
        color: #8491a3;
        font-size: 12px;
        margin: 0;
    }

    .router-required-note {
        color: #8491a3;
        font-size: 12px;
        white-space: nowrap;
    }

    .router-required-note span,
    .router-form-label span:not(.router-optional) {
        color: #dc3545;
    }

    .router-form-body {
        padding: 26px;
    }

    .router-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #294c7d;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .router-section-title i {
        font-size: 17px;
        color: #3974c6;
    }

    .router-section-divider {
        height: 1px;
        background: #edf0f5;
        margin: 27px 0;
    }

    .router-form-label {
        display: block;
        color: #34445b;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 9px;
    }

    .router-optional {
        color: #94a3b8;
        font-size: 11px;
        font-weight: 500;
    }

    .router-form-control {
        min-height: 44px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        color: #334155;
        font-size: 13px;
        box-shadow: none !important;
    }

    .router-form-control:focus {
        border-color: #76a5e5;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .10) !important;
    }

    .router-form-control.is-invalid {
        border-color: #dc3545;
    }

    textarea.router-form-control {
        min-height: 105px;
        resize: vertical;
        padding: 12px;
    }

    .router-field-hint {
        display: block;
        color: #8996a8;
        font-size: 11px;
        margin-top: 8px;
    }

    .router-field-hint i {
        margin-right: 4px;
    }

    .router-readonly-field,
    .router-status-field {
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 13px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .router-readonly-field {
        background: #f4f6f9;
        border: 1px solid #e2e8f0;
        color: #475569;
    }

    .router-readonly-field i {
        color: #94a3b8;
        font-size: 12px;
    }

    .router-status-field {
        justify-content: flex-start;
        gap: 9px;
        background: #ecfdf3;
        border: 1px solid #c6f0d5;
        color: #187344;
    }

    .router-status-field i {
        font-size: 16px;
    }

    .router-form-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        padding: 18px 26px;
        background: #f8fafc;
        border-top: 1px solid #edf0f5;
    }

    .router-submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 20px;
        border: 0;
        border-radius: 8px;
        background: #2456a6;
        color: #fff;
        font-size: 13px;
        font-weight: 650;
        transition: .2s ease;
    }

    .router-submit-btn:hover {
        background: #194582;
        box-shadow: 0 4px 10px rgba(36, 86, 166, .2);
    }

    @media (max-width: 767px) {
        .router-create-header {
            align-items: flex-start;
        }

        .router-create-heading {
            align-items: flex-start;
        }

        .router-create-heading h2 {
            font-size: 21px;
        }

        .router-create-heading p {
            font-size: 12px;
        }

        .router-back-btn {
            width: 100%;
        }

        .router-card-header,
        .router-form-body {
            padding: 18px;
        }

        .router-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .router-form-footer {
            padding: 16px 18px;
            flex-direction: column-reverse;
        }

        .router-form-footer a,
        .router-form-footer button {
            width: 100%;
        }
    }
</style>
@endsection
