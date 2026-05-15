<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function dashboard()
    {
        $staff = Auth::guard('staff')->user();
        //check if the admin has logged in
        if (!$staff) {
            return redirect()->route('login');
        }
        $totalOrders = Order::count();
        $revenue = Order::sum('total');
        $customer = Customer::count();

        return view('admin-dashboard', compact('totalOrders', 'revenue','customer'));
    }

}
