@extends('layouts.app')

@section('content')

<div class="isp-usage-create-page">

    {{-- Page Heading --}}
    <div class="usage-page-heading">
        <div class="usage-heading-left">
            <div class="usage-heading-icon">
                <i class="bi bi-box-arrow-up-right"></i>
            </div>
            <div>
                <div class="usage-eyebrow">DEVICE MANAGEMENT</div>
                <h2>Issue Device</h2>
                <p>Assign an inventory device to an organization and record who receives it.</p>
            </div>
        </div>

        <a href="{{ url('/usage-infos') }}" class="usage-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Usage Infos</span>
        </a>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
    <div class="usage-validation-alert">
        <div class="usage-alert-icon">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div>
            <strong>Please check the form details</strong>
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- Form Card --}}
    <div class="usage-form-card">

        {{-- Card Heading --}}
        <div class="usage-form-card-heading">
            <div class="usage-card-heading-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>

            <div class="usage-card-heading-content">
                <h4>Issue Information</h4>
                <p>Fill in the required information to complete device assignment.</p>
            </div>

            <div class="usage-required-note">
                <span class="usage-required-dot">*</span>
                Required fields
            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('usage-infos.store') }}" method="POST">
            @csrf

            <div class="usage-form-body">

                {{-- Device Selection --}}
                <div class="usage-form-section">
                    <div class="usage-section-title">
                        <i class="bi bi-hdd-stack"></i>
                        Device Selection
                    </div>

                    <div class="usage-field usage-field-full">
                        <label for="device_id">
                            Available Device <span class="usage-star">*</span>
                        </label>

                        <select
                            name="device_id"
                            id="device_id"
                            class="@error('device_id') usage-input-error @enderror"
                            required>
                            <option value="">Choose a device from available stock</option>

                            @foreach($devices as $device)
                            <option
                                value="{{ $device->id }}"
                                {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->product->brand ?? 'N/A' }}
                                | {{ $device->product->model_name ?? 'N/A' }}
                                | SN: {{ $device->serial_number ?? 'N/A' }}
                                | MAC: {{ $device->mac_address ?? 'N/A' }}
                                | Warehouse: {{ $device->warehouse->name ?? 'Not Assigned' }}
                            </option>
                            @endforeach
                        </select>

                        @error('device_id')
                        <div class="usage-error-message">{{ $message }}</div>
                        @enderror

                        <div class="usage-field-hint">
                            <i class="bi bi-info-circle"></i>
                            Only devices currently available in stock can be issued.
                        </div>
                    </div>
                </div>

                {{-- Assignment Details --}}
                <div class="usage-form-section">
                    <div class="usage-section-title">
                        <i class="bi bi-building"></i>
                        Assignment Details
                    </div>

                    <div class="usage-form-grid">

                        {{-- Organization --}}
                        <div class="usage-field">
                            <label for="organization_id">
                                Organization <span class="usage-star">*</span>
                            </label>

                            <select
                                name="organization_id"
                                id="organization_id"
                                class="@error('organization_id') usage-input-error @enderror"
                                required>
                                <option value="">Select organization</option>

                                @foreach($organizations as $organization)
                                <option
                                    value="{{ $organization->id }}"
                                    {{ old('organization_id') == $organization->id ? 'selected' : '' }}>
                                    {{ $organization->name }}
                                </option>
                                @endforeach
                            </select>

                            @error('organization_id')
                            <div class="usage-error-message">{{ $message }}</div>
                            @enderror

                            <div class="usage-field-hint">
                                <i class="bi bi-people"></i>
                                Select the receiving organization.
                            </div>
                        </div>

                        {{-- Issue Date --}}
                        <div class="usage-field">
                            <label for="issue_date">
                                Issue Date <span class="usage-star">*</span>
                            </label>

                            <input
                                type="date"
                                name="issue_date"
                                id="issue_date"
                                value="{{ old('issue_date') }}"
                                class="@error('issue_date') usage-input-error @enderror"
                                required>

                            @error('issue_date')
                            <div class="usage-error-message">{{ $message }}</div>
                            @enderror

                            <div class="usage-field-hint">
                                <i class="bi bi-calendar3"></i>
                                Date the device is handed over.
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Receiver Information --}}
                <div class="usage-form-section">
                    <div class="usage-section-title">
                        <i class="bi bi-person-badge"></i>
                        Receiver Information
                    </div>

                    <div class="usage-form-grid">

                        {{-- Receiver Name --}}
                        <div class="usage-field">
                            <label for="received_by">
                                Received By <span class="usage-star">*</span>
                            </label>

                            <input
                                type="text"
                                name="received_by"
                                id="received_by"
                                value="{{ old('received_by') }}"
                                placeholder="Enter receiver's full name"
                                class="@error('received_by') usage-input-error @enderror"
                                maxlength="255"
                                required>

                            @error('received_by')
                            <div class="usage-error-message">{{ $message }}</div>
                            @enderror

                            <div class="usage-field-hint">
                                <i class="bi bi-person"></i>
                                Name of the person receiving the device.
                            </div>
                        </div>

                        {{-- Designation --}}
                        <div class="usage-field">
                            <label for="received_by_designation">
                                Designation
                                <span class="usage-optional-label">Optional</span>
                            </label>

                            <input
                                type="text"
                                name="received_by_designation"
                                id="received_by_designation"
                                value="{{ old('received_by_designation') }}"
                                placeholder="e.g. Network Engineer"
                                class="@error('received_by_designation') usage-input-error @enderror"
                                maxlength="255">

                            @error('received_by_designation')
                            <div class="usage-error-message">{{ $message }}</div>
                            @enderror

                            <div class="usage-field-hint">
                                <i class="bi bi-briefcase"></i>
                                Receiver's job title or position.
                            </div>
                        </div>

                        {{-- Contact Number --}}
                        <div class="usage-field">
                            <label for="received_by_contact">
                                Contact Number
                                <span class="usage-optional-label">Optional</span>
                            </label>

                            <input
                                type="text"
                                name="received_by_contact"
                                id="received_by_contact"
                                value="{{ old('received_by_contact') }}"
                                placeholder="Enter contact number"
                                class="@error('received_by_contact') usage-input-error @enderror"
                                maxlength="50">

                            @error('received_by_contact')
                            <div class="usage-error-message">{{ $message }}</div>
                            @enderror

                            <div class="usage-field-hint">
                                <i class="bi bi-telephone"></i>
                                Contact number of the receiver.
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Additional Notes --}}
                <div class="usage-form-section usage-remarks-section">
                    <div class="usage-section-title">
                        <i class="bi bi-chat-left-text"></i>
                        Additional Notes
                        <span class="usage-optional-label">Optional</span>
                    </div>

                    <div class="usage-field usage-field-full">
                        <label for="remarks">Remarks</label>

                        <textarea
                            name="remarks"
                            id="remarks"
                            rows="4"
                            placeholder="Add any relevant notes, handover details, or additional information..."
                            class="@error('remarks') usage-input-error @enderror">{{ old('remarks') }}</textarea>

                        @error('remarks')
                        <div class="usage-error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Information Note --}}
                <div class="usage-info-banner">
                    <div class="usage-info-banner-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <strong>Inventory status update</strong>
                        <p>After issuing, this device will be marked as In Use and removed from available warehouse stock.</p>
                    </div>
                </div>

            </div>

            {{-- Footer Actions --}}
            <div class="usage-form-footer">
                <a href="{{ url('/usage-infos') }}" class="usage-btn-cancel">
                    <i class="bi bi-x-circle"></i>
                    Cancel
                </a>

                <button type="submit" class="usage-btn-submit">
                    <i class="bi bi-box-arrow-up-right"></i>
                    Issue Device
                    <i class="bi bi-arrow-right usage-submit-arrow"></i>
                </button>
            </div>

        </form>
    </div>

</div>

<style>
    /* =========================================
   USAGE ISSUE PAGE
========================================= */

    .isp-usage-create-page {
        width: 100%;
        padding: 28px 4px 40px;
        color: #243247;
        font-family: inherit;
    }

    /* Page Heading */
    .usage-page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .usage-heading-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .usage-heading-icon {
        width: 54px;
        height: 54px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
        background: #e9f1ff;
        border: 1px solid #d9e7ff;
        border-radius: 15px;
        font-size: 23px;
    }

    .usage-eyebrow {
        color: #6b86a8;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.4px;
        margin-bottom: 5px;
    }

    .usage-page-heading h2 {
        font-size: 25px;
        font-weight: 750;
        letter-spacing: -0.6px;
        color: #172b4d;
        margin: 0 0 6px;
    }

    .usage-page-heading p {
        color: #718096;
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

    /* Back Link */
    .usage-back-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 43px;
        padding: 10px 16px;
        background: #fff;
        border: 1px solid #dce4ef;
        border-radius: 10px;
        color: #52647b;
        text-decoration: none;
        font-size: 12px;
        font-weight: 650;
        transition: all .2s ease;
    }

    .usage-back-link:hover {
        background: #f8fbff;
        border-color: #a9c6f5;
        color: #2563eb;
        transform: translateY(-1px);
    }

    /* Validation Alert */
    .usage-validation-alert {
        display: flex;
        gap: 12px;
        padding: 17px 20px;
        background: #fff7f7;
        border: 1px solid #f5c8ce;
        border-radius: 12px;
        margin-bottom: 22px;
        color: #9f2638;
    }

    .usage-alert-icon {
        font-size: 19px;
        padding-top: 1px;
    }

    .usage-validation-alert strong {
        font-size: 13px;
        font-weight: 700;
    }

    .usage-validation-alert ul {
        margin: 8px 0 0;
        padding-left: 18px;
        font-size: 12px;
        line-height: 1.7;
    }

    /* Form Card */
    .usage-form-card {
        width: 100%;
        background: #fff;
        border: 1px solid #e3eaf2;
        border-radius: 16px;
        box-shadow: 0 5px 24px rgba(27, 48, 79, .045);
        overflow: hidden;
    }

    /* Card Heading */
    .usage-form-card-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 23px 28px;
        background: linear-gradient(135deg, #ffffff 0%, #fbfdff 100%);
        border-bottom: 1px solid #eaf0f6;
    }

    .usage-card-heading-icon {
        width: 47px;
        height: 47px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #edf4ff;
        color: #2563eb;
        font-size: 20px;
    }

    .usage-card-heading-content {
        flex: 1;
        min-width: 0;
    }

    .usage-card-heading-content h4 {
        color: #1e3352;
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .usage-card-heading-content p {
        color: #8794a6;
        font-size: 12px;
        margin: 0;
    }

    .usage-required-note {
        color: #8491a3;
        font-size: 11px;
        white-space: nowrap;
    }

    .usage-required-dot {
        color: #dc3545;
        font-weight: 800;
        margin-right: 3px;
    }

    /* Form Body */
    .usage-form-body {
        padding: 28px;
    }

    .usage-form-section {
        margin-bottom: 29px;
    }

    .usage-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #304765;
        font-size: 13px;
        font-weight: 750;
        margin-bottom: 18px;
    }

    .usage-section-title>i {
        color: #3b75d9;
        font-size: 15px;
    }

    .usage-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 23px;
    }

    .usage-field {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .usage-field-full {
        width: 100%;
    }

    .usage-field label {
        color: #34445b;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .usage-star {
        color: #dc3545;
        font-weight: 800;
    }

    /* Inputs */
    .usage-field select,
    .usage-field input,
    .usage-field textarea {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #dce4ef;
        border-radius: 10px;
        background-color: #fff;
        color: #344256;
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .usage-field select,
    .usage-field input {
        height: 49px;
        padding: 0 14px;
    }

    .usage-field textarea {
        min-height: 120px;
        padding: 13px 14px;
        resize: vertical;
        line-height: 1.7;
    }

    .usage-field select:focus,
    .usage-field input:focus,
    .usage-field textarea:focus {
        outline: none;
        border-color: #80aefb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
        background-color: #fcfdff;
    }

    .usage-field select:hover,
    .usage-field input:hover,
    .usage-field textarea:hover {
        border-color: #c5d3e5;
    }

    .usage-field select option {
        color: #344256;
    }

    .usage-input-error {
        border-color: #dc3545 !important;
        background-color: #fffafa !important;
    }

    .usage-error-message {
        color: #dc3545;
        font-size: 11px;
        margin-top: 7px;
    }

    .usage-field-hint {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        color: #91a0b2;
        font-size: 11px;
        line-height: 1.6;
        margin-top: 8px;
    }

    .usage-field-hint i {
        color: #7d9bc0;
        margin-top: 1px;
    }

    /* Remarks */
    .usage-remarks-section {
        margin-bottom: 24px;
    }

    .usage-optional-label {
        color: #9aa6b5;
        background: #f2f5f9;
        border-radius: 5px;
        padding: 3px 7px;
        font-size: 9px;
        font-weight: 700;
        margin-left: 4px;
        letter-spacing: .3px;
    }

    /* Status Information */
    .usage-info-banner {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 15px 17px;
        background: #f3f8ff;
        border: 1px solid #dceaff;
        border-radius: 11px;
    }

    .usage-info-banner-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e2edff;
        color: #3974d5;
        border-radius: 9px;
        font-size: 16px;
    }

    .usage-info-banner strong {
        display: block;
        color: #31547e;
        font-size: 12px;
        font-weight: 750;
        margin-bottom: 4px;
    }

    .usage-info-banner p {
        color: #6f88a5;
        font-size: 11px;
        line-height: 1.7;
        margin: 0;
    }

    /* Form Footer */
    .usage-form-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        padding: 19px 28px;
        border-top: 1px solid #eaf0f6;
        background: #fbfcfe;
    }

    .usage-btn-cancel,
    .usage-btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 45px;
        padding: 11px 20px;
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 750;
        text-decoration: none !important;
        cursor: pointer;
        transition: all .2s ease;
    }

    .usage-btn-cancel {
        color: #53647a !important;
        background: #fff !important;
        border: 1px solid #d6dfeb !important;
    }

    .usage-btn-cancel:hover {
        color: #33465e !important;
        background: #f1f5f9 !important;
        border-color: #c4d0df !important;
    }

    .usage-btn-submit {
        color: #fff !important;
        background: linear-gradient(135deg, #3274ed, #2563eb) !important;
        border: 1px solid #2563eb !important;
        box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
    }

    .usage-btn-submit:hover {
        color: #fff !important;
        background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
        box-shadow: 0 6px 15px rgba(37, 99, 235, .23);
        transform: translateY(-1px);
    }

    .usage-submit-arrow {
        margin-left: 3px;
        transition: transform .2s ease;
    }

    .usage-btn-submit:hover .usage-submit-arrow {
        transform: translateX(3px);
    }

    /* Responsive */
    @media (max-width: 900px) {
        .isp-usage-create-page {
            padding-top: 20px;
        }

        .usage-form-body {
            padding: 23px;
        }

        .usage-page-heading h2 {
            font-size: 23px;
        }
    }

    @media (max-width: 768px) {
        .usage-page-heading {
            align-items: flex-start;
        }

        .usage-back-link {
            width: 100%;
        }

        .usage-form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .usage-form-card-heading {
            padding: 20px;
        }

        .usage-form-body {
            padding: 20px;
        }

        .usage-form-footer {
            padding: 17px 20px;
        }
    }

    @media (max-width: 480px) {
        .isp-usage-create-page {
            padding-left: 0;
            padding-right: 0;
        }

        .usage-heading-left {
            align-items: flex-start;
            gap: 12px;
        }

        .usage-heading-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            font-size: 19px;
        }

        .usage-page-heading h2 {
            font-size: 21px;
        }

        .usage-page-heading p {
            font-size: 12px;
        }

        .usage-form-card-heading {
            flex-wrap: wrap;
            gap: 11px;
        }

        .usage-card-heading-content h4 {
            font-size: 15px;
        }

        .usage-required-note {
            width: 100%;
            padding-left: 2px;
        }

        .usage-form-footer {
            flex-direction: column-reverse;
        }

        .usage-btn-cancel,
        .usage-btn-submit {
            width: 100%;
        }
    }
</style>

@endsection