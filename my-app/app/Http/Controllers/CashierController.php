<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function showCashierPage(Request $request)
    {
        $staff = Auth::guard('staff')->user();
    
        if (!$staff) {
            return redirect()->route('login');
        }

        $branch = $staff->branch;
        $branch_id = $branch->id;
    
        $products = Product::withSum('branches as total_stock_quantity', 'stock_quantity')->paginate(4);
        $cart = session()->get('cart', []);
        $total = $this->calculateCartTotal($cart);

        return view('cashier', compact('branch','branch_id', 'products', 'cart', 'total'));
        
    }
    
    //in store order system
    public function addToBasket($productId)
    {
        $product = Product::findOrFail($productId);
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
        } else {
            $cart[$productId] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cashier.page');
    }

    public function removeFromBasket($productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cashier.page')->with('success', 'Product removed from basket.');
    }

    private function calculateCartTotal(array $cart)
    {
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }

    public function searchProduct(Request $request)
    {
        $products = Product::query();

        if ($search = $request->get('search')) {
            $products = $products->where('name', 'like', '%' . $search . '%');
        }

        $products = $products->paginate(4); //Paginated so the cashier can search easier what they are looking for rather than all products on one page

        $staff = Auth::guard('staff')->user();
        $branch = $staff ? $staff->branch : null;
        $branch_id = $branch ? $branch->id : null;

        $cart = session()->get('cart', []);

        $total = $this->calculateCartTotal($cart);

        return view('cashier', compact('branch', 'branch_id', 'products', 'cart', 'total'));
    }


}
