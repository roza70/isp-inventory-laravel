
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Device Usage Report</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1e293b;
            font-size: 9px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 19px;
            margin: 0 0 6px;
        }

        .header h2 {
            font-size: 14px;
            color: #2563eb;
            margin: 0 0 8px;
        }

        .header p {
            margin: 4px 0;
            color: #475569;
        }

        .summary {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: collapse;
        }

        .summary td {
            width: 33.33%;
            border: 1px solid #cbd5e1;
            padding: 10px;
            text-align: center;
        }

        .summary-label {
            display: block;
            color: #64748b;
            margin-bottom: 5px;
        }

        .summary-value {
            font-size: 17px;
            font-weight: bold;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .usage-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .usage-table th {
            background: #eaf1fc;
            color: #1e3a5f;
            font-weight: bold;
        }

        .usage-table th,
        .usage-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 4px;
            text-align: left;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        .usage-table th {
            font-size: 8px;
        }

        .usage-table td {
            font-size: 7.5px;
        }

        .center {
            text-align: center !important;
        }

        .receiver-name {
            font-weight: bold;
        }

        .receiver-extra {
            display: block;
            color: #64748b;
            font-size: 7px;
            margin-top: 3px;
        }

        .status {
            font-weight: bold;
        }

        .empty {
            text-align: center !important;
            padding: 20px !important;
        }

        .signatures {
            width: 100%;
            margin-top: 55px;
            page-break-inside: avoid;
        }

        .signatures td {
            width: 25%;
            text-align: center;
            vertical-align: bottom;
        }

        .signature-line {
            border-top: 1px solid #334155;
            padding-top: 7px;
            margin: 0 12px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 7px;
            margin-top: 18px;
        }
    </style>
</head>

<body>

    {{-- Report Header --}}
    <div class="header">
        <h1>ISP Inventory Management System</h1>
        <h2>Device Usage Report</h2>

        <p>
            <strong>Product:</strong>
            {{ $selectedProduct?->model_name ?? 'All Products' }}
        </p>

        <p>
            <strong>Report Period:</strong>
            @if($period === 'weekly')
                This Week
            @elseif($period === 'monthly')
                This Month
            @elseif($period === 'custom')
                {{ $startDate }} to {{ $endDate }}
            @else
                All Time
            @endif
        </p>

        <p>
            <strong>Report Date:</strong>
            {{ now()->format('d-m-Y') }}
        </p>
    </div>

    {{-- Summary --}}
    <table class="summary">
        <tr>
            <td>
                <span class="summary-label">Total Usage Records</span>
                <span class="summary-value">{{ $totalUsageRecords }}</span>
            </td>

            <td>
                <span class="summary-label">Currently In Use</span>
                <span class="summary-value">{{ $currentlyInUse }}</span>
            </td>

            <td>
                <span class="summary-label">Returned Devices</span>
                <span class="summary-value">{{ $returnedDevices }}</span>
            </td>
        </tr>
    </table>

    <div class="section-title">
        Device Assignment History
    </div>

    {{-- Usage Records --}}
    <table class="usage-table">
        <thead>
            <tr>
                <th style="width: 3%;">SL</th>
                <th style="width: 10%;">Model</th>
                <th style="width: 11%;">Serial Number</th>
                <th style="width: 11%;">MAC Address</th>
                <th style="width: 12%;">Organization</th>
                <th style="width: 14%;">Received By</th>
                <th style="width: 8%;">Issue Date</th>
                <th style="width: 8%;">Return Date</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 15%;">Remarks</th>
            </tr>
        </thead>

        <tbody>
            @forelse($usageInfos as $index => $usage)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>
                        {{ $usage->device->product->model_name ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $usage->device->serial_number ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $usage->device->mac_address ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $usage->organization->name ?? 'N/A' }}
                    </td>

                    <td>
                        <span class="receiver-name">
                            {{ $usage->received_by ?? 'N/A' }}
                        </span>

                        @if($usage->received_by_designation)
                            <span class="receiver-extra">
                                {{ $usage->received_by_designation }}
                            </span>
                        @endif

                        @if($usage->received_by_contact)
                            <span class="receiver-extra">
                                {{ $usage->received_by_contact }}
                            </span>
                        @endif
                    </td>

                    <td>
                        {{ $usage->issue_date?->format('d-m-Y') ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $usage->return_date?->format('d-m-Y') ?? 'Not Returned' }}
                    </td>

                    <td class="status">
                        {{ $usage->return_date ? 'Returned' : 'In Use' }}
                    </td>

                    <td>
                        {{ $usage->remarks ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="empty">
                        No usage records found for the selected filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Approval Signatures --}}
    <table class="signatures">
        <tr>
            <td>
                <div class="signature-line">Prepared By</div>
            </td>

            <td>
                <div class="signature-line">Checked By</div>
            </td>

            <td>
                <div class="signature-line">Recommended By</div>
            </td>

            <td>
                <div class="signature-line">Approved By</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        ISP Inventory Management System — Device Usage Report
    </div>

</body>
</html>
