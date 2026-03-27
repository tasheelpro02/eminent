<!DOCTYPE html>
<html>
<head>
    <title>Expenses Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .total { text-align: right; font-weight: bold; margin-top: 20px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header" style="text-align: center; border-bottom: 1px solid #ddd; padding-bottom: 15px; margin-bottom: 20px;">
        @if($company && $company->logo)
            <img src="{{ $company->logo }}" style="width: 70px; height: 70px; margin-bottom: 5px;">
        @endif
        <h2 style="margin: 0;">{{ $company->name ?? 'Expense Report' }}</h2>
        <p style="margin: 5px 0;">{{ $company->address_line1 }} {{ $company->city }}</p>
        <p style="margin: 5px 0; font-weight: bold;">EXPENSE REPORT</p>
        <p style="font-size: 10px; color: #666;">Generated on: {{ $date }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Category</th>
                <th>Amount (AED)</th>
                <th>Payment Mode</th>
                <th>Remark</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $exp)
                <tr>
                    <td>{{ $exp->date->format('Y-m-d') }}</td>
                    <td>{{ $exp->category->name }}</td>
                    <td>AED {{ number_format($exp->amount, 2) }}</td>
                    <td>{{ $exp->payment_mode }}</td>
                    <td>{{ $exp->remark }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Expenses: AED {{ number_format($total, 2) }}
    </div>
</body>
</html>
