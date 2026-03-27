<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Global Accounting Ledger</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.6; margin: 0; padding: 20px; font-size: 10px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1e3b5e; padding-bottom: 20px; }
        .logo { max-height: 60px; margin-bottom: 10px; }
        .title { color: #1e3b5e; font-size: 24px; margin: 0 0 5px 0; text-transform: uppercase; letter-spacing: 1px; }
        
        .summary-box { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; margin-bottom: 20px; width: 100%; display: table; }
        .summary-col { display: table-cell; width: 20%; text-align: center; border-right: 1px solid #e2e8f0; vertical-align: middle; padding: 0 5px; }
        .summary-col:last-child { border-right: none; }
        .summary-label { font-size: 9px; color: #64748b; text-transform: uppercase; font-weight: bold; margin-bottom: 3px; }
        .summary-value { font-size: 14px; font-weight: bold; color: #1e293b; }
        .text-blue { color: #2563eb; }
        .text-red { color: #dc2626; }
        .text-green { color: #16a34a; }
        .text-orange { color: #ea580c; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #1e3b5e; color: white; padding: 12px 10px; text-align: left; font-size: 10px; text-transform: uppercase; font-weight: bold; }
        td { padding: 10px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) { background-color: #f8fafc; }
        
        .text-right { text-align: right; }
        .footer { text-align: center; margin-top: 30px; font-size: 9px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        .meta-info { margin-bottom: 20px; font-size: 10px; text-align: right; color: #64748b; }
    </style>
</head>
<body>

    <div class="header" style="text-align: center; border-bottom: 2px solid #1e3b5e; padding-bottom: 15px;">
        @if($company && $company->logo)
            <img src="{{ $company->logo }}" style="width: 70px; height: 70px; margin-bottom: 10px;">
        @endif
        <h1 class="title">{{ $company->name ?? 'Global Accounting Ledger' }}</h1>
        <p style="margin:0; color:#64748b; font-size: 11px;">{{ $company->address_line1 }} | {{ $company->phone }}</p>
        <p style="margin:10px 0 0 0; color:#1e3b5e; font-size: 14px; font-weight: bold; text-transform: uppercase;">Global Accounting Ledger</p>
    </div>
    
    <div class="meta-info">
        <strong>Generated On:</strong> {{ now()->format('d M Y, h:i A') }}
    </div>

    <div class="summary-box">
        <div class="summary-col">
            <div class="summary-label">Total Invoice Value</div>
            <div class="summary-value text-blue">AED {{ number_format($totalDebit, 2) }}</div>
        </div>
        <div class="summary-col">
            <div class="summary-label">Total Payments Received</div>
            <div class="summary-value text-green">AED {{ number_format($totalCredit, 2) }}</div>
        </div>
        <div class="summary-col">
            <div class="summary-label">Total Expenses</div>
            <div class="summary-value text-red">AED {{ number_format($totalExpense, 2) }}</div>
        </div>
        <div class="summary-col">
            <div class="summary-label">Net Cash Flow</div>
            <div class="summary-value {{ $netCash >= 0 ? 'text-green' : 'text-red' }}">AED {{ number_format($netCash, 2) }}</div>
        </div>
        <div class="summary-col">
            <div class="summary-label">Total Pending Balance</div>
            <div class="summary-value {{ $pendingBalance > 0 ? 'text-orange' : 'text-green' }}">AED {{ number_format($pendingBalance, 2) }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Reference</th>
                <th>Customer / Payee</th>
                <th>Description</th>
                <th class="text-right">Invoice</th>
                <th class="text-right">Payment In</th>
                <th class="text-right">Expense Out</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ledger as $row)
                <tr>
                    <td>{{ $row->date->format('d/m/Y') }}</td>
                    <td style="font-weight: bold; font-size: 9px; color: {{ strtolower($row->type) === 'transaction' ? '#2563eb' : (strtolower($row->type) === 'payment' ? '#16a34a' : '#dc2626') }};">{{ strtoupper($row->type) }}</td>
                    <td style="font-family: monospace;">{{ $row->ref }}</td>
                    <td style="font-weight: bold; color: #334155;">{{ $row->customer_name }}</td>
                    <td>{{ $row->description }}</td>
                    <td class="text-right" style="color: #2563eb; font-weight: bold;">{{ $row->debit > 0 ? number_format($row->debit, 2) : '-' }}</td>
                    <td class="text-right" style="color: #16a34a; font-weight: bold;">{{ $row->credit > 0 ? number_format($row->credit, 2) : '-' }}</td>
                    <td class="text-right" style="color: #dc2626; font-weight: bold;">{{ $row->expense > 0 ? number_format($row->expense, 2) : '-' }}</td>
                </tr>
            @endforeach
            
            @if(count($ledger) === 0)
                <tr>
                    <td colspan="8" style="text-align: center; padding: 30px; font-style: italic; color: #94a3b8;">No ledger records found.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Generated by {{ $company->name }} Management System
    </div>

</body>
</html>
