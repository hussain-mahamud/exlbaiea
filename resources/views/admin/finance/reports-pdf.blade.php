<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Financial Report — EXLBAIEA</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #1a5276; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #1a5276; font-size: 18px; margin: 0 0 5px; }
        .header p { color: #666; font-size: 10px; margin: 0; }
        .summary { display: flex; gap: 20px; margin-bottom: 20px; }
        .summary-box { flex: 1; border: 1px solid #ddd; border-radius: 6px; padding: 12px; text-align: center; }
        .summary-box .label { font-size: 9px; text-transform: uppercase; color: #666; margin-bottom: 4px; }
        .summary-box .value { font-size: 16px; font-weight: bold; }
        .income { color: #16a34a; }
        .expense { color: #dc2626; }
        .balance { color: #1a5276; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #1a5276; color: white; padding: 8px 10px; text-align: left; font-size: 10px; }
        td { padding: 7px 10px; border-bottom: 1px solid #f0f0f0; font-size: 10px; }
        tr:nth-child(even) td { background: #f9f9f9; }
        .section-title { font-size: 13px; font-weight: bold; color: #1a5276; margin: 20px 0 10px; border-left: 3px solid #d4ac0d; padding-left: 8px; }
        .footer { text-align: center; margin-top: 30px; padding-top: 15px; border-top: 1px solid #eee; color: #999; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Exotic Birds and Animal Import Export Society</h1>
        <p>EXLBAIEA — Financial Report</p>
        <p>Period: {{ $date_from }} to {{ $date_to }} &nbsp;|&nbsp; Generated: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <div class="summary">
        <div class="summary-box">
            <div class="label">Total Income</div>
            <div class="value income">৳{{ number_format($total_income, 2) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Total Expense</div>
            <div class="value expense">৳{{ number_format($total_expense, 2) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Net Balance</div>
            <div class="value balance">৳{{ number_format($balance, 2) }}</div>
        </div>
    </div>

    <div class="section-title">Income Records</div>
    <table>
        <thead>
            <tr>
                <th>Date</th><th>Category</th><th>Description</th><th style="text-align:right">Amount (৳)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($income_records as $record)
                <tr>
                    <td>{{ $record->date->format('d M Y') }}</td>
                    <td>{{ $record->category?->name ?? '-' }}</td>
                    <td>{{ $record->description ?? '-' }}</td>
                    <td style="text-align:right">{{ number_format($record->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center; color:#999">No income records found</td></tr>
            @endforelse
            <tr>
                <td colspan="3" style="text-align:right; font-weight:bold; background:#f0fdf4">Total Income</td>
                <td style="text-align:right; font-weight:bold; background:#f0fdf4; color:#16a34a">{{ number_format($total_income, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Expense Records</div>
    <table>
        <thead>
            <tr>
                <th>Date</th><th>Category</th><th>Description</th><th style="text-align:right">Amount (৳)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expense_records as $record)
                <tr>
                    <td>{{ $record->date->format('d M Y') }}</td>
                    <td>{{ $record->category?->name ?? '-' }}</td>
                    <td>{{ $record->description ?? '-' }}</td>
                    <td style="text-align:right">{{ number_format($record->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center; color:#999">No expense records found</td></tr>
            @endforelse
            <tr>
                <td colspan="3" style="text-align:right; font-weight:bold; background:#fff1f2">Total Expense</td>
                <td style="text-align:right; font-weight:bold; background:#fff1f2; color:#dc2626">{{ number_format($total_expense, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        This is a computer-generated report. &copy; {{ date('Y') }} EXLBAIEA. All rights reserved.
    </div>
</body>
</html>
