<!DOCTYPE html>
<html>
<head>
    <title>{{ $modeName }} Financial Report</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1e3b5e; padding-bottom: 15px; }
        .header h1 { color: #1e3b5e; margin: 0; font-size: 22px; }
        .header p { margin: 5px 0; color: #666; font-size: 12px; }
        
        .summary-box { background: #f8fafc; padding: 20px; border-radius: 10px; margin-bottom: 30px; border: 1px solid #e2e8f0; }
        .summary-box h2 { margin-top: 0; color: #1e3b5e; border-bottom: 1px solid #cbd5e1; padding-bottom: 8px; font-size: 16px; }
        .summary-grid { width: 100%; border-collapse: collapse; }
        .summary-grid td { padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-size: 12px; }
        .summary-grid .label { color: #64748b; font-weight: bold; width: 60%; }
        .summary-grid .value { text-align: right; font-weight: bold; color: #1e293b; }
        .summary-grid .total-row td { border-top: 2px solid #1e3b5e; padding-top: 12px; font-size: 14px; }
        .summary-grid .positive { color: #059669; }
        .summary-grid .negative { color: #e11d48; }

        h3 { color: #1e3b5e; margin-top: 25px; margin-bottom: 10px; background: #f1f5f9; padding: 8px 12px; border-radius: 5px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; table-layout: fixed; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 10px 8px; text-align: left; word-wrap: break-word; }
        th { background: #f8fafc; color: #64748b; font-weight: bold; font-size: 9px; text-transform: uppercase; }
        .amount-col { text-align: right; font-weight: bold; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; color: #94a3b8; font-size: 8px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        @if($company && $company->logo)
            <img src="{{ $company->logo }}" style="width: 80px; height: 80px; margin-bottom: 10px; border-radius: 10px;">
        @endif
        <h1>{{ $company->name ?? 'Eminent Documents' }}</h1>
        <p>{{ $company->address_line1 }} {{ $company->city }} | {{ $company->phone }}</p>
        <div style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 10px;">
            <p style="font-weight: bold; font-size: 14px; color: #1e3b5e;">Payment Mode: {{ $modeName }}</p>
            <p>Financial Statement Dashboard Report</p>
            <p>Range: {{ $fromDate ?: 'Beginning' }} to {{ $toDate ?: 'Today' }}</p>
        </div>
    </div>

    <div class="summary-box">
        <h2>Executive Summary</h2>
        <table class="summary-grid">
            <tr>
                <td class="label">Initial Opening Balance</td>
                <td class="value">AED {{ number_format($summary['initial'], 2) }}</td>
            </tr>
            <tr>
                <td class="label">Total Payments Received (Inflow)</td>
                <td class="value positive">+ AED {{ number_format($summary['payments'], 2) }}</td>
            </tr>
            <tr>
                <td class="label">Total Transactions Realized (Outflow)</td>
                <td class="value negative">- AED {{ number_format($summary['transactions'], 2) }}</td>
            </tr>
            <tr>
                <td class="label">Total Expenses Logged (Outflow)</td>
                <td class="value negative">- AED {{ number_format($summary['expenses'], 2) }}</td>
            </tr>
            <tr class="total-row">
                <td class="label">Net Available Balance</td>
                <td class="value {{ $summary['balance'] >= 0 ? 'positive' : 'negative' }}">
                    AED {{ number_format($summary['balance'], 2) }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Transactions -->
    <h3>Realized Transactions</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 15%">Date</th>
                <th style="width: 25%">Customer</th>
                <th style="width: 30%">Service</th>
                <th style="width: 15%">Reference</th>
                <th style="width: 15%" class="amount-col">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $txn)
                <tr>
                    <td>{{ $txn->date->format('d/m/Y') }}</td>
                    <td>{{ $txn->customer?->company_en }}</td>
                    <td>{{ $txn->service?->name }}</td>
                    <td>{{ $txn->reference_number }}</td>
                    <td class="amount-col">AED {{ number_format($txn->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align: center; color: #94a3b8;">No transactions found in this period.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- Payments -->
    <h3>Payments Received</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 15%">Date</th>
                <th style="width: 35%">Customer</th>
                <th style="width: 15%">Status</th>
                <th style="width: 15%">Reference</th>
                <th style="width: 20%" class="amount-col">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $pay)
                <tr>
                    <td>{{ $pay->payment_date->format('d/m/Y') }}</td>
                    <td>{{ $pay->customer?->company_en }}</td>
                    <td>{{ $pay->status }}</td>
                    <td>{{ $pay->reference_number }}</td>
                    <td class="amount-col">AED {{ number_format($pay->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align: center; color: #94a3b8;">No payments received in this period.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- Expenses -->
    <h3>Expenses Logged</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 15%">Date</th>
                <th style="width: 20%">Category</th>
                <th style="width: 45%">Remark</th>
                <th style="width: 20%" class="amount-col">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $exp)
                <tr>
                    <td>{{ $exp->date->format('d/m/Y') }}</td>
                    <td>{{ $exp->category?->name }}</td>
                    <td>{{ $exp->remark }}</td>
                    <td class="amount-col">AED {{ number_format($exp->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align: center; color: #94a3b8;">No expenses logged in this period.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Eminent Financial Dashboard - Generated on {{ $date }}
    </div>
</body>
</html>
