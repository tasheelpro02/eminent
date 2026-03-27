<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    public function download(Payment $payment)
    {
        $payment->load(['customer', 'invoices']);
        
        $pdf = Pdf::loadView('pdf.payment_voucher', [
            'payment' => $payment,
            'customer' => $payment->customer,
        ]);

        $fileName = 'Payment_Voucher_' . str_pad($payment->id, 5, '0', STR_PAD_LEFT) . '.pdf';
        return $pdf->download($fileName);
    }
}
