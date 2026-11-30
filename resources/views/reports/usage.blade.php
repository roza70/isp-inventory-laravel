<x-app-layout>
  <x-slot name="header">
    <div class="report-page-heading">
      <h2 class="fw-semibold fs-4 mb-1">Usage Report</h2>
      <p class="text-muted mb-0">Device issue and return history by organization.</p>
    </div>
  </x-slot>

  <section class="report-page report-usage-page">
    <div class="report-container">
      <header class="report-header">
        <span class="report-eyebrow"><i class="bi bi-arrow-left-right me-2" aria-hidden="true"></i>Device activity report</span>
        <h1>ISP Inventory Management System</h1>
        <h2>Device Usage Report</h2>
        <p class="report-date"><i class="bi bi-calendar3 me-2" aria-hidden="true"></i>Report date: {{ now()->format('d-m-Y') }}</p>
      </header>

      <div class="report-summary usage-summary" aria-label="Usage report totals">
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

      <div class="report-toolbar print-controls">
        <p class="report-table-caption mb-0">Device assignment history</p>
        <button type="button" onclick="window.print()" class="btn btn-primary">
          <i class="bi bi-printer me-2" aria-hidden="true"></i>Print report
        </button>
      </div>

      <div class="report-table-wrapper" role="region" aria-label="Device usage records; scroll horizontally to view all columns" tabindex="0">
        <table class="report-table report-usage-table">
          <thead>
            <tr>
              <th scope="col" class="usage-index">SL</th>
              <th scope="col" class="usage-model">Model</th>
              <th scope="col" class="usage-serial">Serial number</th>
              <th scope="col" class="usage-mac">MAC address</th>
              <th scope="col" class="usage-organization">Organization</th>
              <th scope="col" class="usage-date">Issue date</th>
              <th scope="col" class="usage-date">Return date</th>
              <th scope="col" class="usage-status">Status</th>
              <th scope="col" class="usage-remarks">Remarks</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($usageInfos as $index => $usage)
              <tr>
                <td class="text-muted">{{ $index + 1 }}</td>
                <td class="fw-semibold">{{ $usage->device->product->model_name ?? 'N/A' }}</td>
                <td class="identifier-cell">{{ $usage->device->serial_number ?? 'N/A' }}</td>
                <td class="identifier-cell">{{ $usage->device->mac_address ?? 'N/A' }}</td>
                <td class="organization-cell">{{ $usage->organization->name ?? 'N/A' }}</td>
                <td class="date-cell">{{ $usage->issue_date?->format('d-m-Y') ?? 'N/A' }}</td>
                <td class="date-cell">{{ $usage->return_date?->format('d-m-Y') ?? 'Not Returned' }}</td>
                <td>
                  <span class="report-status {{ $usage->return_date ? 'report-status-returned' : 'report-status-active' }}">
                    <span class="status-dot" aria-hidden="true"></span>{{ $usage->return_date ? 'Returned' : 'In Use' }}
                  </span>
                </td>
                <td class="remarks-cell">{{ $usage->remarks ?? '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="report-empty-state">
                  <span class="empty-state-icon"><i class="bi bi-inbox" aria-hidden="true"></i></span>
                  <strong>No usage records found</strong>
                  <span>There are no device assignments or returns to display.</span>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <footer class="signature-section" aria-label="Report approvals">
        <div class="signature-box"><div class="signature-line">Prepared By</div></div>
        <div class="signature-box"><div class="signature-line">Checked By</div></div>
        <div class="signature-box"><div class="signature-line">Recommended By</div></div>
        <div class="signature-box"><div class="signature-line">Approved By</div></div>
      </footer>
    </div>
  </section>

  <style>
    @media print {
      @page { size: A4 landscape; margin: 10mm; }
    }
  </style>
</x-app-layout>
