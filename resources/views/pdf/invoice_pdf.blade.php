<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice • {{ $invoice->invoice_number }}</title>
    <style>
        /* Embedded CSS from ref/inv_pdf.html with adjustments for DomPDF */
        @page { margin: 5px 0px 0px 0px; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica', sans-serif; background: #ffffff; color: #1e2f4a; padding: 0; position: relative; min-height: 100%; }
        .content-wrapper { padding: 30px; padding-bottom: 150px; }
        .invoice-card { width: 100%; background: #ffffff; }
        .invoice-header { background: #0b2a4f; padding: 25px 40px; color: white; margin-bottom: 30px; border-bottom-left-radius: 20px; border-bottom-right-radius: 20px; }
        .brand h1 { font-size: 1.8rem; margin-bottom: 5px; letter-spacing: 1px; }
        .company-address { font-size: 0.85rem; opacity: 0.9; }
        .invoice-title-section { text-align: center; margin-bottom: 30px; }
        .invoice-title { font-size: 2rem; font-weight: bold; color: #0b2a4f; border-bottom: 3px solid #b8860b; display: inline-block; padding-bottom: 5px; }
        .customer-section { margin-bottom: 30px; width: 100%; }
        .customer-grid { width: 100%; border-collapse: separate; border-spacing: 15px 0; margin: 0 -15px; }
        .customer-grid td { vertical-align: top; padding: 12px 20px; background: #f9fcff; border: 1px solid #e2eaf2; border-radius: 15px; }
        .bill-to h3 { font-size: 1.1rem; color: #0b2a4f; margin-bottom: 12px; border-bottom: 1px solid #dee5ed; padding-bottom: 8px; }
        .customer-details p { font-size: 0.9rem; margin-bottom: 5px; color: #1e3a5f; line-height: 1.4; }
        .invoice-details-card { background: #edf3fa; padding: 15px; border-left: 5px solid #b8860b; border-radius: 0 12px 12px 0; }
        .invoice-details-card p { font-size: 0.9rem; margin-bottom: 7px; color: #1e3a5f; }
        .balance-highlight { background: #fef7e9; padding: 12px; margin-top: 15px; text-align: center; border: 1px solid #ffe7b3; border-radius: 10px; }
        .balance-highlight .amount { font-size: 1.5rem; font-weight: bold; color: #b1740e; }
        .items-section { margin-bottom: 30px; }
        .invoice-table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 15px; border: 1px solid #e6edf4; border-radius: 12px; overflow: hidden; }
        .invoice-table th { background: #f0f5fb; color: #1e3a5f; font-weight: bold; padding: 8px 15px; text-align: left; font-size: 0.85rem; border-bottom: 2px solid #cbd6e4; }
        .invoice-table td { padding: 8px 15px; border-bottom: 1px solid #e6edf4; font-size: 0.8rem; vertical-align: top; }
        .invoice-table tr:last-child td { border-bottom: none; }
        .tx-details { font-size: 0.7rem; color: #6a7f9b; margin-top: 3px; font-style: italic; }
        .summary-section { margin-top: 20px; text-align: right; }
        .totals { width: 280px; float: right; background: #f8fbfe; border: 1px solid #dce6f0; padding: 20px; border-radius: 15px; }
        .totals .total { font-weight: bold; font-size: 1.1rem; color: #0b2a4f; }
        
        .footer-container { position: absolute; bottom: 30px; left: 30px; right: 30px; }
        .terms-section { margin-bottom: 20px; }
        .terms-box { background: #f4f9ff; padding: 20px; border: 1px dashed #b8860b; border-radius: 12px; font-size: 0.8rem; color: #1e3a5f; line-height: 1.5; }
        .company-details { font-size: 0.75rem; color: #6base7f9b; text-align: center; border-top: 1px solid #ecf3fa; padding-top: 15px; }
        .company-details span { margin: 0 12px; }
    </style>
</head>
<body>
    <div class="invoice-card">
        <div class="invoice-header">
            <table style="width: 100%; border: none; border-spacing: 0;">
                <tr>
                    @if($company && $company->logo)
                    <td style="width: 80px; vertical-align: middle; padding-right: 20px;">
                        <img src="{{ $company->logo }}" style="width: 70px; height: 70px; background: white; border-radius: 12px; padding: 5px;">
                    </td>
                    @endif
                    <td style="vertical-align: middle;">
                        <div class="brand">
                            <h1 style="margin: 0; color: white;">{{ $company->name ?? 'Eminent Documents Clearing' }}</h1>
                            <div class="company-address" style="color: rgba(255,255,255,0.9);">{{ $company->address_line1 }} {{ $company->address_line2 }} {{ $company->city }}</div>
                            @if($company->trn)
                                <div class="company-address" style="margin-top: 2px; color: rgba(255,255,255,0.9);">TRN: {{ $company->trn }}</div>
                            @endif
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="content-wrapper">
            <div class="invoice-title-section">
                <div class="invoice-title">INVOICE</div>
            </div>

            <div class="customer-section">
                <table class="customer-grid">
                    <tr>
                        <td style="width: 60%;">
                            <div class="bill-to">
                                <h3>Bill To</h3>
                                <div class="customer-details">
                                    <p><strong>{{ $customer->company_en }}</strong></p>
                                    <p>{{ $customer->address }}</p>
                                    <p>Email: {{ $customer->email }}</p>
                                    <p>Mobile: {{ $customer->mobile_number }}</p>
                                </div>
                            </div>
                        </td>
                        <td style="width: 40%;">
                            <div class="invoice-details-card">
                                <p><strong>Invoice #:</strong> {{ $invoice->invoice_number }}</p>
                                <p><strong>Date:</strong> {{ $invoice->invoice_date->format('d F Y') }}</p>
                                <p><strong>Status:</strong> {{ $invoice->status }}</p>
                                
                                <div class="balance-highlight">
                                    <div style="font-size: 0.75rem; color: #5f4b32; margin-bottom: 5px;">Total Amount Due</div>
                                    <div class="amount">{{ number_format($invoice->total_amount, 2) }} <span style="font-size: 0.8rem;">AED</span></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="items-section">
                <table class="invoice-table">
                    <thead>
                        <tr>
                            <th style="width: 55%;">Description</th>
                            <th style="width: 25%;">Ref#</th>
                            <th style="width: 20%; text-align: right;">Amount (AED)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $tx)
                        <tr>
                            <td>
                                <div><strong>{{ $tx->service->name ?? 'Service' }}</strong></div>
                                <div class="tx-details">
                                    Date: {{ $tx->date->format('d/m/Y') }} | 
                                    Co: {{ $tx->company_name }} | 
                                    Emp: {{ $tx->employee_name }}
                                </div>
                            </td>
                            <td>{{ $tx->reference_number }}</td>
                            <td style="text-align: right;">{{ number_format($tx->amount, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="summary-section">
                <div class="totals">
                    <div class="total" style="width: 100%;">
                        <div style="float: left;">Total due (AED):</div>
                        <div style="float: right; color: #b1740e;">{{ number_format($invoice->total_amount, 2) }}</div>
                        <div style="clear: both;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-container">
            <div class="terms-section">
                <div class="terms-box">
                    <p><strong>Terms and Conditions:</strong></p>
                    <p>• Payment must be received within 30 days of the invoice date.</p>
                    <p>• All amounts are in UAE Dirham (AED).</p>
                    <p>• Please quote invoice number when making transfer.</p>
                </div>
            </div>

            <div class="company-details">
                <span>{{ $company->name }}</span> |
                <span>{{ $company->address_line1 }} {{ $company->address_line2 }} {{ $company->city }}</span> |
                <span>{{ $company->phone }}</span> |
                @if($company->email) <span>{{ $company->email }}</span> @endif
            </div>
        </div>
    </div>
</body>
</html>
