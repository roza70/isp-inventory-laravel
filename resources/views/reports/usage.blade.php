<x-app-layout>
  <x-slot name="header">
    <div class="report-page-heading">
      <h2 class="fw-semibold fs-4 mb-1">Usage Report</h2>
      <p class="text-muted mb-0">Product-wise device issue and return history.</p>
    </div>
  </x-slot>

  <section class="report-page report-usage-page">
    <div class="report-container">


      {{-- Report Filters --}}
      <form action="{{ route('reports.usage') }}"
        method="GET"
        class="usage-report-filters print-controls">

        <div class="row g-3 align-items-end">

          <div class="col-lg-4 col-md-6">
            <label for="product_id" class="form-label fw-semibold">
              Product
            </label>

            <select name="product_id" id="product_id" class="form-select">
              <option value="">All Products</option>

              @foreach($products as $product)
              <option value="{{ $product->id }}"
                {{ request('product_id') == $product->id ? 'selected' : '' }}>
                {{ $product->model_name }}
              </option>
              @endforeach
            </select>
          </div>

          <div class="col-lg-4 col-md-6">
            <label for="period" class="form-label fw-semibold">
              Report Period
            </label>

            <select name="period" id="period" class="form-select">
              <option value="all" {{ $period === 'all' ? 'selected' : '' }}>
                All Time
              </option>

              <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>
                Weekly
              </option>

              <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>
                Monthly
              </option>

              <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>
                Custom Date Range
              </option>
            </select>
          </div>

          <div class="col-lg-2 col-md-6 custom-date-field">
            <label for="start_date" class="form-label fw-semibold">
              Start Date
            </label>

            <input type="date"
              name="start_date"
              id="start_date"
              class="form-control"
              value="{{ request('start_date') }}">
          </div>

          <div class="col-lg-2 col-md-6 custom-date-field">
            <label for="end_date" class="form-label fw-semibold">
              End Date
            </label>

            <input type="date"
              name="end_date"
              id="end_date"
              class="form-control"
              value="{{ request('end_date') }}">
          </div>

        </div>

        <div class="usage-filter-actions">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-funnel me-2" aria-hidden="true"></i>
            Apply Filters
          </button>

          <a href="{{ route('reports.usage') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-counterclockwise me-2"
              aria-hidden="true"></i>
            Reset Filters
          </a>
        </div>

      </form>

      {{-- Report Header --}}
      <header class="report-header">

        <span class="report-eyebrow">
          <i class="bi bi-arrow-left-right me-2" aria-hidden="true"></i>
          Device activity report
        </span>

        <h1>ISP Inventory Management System</h1>
        <h2>Device Usage Report</h2>

        <p class="mb-1 fw-semibold">
          Product: {{ $selectedProduct?->model_name ?? 'All Products' }}
        </p>

        <p class="report-date">
          <i class="bi bi-calendar3 me-2" aria-hidden="true"></i>
          Report date: {{ now()->format('d-m-Y') }}
        </p>

        <p class="report-date">
          Period:

          @if($period === 'weekly')
          This Week
          @elseif($period === 'monthly')
          This Month
          @elseif($period === 'custom')
          {{ request('start_date') }} to {{ request('end_date') }}
          @else
          All Time
          @endif
        </p>

      </header>

      {{-- Summary Cards --}}
      <div class="report-summary usage-summary"
        aria-label="Usage report totals">

        <div class="summary-box">
          <span class="summary-label">Total usage records</span>
          <strong class="summary-value">{{ $totalUsageRecords }}</strong>
        </div>

        <div class="summary-box summary-box-primary">
          <span class="summary-label">Currently in use</span>
          <strong class="summary-value">{{ $currentlyInUse }}</strong>
        </div>

        <div class="summary-box">
          <span class="summary-label">Returned devices</span>
          <strong class="summary-value">{{ $returnedDevices }}</strong>
        </div>

      </div>

      {{-- Report Actions --}}
      <div class="report-toolbar print-controls">

        <p class="report-table-caption mb-0">
          Device assignment history
        </p>

        <div class="d-flex gap-2 flex-wrap">

          <button type="button"
            onclick="window.print()"
            class="btn btn-primary">
            <i class="bi bi-printer me-2" aria-hidden="true"></i>
            Print Report
          </button>
          <a href="{{ route('reports.usage.download', request()->query()) }}"
            class="btn btn-success">
            <i class="bi bi-download me-2" aria-hidden="true"></i>
            Download PDF
          </a>

        </div>
      </div>

      {{-- Usage Report Table --}}
      <div class="report-table-wrapper"
        role="region"
        aria-label="Device usage records; scroll horizontally to view all columns"
        tabindex="0">

        <table class="report-table report-usage-table">

          <thead>
            <tr>
              <th scope="col" class="usage-index">SL</th>
              <th scope="col" class="usage-model">Model</th>
              <th scope="col" class="usage-serial">Serial Number</th>
              <th scope="col" class="usage-mac">MAC Address</th>
              <th scope="col" class="usage-organization">Organization</th>
              <th scope="col" class="usage-receiver">Received By</th>
              <th scope="col" class="usage-date">Issue Date</th>
              <th scope="col" class="usage-date">Return Date</th>
              <th scope="col" class="usage-status">Status</th>
              <th scope="col" class="usage-remarks">Remarks</th>
            </tr>
          </thead>

          <tbody>
            @forelse ($usageInfos as $index => $usage)

            <tr>
              <td class="text-muted">
                {{ $index + 1 }}
              </td>

              <td class="fw-semibold">
                {{ $usage->device->product->model_name ?? 'N/A' }}
              </td>

              <td class="identifier-cell">
                {{ $usage->device->serial_number ?? 'N/A' }}
              </td>

              <td class="identifier-cell">
                {{ $usage->device->mac_address ?? 'N/A' }}
              </td>

              <td class="organization-cell">
                {{ $usage->organization->name ?? 'N/A' }}
              </td>

              <td class="receiver-cell">
                <div class="receiver-details">
                  <strong>
                    {{ $usage->received_by ?? 'N/A' }}
                  </strong>

                  @if($usage->received_by_designation)
                  <span>
                    {{ $usage->received_by_designation }}
                  </span>
                  @endif

                  @if($usage->received_by_contact)
                  <span>
                    {{ $usage->received_by_contact }}
                  </span>
                  @endif
                </div>
              </td>

              <td class="date-cell">
                {{ $usage->issue_date?->format('d-m-Y') ?? 'N/A' }}
              </td>

              <td class="date-cell">
                {{ $usage->return_date?->format('d-m-Y') ?? 'Not Returned' }}
              </td>

              <td>
                <span class="report-status {{ $usage->return_date ? 'report-status-returned' : 'report-status-active' }}">
                  <span class="status-dot" aria-hidden="true"></span>
                  {{ $usage->return_date ? 'Returned' : 'In Use' }}
                </span>
              </td>

              <td class="remarks-cell">
                {{ $usage->remarks ?? '-' }}
              </td>
            </tr>

            @empty

            <tr>
              <td colspan="10" class="report-empty-state">
                <span class="empty-state-icon">
                  <i class="bi bi-inbox" aria-hidden="true"></i>
                </span>

                <strong>No usage records found</strong>

                <span>
                  No records match the selected product and reporting period.
                </span>
              </td>
            </tr>

            @endforelse
          </tbody>

        </table>
      </div>

      {{-- Report Approval Signatures --}}
      <footer class="signature-section" aria-label="Report approvals">

        <div class="signature-box">
          <div class="signature-line">Prepared By</div>
        </div>

        <div class="signature-box">
          <div class="signature-line">Checked By</div>
        </div>

        <div class="signature-box">
          <div class="signature-line">Recommended By</div>
        </div>

        <div class="signature-box">
          <div class="signature-line">Approved By</div>
        </div>

      </footer>

    </div>
  </section>

  <style>
    .usage-report-filters {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 24px;
      margin-bottom: 24px;
    }

    .usage-report-filters .form-label {
      color: #334155;
      font-size: 14px;
      margin-bottom: 8px;
    }

    .usage-report-filters .form-control,
    .usage-report-filters .form-select {
      width: 100%;
      min-width: 0;
      min-height: 46px;
      font-size: 14px;
    }

    .usage-filter-actions {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
      margin-top: 20px;
    }

    .usage-filter-actions .btn {
      min-height: 44px;
      padding: 10px 20px;
      white-space: nowrap;
    }

    @media (max-width: 576px) {
      .usage-report-filters {
        padding: 16px;
      }

      .usage-filter-actions {
        flex-direction: column;
        align-items: stretch;
      }

      .usage-filter-actions .btn {
        width: 100%;
      }
    }

    .usage-report-filters .form-label {
      color: #334155;
      font-size: 13px;
      margin-bottom: 7px;
    }

    .usage-report-filters .form-control,
    .usage-report-filters .form-select {
      min-height: 42px;
    }

    .usage-report-filters button {
      min-height: 42px;
      white-space: nowrap;
    }

    /* Usage Report Table */
    .report-usage-table {
      width: 100%;
      min-width: 1450px;
      table-layout: auto;
    }

    .report-usage-table th {
      white-space: nowrap;
      font-size: 11px;
      vertical-align: middle;
    }

    .usage-index {
      min-width: 45px;
    }

    .usage-model {
      min-width: 130px;
    }

    .usage-serial,
    .usage-mac {
      min-width: 145px;
    }

    .usage-organization {
      min-width: 155px;
    }

    .usage-receiver,
    .receiver-cell {
      min-width: 165px;
      width: 165px;
    }

    .receiver-cell {
      line-height: 1.5;
      overflow-wrap: anywhere;
      vertical-align: middle;
    }

    .receiver-details {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .receiver-details strong {
      font-weight: 600;
    }

    .receiver-details span {
      font-size: 11px;
      color: #64748b;
    }

    .usage-date {
      min-width: 105px;
      width: 105px;
    }

    .usage-status {
      min-width: 95px;
    }

    .usage-remarks {
      min-width: 130px;
    }

    /* Print Layout */
    @media print {
      @page {
        size: A4 landscape;
        margin: 10mm;
      }

      .print-controls {
        display: none !important;
      }

      .report-page {
        padding: 0 !important;
      }

      .report-container {
        width: 100% !important;
        max-width: 100% !important;
      }

      .report-table-wrapper {
        overflow: visible !important;
      }

      .report-usage-table {
        width: 100% !important;
        min-width: 0 !important;
        table-layout: fixed;
        font-size: 8px;
      }

      .report-usage-table th,
      .report-usage-table td {
        padding: 4px 3px !important;
        overflow-wrap: anywhere;
        font-size: 8px;
      }

      .receiver-details span {
        font-size: 7px;
      }

      .signature-section {
        page-break-inside: avoid;
      }
    }

    /* Prevent filter dropdown overlap */
    .usage-report-filters .row {
      row-gap: 16px;
    }

    .usage-report-filters .row>div {
      min-width: 0;
    }

    .usage-report-filters #product_id,
    .usage-report-filters #period {
      display: block;
      width: 100% !important;
      min-width: 0 !important;
      max-width: 100%;
      box-sizing: border-box;
    }

    @media (max-width: 767px) {

      .usage-report-filters #product_id,
      .usage-report-filters #period {
        width: 100% !important;
      }
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const period = document.getElementById('period');
      const dateFields = document.querySelectorAll('.custom-date-field');
      const startDate = document.getElementById('start_date');
      const endDate = document.getElementById('end_date');

      function toggleCustomDates() {
        const isCustom = period.value === 'custom';

        dateFields.forEach(function(field) {
          field.style.display = isCustom ? '' : 'none';
        });

        startDate.required = isCustom;
        endDate.required = isCustom;
      }

      period.addEventListener('change', toggleCustomDates);
      toggleCustomDates();
    });
  </script>

</x-app-layout>