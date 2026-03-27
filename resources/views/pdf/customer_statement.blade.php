<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Customer Statement - {{ $customer->company_en }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; font-size: 12px; line-height: 1.5; margin: 0; padding: 20px; }
        .header { margin-bottom: 30px; border-bottom: 2px solid #4f46e5; padding-bottom: 20px; }
        .company-name { font-size: 24px; font-weight: bold; color: #1e293b; margin-bottom: 5px; }
        .statement-title { font-size: 18px; color: #64748b; margin-top: 0; }
        
        .info-grid { width: 100%; margin-bottom: 30px; }
        .info-col { width: 50%; vertical-align: top; }
        .info-label { font-weight: bold; color: #64748b; margin-bottom: 5px; text-transform: uppercase; font-size: 10px; }
        .info-value { font-size: 14px; font-weight: bold; color: #1e293b; }

        .summary-box { background: #f8fafc; padding: 20px; border-radius: 10px; margin-bottom: 30px; border: 1px solid #e2e8f0; }
        .summary-table { width: 100%; }
        .summary-label { font-size: 11px; color: #64748b; }
        .summary-value { font-size: 18px; font-weight: bold; color: #1e293b; text-align: right; }
        .balance-value { color: #e11d48; }
        .credit-value { color: #16a34a; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #f1f5f9; text-align: left; padding: 10px; font-weight: bold; color: #475569; border-bottom: 1px solid #cbd5e1; font-size: 10px; text-transform: uppercase; }
        td { padding: 10px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .debit { color: #e11d48; }
        .credit { color: #16a34a; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; color: #94a3b8; font-size: 10px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header flex items-center gap-4">
        @if($company && $company->logo)
            <img src="{{ $company->logo }}" style="width: 70px; height: 70px; float: left; margin-right: 20px;">
        @endif
        <div style="float: left;">
            <div class="company-name">{{ $company->name ?? config('app.name', 'EMINENT') }}</div>
            <div class="statement-title">Account Statement</div>
        </div>
        <div style="clear: both;"></div>
    </div>

    <table class="info-grid">
        <tr>
            <td class="info-col">
                <div class="info-label">Customer Details</div>
                <div class="info-value">{{ $customer->company_en }}</div>
                <div>{{ $customer->emirates }}</div>
                <div>{{ $customer->mobile_number }}</div>
                <div>{{ $customer->email }}</div>
            </td>
            <td class="info-col text-right">
                <div class="info-label">Statement Date</div>
                <div class="info-value">{{ date('d M, Y') }}</div>
            </td>
        </tr>
    </table>

    <div class="summary-box">
        <table class="summary-table">
            <tr>
                <td class="summary-label">Total Transactions (Debit)</td>
                <td class="summary-value">AED {{ number_format($statement->sum('debit'), 2) }}</td>
            </tr>
            <tr>
                <td class="summary-label">Total Payments (Credit)</td>
                <td class="summary-value credit-value">AED {{ number_format($statement->sum('credit'), 2) }}</td>
            </tr>
            <tr>
                <td class="summary-label" style="padding-top: 10px; font-weight: bold;">Current Outstanding Balance</td>
                <td class="summary-value balance-value" style="padding-top: 10px; font-size: 22px;">
                    AED {{ number_format($statement->last()?->balance ?? 0, 2) }}
                </td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Date</th>
                <th style="width: 15%;">Type</th>
                <th style="width: 40%;">Description</th>
                <th style="width: 10%;" class="text-right">Debit</th>
                <th style="width: 10%;" class="text-right">Credit</th>
                <th style="width: 10%;" class="text-right">Balance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($statement as $row)
                <tr>
                    <td>{{ $row->date->format('d/m/Y') }}</td>
                    <td>{{ $row->type }}</td>
                    <td>
                        <div class="text-bold">{{ $row->description }}</div>
                        <div style="font-size: 10px; color: #64748b;">Ref: {{ $row->ref }}</div>
                    </td>
                    <td class="text-right debit">{{ $row->debit > 0 ? number_format($row->debit, 2) : '—' }}</td>
                    <td class="text-right credit">{{ $row->credit > 0 ? number_format($row->credit, 2) : '—' }}</td>
                    <td class="text-right text-bold">AED {{ number_format($row->balance, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        {{ $company->name }} | {{ $company->address_line1 }} | {{ $company->phone }}
        <br>
        Generated on {{ date('d/m/Y H:i A') }} | This is a computer-generated statement and does not require a signature.
    </div>
</body>
</html>
