<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceViewController extends Controller
{
    public function download($orderId) {
        $order = Order::with(['customer', 'products'])->findOrFail($orderId);
     
        $pdf = Pdf::loadView('pdf', ['order' => $order]);

        return $pdf->stream('invoice.pdf');

    }
    
}

