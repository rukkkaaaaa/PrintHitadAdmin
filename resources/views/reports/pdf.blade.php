@php
    $sinhalaFontPath = storage_path('fonts/NotoSansSinhala-VariableFont_wdth,wght.ttf');
    $sinhalaFont = file_exists($sinhalaFontPath)
        ? base64_encode(file_get_contents($sinhalaFontPath))
        : null;
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>

    <style>
        @if($sinhalaFont)
        @font-face {
            font-family: 'NotoSinhala';
            src: url("data:font/ttf;base64,{{ $sinhalaFont }}") format("truetype");
            font-weight: normal;
            font-style: normal;
        }
        @endif

        html,
        body,
        table,
        thead,
        tbody,
        tr,
        th,
        td,
        div,
        span,
        p { font-family: 'NotoSinhala', Arial, sans-serif !important; }
        body { font-size: 10px; color: #263238; background: #fff; }
        @page { size: A4 landscape; margin: 8mm; }
        body { margin: 0; }
        h2 { margin: 0; font-size: 20px; text-align: center; }
        .report-header {
            margin: 0 0 10px;
            padding: 12px 10px 10px;
            color: #fff;
            background: #243b53;
            border-bottom: 4px solid #28a745;
        }
        .sub { margin-top: 3px; text-align: center; color: #d9e2ec; font-size: 10px; }
        .meta-table { width: 100%; margin: 0 0 12px; border-collapse: separate; border-spacing: 6px 0; }
        .meta-table td { width: 25%; padding: 7px 8px; border: 1px solid #dfe7ef; border-radius: 6px; background: #f8fafc; vertical-align: middle; }
        .meta-label { display: block; color: #68788a; font-size: 8px; text-transform: uppercase; letter-spacing: 0.4px; }
        .meta-value { display: block; margin-top: 2px; color: #243b53; font-size: 11px; font-weight: bold; }
        table.records { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #dce4ec; padding: 6px 5px; vertical-align: middle; overflow-wrap: anywhere; }
        th { background: #243b53; color: #fff; text-align: center; font-size: 8px; text-transform: uppercase; letter-spacing: 0.2px; }
        thead { display: table-header-group; }
        tbody tr { page-break-inside: avoid; break-inside: avoid; }
        tbody tr:nth-child(even) td { background: #f7f9fb; }
        tbody tr:nth-child(odd) td { background: #fff; }
        td { font-size: 9px; }
        .id-cell { text-align: center; font-weight: bold; color: #243b53; }
        .references { line-height: 1.55; }
        .reference-line { display: block; }
        .reference-label { color: #68788a; font-size: 7.5px; text-transform: uppercase; }
        .reference-value { color: #243b53; font-weight: bold; }
        .badge { display: inline-block; min-width: 58px; padding: 4px 6px; border-radius: 12px; color: #fff; text-align: center; font-size: 8px; font-weight: bold; }
        .success { background: #28a745; }
        .warning { background: #f0ad4e; }
        .muted { color: #666; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="report-header">
        <h2>{{ $title }}</h2>
        <div class="sub">{{ $periodName }} Report for {{ $periodLabel }}</div>
    </div>

    <table class="meta-table">
        <tr>
            <td>
                <span class="meta-label">{{ $periodName }}</span>
                <span class="meta-value">{{ $periodInput }}</span>
            </td>
            <td>
                <span class="meta-label">Web Combined Charge</span>
                <span class="meta-value">Rs. {{ number_format($report['total_web_combined_charge'] ?? 0, 2) }}</span>
            </td>
            <td>
                <span class="meta-label">Total Amount</span>
                <span class="meta-value">Rs. {{ number_format($report['total_amount'] ?? 0, 2) }}</span>
            </td>
            <td>
                <span class="meta-label">Total Records</span>
                <span class="meta-value">{{ $report['count'] }}</span>
            </td>
        </tr>
    </table>

    <table class="records">
        <thead>
            <tr>
                <th style="width: 5%">ID</th>
                <th style="width: 15%">Reference Numbers</th>
                <th style="width: 13%">Customer</th>
                <th style="width: 12%">Category</th>
                <th style="width: 10%">District</th>
                <th style="width: 10%">City</th>
                <th style="width: 8%">Publish Date</th>
                <th style="width: 9%">Amount</th>
                <th style="width: 9%">Payment Status</th>
                <th style="width: 9%">Payment Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['ads'] as $ad)
                <tr>
                    <td class="id-cell">{{ $ad->id }}</td>
                    <td class="references">
                        <span class="reference-line"><span class="reference-label">Lahipita:</span> <span class="reference-value">{{ $ad->lahipita_reference_number ?: '-' }}</span></span>
                        <span class="reference-line"><span class="reference-label">HitAd:</span> <span class="reference-value">{{ $ad->hitad_reference_number ?: '-' }}</span></span>
                        <span class="reference-line"><span class="reference-label">Web:</span> <span class="reference-value">{{ $ad->web_reference_number ?: '-' }}</span></span>
                    </td>
                    <td>{{ $ad->customer_name }}</td>
                    <td>{{ $ad->category_name }}</td>
                    <td>{{ $ad->district_name }}</td>
                    <td>{{ $ad->city_name }}</td>
                    <td class="text-center">{{ $ad->publish_date ? \Illuminate\Support\Carbon::parse($ad->publish_date)->format('Y-m-d') : '-' }}</td>
                    <td class="text-right">{{ is_null($ad->amount) ? '-' : 'Rs. ' . number_format($ad->amount, 2) }}</td>
                    <td class="text-center">
                        @php($status = strtolower((string) ($ad->payment_status ?? '')))
                        @if($status === 'completed')
                            <span class="badge success">Completed</span>
                        @elseif($status === 'pending')
                            <span class="badge warning">Pending</span>
                        @elseif($status === 'failed')
                            <span class="badge warning">Failed</span>
                        @else
                            <span class="muted">No Payment</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $ad->payment_date ? \Illuminate\Support\Carbon::parse($ad->payment_date)->format('Y-m-d') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="muted" style="text-align:center; padding: 14px;">No records found for this {{ strtolower($periodName) }}.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>