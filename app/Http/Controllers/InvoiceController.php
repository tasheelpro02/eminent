<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function download(Invoice $invoice)
    {
        $invoice->load(['customer', 'transactions.service']);
        
        $pdf = Pdf::loadView('pdf.invoice_pdf', [
            'invoice' => $invoice,
            'customer' => $invoice->customer,
            'transactions' => $invoice->transactions,
        ]);

        return $pdf->download($invoice->invoice_number . '.pdf');
    }
}
