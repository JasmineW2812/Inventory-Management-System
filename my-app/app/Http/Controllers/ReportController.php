<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function showForm()
    {
        return view('report');
    }

    public function generateReport(Request $request) //admin report generation
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $orders = Order::with(['customer', 'products'])->whereBetween('created_at', [
            $validated['start_date'], 
            $validated['end_date']
        ])->get();

        $pdf = Pdf::loadView('report', [
            'orders' => $orders,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
        ]);

        return $pdf->stream('report');
    }
}
