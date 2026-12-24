@extends('layouts.app')

@section('content')

@php
$oldDevices = old('devices', []);
$oldQuantity = max(1, min(500, (int) old('quantity', count($oldDevices) ?: 1)));
@endphp

<div class="isp-devices-page">

  {{-- Page Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h2 class="mb-1">Device Entry / Batch Receiving</h2>
      <p class="text-muted mb-0">
        Record new inventory batches for existing product models.
        Each received device will be registered separately in the inventory.
      </p>
    </div>

    <a href="{{ route('devices.index') }}" class="btn btn-light border">
      <i class="bi bi-arrow-left me-1"></i> Back to Devices
    </a>
  </div>

  {{-- Validation Errors --}}
  @if ($errors->any())
  <div class="alert alert-danger">
    <strong>Please check the following errors:</strong>
    <ul class="mb-0 mt-2">
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <form action="{{ route('devices.store') }}" method="POST">
    @csrf

    {{-- Batch Information --}}
    <div class="card border-0 shadow-sm mb-4">

      <div class="card-header bg-white border-bottom py-3">
        <h5 class="mb-0">
          <i class="bi bi-box-seam text-primary me-2"></i>
          Batch Information
        </h5>
        <small class="text-muted">
          Common receiving information for this batch.
        </small>
      </div>

      <div class="card-body p-4">
        <div class="row g-3">

          {{-- Device Type --}}
          <div class="col-md-6">
            <label for="device_type" class="form-label fw-semibold">
              Device Type <span class="text-danger">*</span>
            </label>

            <select
              name="device_type"
              id="device_type"
              class="form-select"
              required>
              <option value="">Select Device Type</option>

              @foreach ($deviceTypes as $type)
              <option
                value="{{ $type }}"
                {{ old('device_type') === $type ? 'selected' : '' }}>
                {{ $type }}
              </option>
              @endforeach
            </select>
          </div>

          {{-- Product Model --}}
          <div class="col-md-6">
            <label for="product_id" class="form-label fw-semibold">
              Product Model <span class="text-danger">*</span>
            </label>

            <select
              name="product_id"
              id="product_id"
              class="form-select"
              required>
              <option value="">Select Product Model</option>

              @foreach ($products as $product)
              <option
                value="{{ $product->id }}"
                data-type="{{ $product->type }}"
                {{ (string) old('product_id') === (string) $product->id ? 'selected' : '' }}>
                {{ $product->brand }} - {{ $product->model_name }}
              </option>
              @endforeach
            </select>

            <small class="text-muted">
              Select an existing model from Product Master.
            </small>
          </div>

          {{-- Condition --}}
          <div class="col-md-6">
            <label for="condition" class="form-label fw-semibold">
              Condition <span class="text-danger">*</span>
            </label>

            <select
              name="condition"
              id="condition"
              class="form-select"
              required>
              <option value="">Select Condition</option>

              <option value="new" {{ old('condition') === 'new' ? 'selected' : '' }}>
                New
              </option>

              <option value="old" {{ old('condition') === 'old' ? 'selected' : '' }}>
                Old
              </option>
            </select>
          </div>

          {{-- Quantity --}}
          <div class="col-md-6">
            <label for="quantity" class="form-label fw-semibold">
              Quantity in Pcs
            </label>

            <input
              type="number"
              name="quantity"
              id="quantity"
              class="form-control"
              min="1"
              max="500"
              value="{{ old('quantity', 1) }}"
              placeholder="Default: 1">

            <small class="text-muted">
              Optional. Leave empty for a single device. Maximum 500 devices.
            </small>
          </div>

          {{-- Received From --}}
          <div class="col-md-6">
            <label for="received_from" class="form-label fw-semibold">
              Received From
            </label>

            <input
              type="text"
              name="received_from"
              id="received_from"
              class="form-control"
              value="{{ old('received_from') }}"
              placeholder="Enter supplier or source name (optional)"
              maxlength="255">
          </div>

          {{-- Organization --}}
          <div class="col-md-6">
            <label for="organization_id" class="form-label fw-semibold">
              Organization
            </label>

            <select
              name="organization_id"
              id="organization_id"
              class="form-select">
              <option value="">Select Organization (Optional)</option>

              @foreach ($organizations as $organization)
              <option
                value="{{ $organization->id }}"
                {{ (string) old('organization_id') === (string) $organization->id ? 'selected' : '' }}>
                {{ $organization->name }}
              </option>
              @endforeach
            </select>
          </div>

          {{-- Contact Number --}}
          <div class="col-md-6">
            <label for="contact_number" class="form-label fw-semibold">
              Contact Number
            </label>

            <input
              type="text"
              name="contact_number"
              id="contact_number"
              class="form-control"
              value="{{ old('contact_number') }}"
              placeholder="Enter contact number (optional)"
              maxlength="30">
          </div>

          {{-- Warehouse --}}
          <div class="col-md-6">
            <label for="warehouse_id" class="form-label fw-semibold">
              Warehouse
            </label>

            <select
              name="warehouse_id"
              id="warehouse_id"
              class="form-select">
              <option value="">Select Warehouse (Optional)</option>

              @foreach ($warehouses as $warehouse)
              <option
                value="{{ $warehouse->id }}"
                {{ (string) old('warehouse_id') === (string) $warehouse->id ? 'selected' : '' }}>
                {{ $warehouse->name }}
              </option>
              @endforeach
            </select>
          </div>

          {{-- Receipt Date --}}
          <div class="col-md-6">
            <label for="received_date" class="form-label fw-semibold">
              Receipt Date <span class="text-danger">*</span>
            </label>

            <input
              type="date"
              name="received_date"
              id="received_date"
              class="form-control"
              value="{{ old('received_date', date('Y-m-d')) }}"
              required>
          </div>

          {{-- Remarks --}}
          <div class="col-12">
            <label for="remarks" class="form-label fw-semibold">
              Remarks
            </label>

            <textarea
              name="remarks"
              id="remarks"
              class="form-control"
              rows="3"
              placeholder="Enter batch remarks (optional)">{{ old('remarks') }}</textarea>
          </div>

        </div>
      </div>
    </div>

    {{-- Individual Device Identification --}}
    <div class="card border-0 shadow-sm mb-4">

      <div class="card-header bg-white border-bottom py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="mb-1">
              <i class="bi bi-upc-scan text-primary me-2"></i>
              Individual Device Identification
            </h5>

            <small class="text-muted">
              Enter a Serial Number or MAC Address for each device.
            </small>
          </div>

          <span class="badge bg-primary-subtle text-primary px-3 py-2">
            <span id="device-row-count">{{ $oldQuantity }}</span> Devices
          </span>
        </div>
      </div>

      <div class="card-body p-4">

        <div class="alert alert-info py-2">
          <i class="bi bi-info-circle me-1"></i>
          Each row represents one individual device. At least one identifier
          (Serial Number or MAC Address) is required per row.
        </div>

        <div id="device-identification-rows">

          @for ($i = 0; $i < $oldQuantity; $i++)
            <div class="row g-3 align-items-end mb-3 device-identification-row">

            <div class="col-md-2">
              <label class="form-label fw-semibold">
                Device #{{ $i + 1 }}
              </label>
            </div>

            <div class="col-md-5">
              <label class="form-label">Serial Number</label>

              <input
                type="text"
                name="devices[{{ $i }}][serial_number]"
                class="form-control"
                value="{{ old("devices.$i.serial_number") }}"
                maxlength="255"
                placeholder="Enter Serial Number">
            </div>

            <div class="col-md-5">
              <label class="form-label">MAC Address</label>

              <input
                type="text"
                name="devices[{{ $i }}][mac_address]"
                class="form-control"
                value="{{ old("devices.$i.mac_address") }}"
                maxlength="255"
                placeholder="Enter MAC Address">
            </div>

        </div>
        @endfor

      </div>
    </div>
</div>

{{-- Form Actions --}}
<div class="d-flex flex-wrap justify-content-end gap-2 mb-4">

  <a href="{{ route('devices.index') }}" class="btn btn-light border px-4">
    Cancel
  </a>

  <button type="submit" class="btn btn-primary px-4">
    <i class="bi bi-check-circle me-1"></i>
    Receive Devices
  </button>

</div>

</form>
</div>

{{-- Batch Form JavaScript --}}
<script>
  document.addEventListener('DOMContentLoaded', function() {

    const typeSelect = document.getElementById('device_type');
    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity');
    const rowsContainer = document.getElementById('device-identification-rows');
    const rowCount = document.getElementById('device-row-count');

    // Keep the original Product Master options.
    const allProductOptions = Array.from(productSelect.options).slice(1);

    function filterProducts() {

      const selectedType = typeSelect.value;
      const previousProduct = productSelect.value;

      productSelect.innerHTML = '';

      const placeholder = document.createElement('option');
      placeholder.value = '';
      placeholder.textContent = 'Select Product Model';
      productSelect.appendChild(placeholder);

      allProductOptions.forEach(function(option) {

        // Show all products if Device Type is not selected.
        // Otherwise show only matching product types.
        if (
          selectedType === '' ||
          option.dataset.type === selectedType
        ) {
          productSelect.appendChild(option.cloneNode(true));
        }
      });

      const matchingProduct = Array.from(productSelect.options)
        .find(option => option.value === previousProduct);

      if (matchingProduct) {
        productSelect.value = previousProduct;
      } else {
        productSelect.value = '';
      }
    }

    function createDeviceRow(index) {

      const row = document.createElement('div');

      row.className = 'row g-3 align-items-end mb-3 device-identification-row';

      row.innerHTML = `
            <div class="col-md-2">
                <label class="form-label fw-semibold">
                    Device #${index + 1}
                </label>
            </div>

            <div class="col-md-5">
                <label class="form-label">Serial Number</label>

                <input
                    type="text"
                    name="devices[${index}][serial_number]"
                    class="form-control"
                    maxlength="255"
                    placeholder="Enter Serial Number"
                >
            </div>

            <div class="col-md-5">
                <label class="form-label">MAC Address</label>

                <input
                    type="text"
                    name="devices[${index}][mac_address]"
                    class="form-control"
                    maxlength="255"
                    placeholder="Enter MAC Address"
                >
            </div>
        `;

      return row;
    }

    function updateDeviceRows() {

      let quantity = parseInt(quantityInput.value, 10);

      if (!Number.isInteger(quantity) || quantity < 1) {
        quantity = 1;
      }

      if (quantity > 500) {
        quantity = 500;
        quantityInput.value = 500;
      }

      let currentRows = Array.from(
        rowsContainer.querySelectorAll('.device-identification-row')
      );

      // Remove extra rows.
      while (currentRows.length > quantity) {
        currentRows.pop().remove();
      }

      // Add missing rows.
      while (currentRows.length < quantity) {
        const newRow = createDeviceRow(currentRows.length);
        rowsContainer.appendChild(newRow);
        currentRows.push(newRow);
      }

      // Keep row numbering and input names correct.
      currentRows.forEach(function(row, index) {

        const title = row.querySelector('.col-md-2 label');
        const serialInput = row.querySelector('input[name*="[serial_number]"]');
        const macInput = row.querySelector('input[name*="[mac_address]"]');

        title.textContent = `Device #${index + 1}`;

        serialInput.name = `devices[${index}][serial_number]`;
        macInput.name = `devices[${index}][mac_address]`;
      });

      rowCount.textContent = quantity;
    }

    typeSelect.addEventListener('change', filterProducts);

    quantityInput.addEventListener('input', updateDeviceRows);
    quantityInput.addEventListener('change', updateDeviceRows);

    // Initialize the form.
    filterProducts();
    updateDeviceRows();

  });
</script>

@endsection