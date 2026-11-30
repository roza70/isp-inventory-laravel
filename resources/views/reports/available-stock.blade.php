<x-app-layout>
  <x-slot name="header">
    <div class="report-page-heading">
      <h2 class="fw-semibold fs-4 mb-1">Available Stock Report</h2>
      <p class="text-muted mb-0">Current available inventory by product and condition.</p>
    </div>
  </x-slot>

  <section class="report-page report-stock-page">
    <div class="report-container">
      <header class="report-header">
        <span class="report-eyebrow"><i class="bi bi-box-seam me-2" aria-hidden="true"></i>Inventory report</span>
        <h1>ISP Inventory Management System</h1>
        <h2>Available Stock Report</h2>
        <p class="report-date"><i class="bi bi-calendar3 me-2" aria-hidden="true"></i>Report date: {{ now()->format('d-m-Y') }}</p>
      </header>

      <div class="report-summary stock-summary" aria-label="Available stock totals">
        <div class="summary-box">
          <span class="summary-label">New stock</span>
          <strong class="summary-value">{{ $totalNew }}</strong>
        </div>
        <div class="summary-box">
          <span class="summary-label">Old stock</span>
          <strong class="summary-value">{{ $totalOld }}</strong>
        </div>
        <div class="summary-box summary-box-primary">
          <span class="summary-label">Total available</span>
          <strong class="summary-value">{{ $totalQuantity }}</strong>
        </div>
      </div>

      <div class="report-toolbar print-controls">
        <p class="report-table-caption mb-0">Available quantity by product</p>
        <button type="button" onclick="window.print()" class="btn btn-primary">
          <i class="bi bi-printer me-2" aria-hidden="true"></i>Print report
        </button>
      </div>

      <div class="report-table-wrapper" role="region" aria-label="Available stock by product" tabindex="0">
        <table class="report-table report-stock-table">
          <thead>
            <tr>
              <th scope="col" class="stock-index">SL</th>
              <th scope="col" class="stock-model">Model name</th>
              <th scope="col" class="numeric-column">New</th>
              <th scope="col" class="numeric-column">Old</th>
              <th scope="col" class="numeric-column">Total</th>
              <th scope="col" class="stock-remarks">Remarks</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($stockSummary as $index => $summary)
              <tr>
                <td class="text-muted">{{ $index + 1 }}</td>
                <td class="fw-semibold product-name">{{ $summary['product']->model_name }}</td>
                <td class="numeric-column">{{ $summary['new_quantity'] }}</td>
                <td class="numeric-column">{{ $summary['old_quantity'] }}</td>
                <td class="numeric-column fw-semibold">{{ $summary['total_quantity'] }}</td>
                <td class="remarks-cell">{{ $summary['remarks'] ?: '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="report-empty-state">
                  <span class="empty-state-icon"><i class="bi bi-inbox" aria-hidden="true"></i></span>
                  <strong>No available stock found</strong>
                  <span>There are no available stock records to display.</span>
                </td>
              </tr>
            @endforelse
          </tbody>
          <tfoot>
            <tr>
              <th colspan="2" scope="row">Grand total</th>
              <td class="numeric-column">{{ $totalNew }}</td>
              <td class="numeric-column">{{ $totalOld }}</td>
              <td class="numeric-column">{{ $totalQuantity }}</td>
              <td aria-hidden="true">—</td>
            </tr>
          </tfoot>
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
      @page { size: A4 portrait; margin: 15mm; }
    }
  </style>
</x-app-layout>
