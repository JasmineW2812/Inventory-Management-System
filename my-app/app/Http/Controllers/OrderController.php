<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductOrdered;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderInvoice;

class OrderController extends Controller
{
    public function addToOrder(Request $request)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff) {
            return redirect()->route('login');
        }
    
        $branch = $staff->branch;
        //customer information
        $validated = $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email',
            'payment_type' => 'required|string',
            'total' => 'required|numeric',
        ]);
    
        $customer = Customer::firstOrCreate([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
        ]);
    
        try {
            $order = Order::create([
                'customer_id' => $customer->id,
                'branch_id' => $branch->id,
                'order_status' => 'complete',
                'payment_type' => $validated['payment_type'],
                'total' => $validated['total'],
            ]);
        } catch (\Exception $e) {
            \Log::error("Error creating order: " . $e->getMessage());
            return response()->json(['error' => 'Unable to create order. Please try again.'], 500);
        }
    
        $cart = session()->get('cart', []);
        
        foreach ($cart as $productId => $item) {
            ProductOrdered::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'ordered_quantity' => $item['quantity'],
            ]);

            $productInBranch = $branch->productInBranches->where('product_id', $productId)->first();
    
            if ($productInBranch) {
                if ($productInBranch->stock_quantity >= $item['quantity']) {
                    $productInBranch->update([
                        'stock_quantity' => $productInBranch->stock_quantity - $item['quantity'] //updates product amount after order
                    ]);
                }
            }
        }
    
        session()->forget('cart');

        return redirect()->route('send-invoice', ['orderId' => $order->id]);


    }

    public function sendInvoice($orderId)
    {
        $order = Order::with('customer')->find($orderId);

        if (!$order || !$order->customer) {
            return response()->json(['error' => 'Order or customer not found.'], 404);
        }

        try {
            Mail::to($order->customer->email)->send(new OrderInvoice($order));
        } catch (\Exception $e) {
            \Log::error("Error sending invoice: " . $e->getMessage());
            return response()->json(['error' => 'Unable to send invoice. Please try again.'], 500);
        }

        return response()->json(['message' => 'Invoice sent to ' . $order->customer->email]);
    }

    public function viewInvoices()
    {
        $orders = Order::with(['customer', 'products'])->get();
        return view('admin-invoice-details', compact('orders'));
    }
}    