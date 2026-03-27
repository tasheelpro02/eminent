<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Voucher - {{ $payment->id }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.5; margin: 0; padding: 0; }
        .container { padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; border-bottom: 2px solid #1f3a60; padding-bottom: 20px; }
        .logo { font-size: 28px; font-weight: bold; color: #1f3a60; }
        .logo span { font-weight: 300; }
        .voucher-title { font-size: 24px; font-weight: bold; color: #1f3a60; text-transform: uppercase; text-align: right; }
        
        .info-section { width: 100%; margin-bottom: 30px; }
        .info-box { width: 48%; display: inline-block; vertical-align: top; }
        .label { font-size: 10px; text-transform: uppercase; color: #666; font-weight: bold; margin-bottom: 5px; }
        .value { font-size: 14px; font-weight: bold; color: #111; }
        
        .receipt-body { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 30px; margin-bottom: 30px; }
        .payment-amount { text-align: center; margin-bottom: 20px; }
        .amount-text { font-size: 36px; font-weight: bold; color: #10b981; }
        .amount-label { font-size: 12px; color: #64748b; margin-top: -5px; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b; padding: 10px; border-bottom: 1px solid #e2e8f0; }
        td { padding: 12px 10px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }
        .text-right { text-align: right; }

        .footer { position: fixed; bottom: 40px; left: 40px; right: 40px; font-size: 10px; color: #94a3b8; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 20px; }
        .signature-box { margin-top: 60px; display: flex; justify-content: space-between; }
        .sig { width: 40%; border-top: 1px solid #333; text-align: center; font-size: 12px; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <table style="width: 100%; border: none;">
                <tr>
                    <td style="border: none; padding: 0;">
                        <table style="border: none; border-spacing: 0;">
                            <tr>
                                @if($company && $company->logo)
                                <td style="padding-right: 15px; vertical-align: middle;">
                                    <img src="{{ $company->logo }}" style="width: 60px; height: 60px; border-radius: 10px;">
                                </td>
                                @endif
                                <td style="vertical-align: middle;">
                                    <div class="logo" style="margin: 0; line-height: 1;">{{ $company->name ?? 'Eminent' }}<span></span></div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 5px;">{{ $company->industry ?? 'Business Solutions' }}</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="border: none; padding: 0; text-align: right;">
                        <div class="voucher-title">Payment Voucher</div>
                        <div class="value">#PV-{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="info-section">
            <table style="width: 100%; border: none;">
                <tr>
                    <td style="border: none; padding: 0; width: 50%;">
                        <div class="label">Received From</div>
                        <div class="value" style="font-size: 18px;">{{ $customer->company_en }}</div>
                        <div style="font-size: 13px; color: #475569;">{{ $customer->address }}</div>
                        <div style="font-size: 13px; color: #475569;">{{ $customer->mobile_number }}</div>
                    </td>
                    <td style="border: none; padding: 0; text-align: right;">
                        <div class="label">Payment Date</div>
                        <div class="value">{{ $payment->payment_date->format('d F Y') }}</div>
                        <br>
                        <div class="label">Payment Method</div>
                        <div class="value">{{ $payment->payment_method }}</div>
                        @if($payment->reference_number)
                            <div style="font-size: 11px; color: #64748b;">Ref: {{ $payment->reference_number }}</div>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div class="receipt-body">
            <div class="payment-amount">
                <div class="amount-label">TOTAL AMOUNT RECEIVED</div>
                <div class="amount-text">AED {{ number_format($payment->amount, 2) }}</div>
            </div>

            @if($payment->invoices->count() > 0)
                <div class="label" style="margin-top: 20px;">Applied to Invoices</div>
                <table>
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Date</th>
                            <th class="text-right">Invoice Total</th>
                            <th class="text-right">Amount Paid</th>
                            <th class="text-right">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payment->invoices as $invoice)
                            <tr>
                                <td><strong>#{{ $invoice->invoice_number }}</strong></td>
                                <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                                <td class="text-right">AED {{ number_format($invoice->total_amount, 2) }}</td>
                                <td class="text-right">AED {{ number_format($invoice->pivot->amount, 2) }}</td>
                                <td class="text-right"><strong>AED {{ number_format($invoice->remaining_balance, 2) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            @if($payment->note)
                <div class="label" style="margin-top: 30px;">Remarks / Note</div>
                <div style="font-size: 13px; color: #475569; font-style: italic;">{{ $payment->note }}</div>
            @endif
        </div>

        <div class="signature-box">
            <table style="width: 100%; border: none; margin-top: 40px;">
                <tr>
                    <td style="border: none; width: 40%; text-align: center;">
                        <div style="border-top: 1px solid #cbd5e1; padding-top: 10px; font-size: 11px; color: #64748b;">Customer's Signature</div>
                    </td>
                    <td style="border: none; width: 20%;"></td>
                    <td style="border: none; width: 40%; text-align: center;">
                        <div style="border-top: 1px solid #cbd5e1; padding-top: 10px; font-size: 11px; color: #64748b;">Authorized Signature</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="footer">
            {{ $company->name }} · {{ $company->city }}, {{ $company->po_box }} · {{ $company->phone }} · Thank you for your business
        </div>
    </div>
</body>
</html>
