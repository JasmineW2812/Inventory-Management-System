<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\ProductInBranch;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{

    public function invSearchProduct(Request $request)
    {
        $products = Product::query();

        if ($search = $request->get('search')) {
            $products = $products->where('name', 'like', '%' . $search . '%');
        }

        if ($productType = $request->get('product_type')) {
            $products = $products->where('product_type', $productType);
        }

        if ($platform = $request->get('platform')) {
            $products = $products->where('platform', $platform);
        }

        if ($order = $request->get('order')) {
            if ($order == 'Stock') {
                $products = $products->orderBy('stock_quantity', 'asc');
            }
        }


        $products = $products->paginate(15);

        return view('inv-view-inventory', compact('products'));
    }
    
    public function searchProduct(Request $request)
    {
        $products = Product::query();

        if ($search = $request->get('search')) {
            $products = $products->where('name', 'like', '%' . $search . '%');
        }

        if ($productType = $request->get('product_type')) {
            $products = $products->where('product_type', $productType);
        }

        if ($platform = $request->get('platform')) {
            $products = $products->where('platform', $platform);
        }

        if ($order = $request->get('order')) {
            if ($order == 'Stock') {
                $products = $products->orderBy('stock_quantity', 'asc');
            }
        }


        $products = $products->paginate(15);

        return view('admin-inventory-data', compact('products'));
    }
    
    public function viewProduct()
    {

        $staff = Auth::guard('staff')->user();
    
        if (!$staff) {
            return redirect()->route('login');
        }

        $products = Product::paginate(15);


        return view('/admin-inventory-data', compact('products'));
    }

    public function cashierProduct()
    {
        $products = Product::withSum('branches as total_stock_quantity', 'stock_quantity')->paginate(4);
    
        return view('/cashier', compact('products'));
    }
   
    public function invManagerViewProduct()
    {
        $staff = Auth::guard('staff')->user();
    
        if (!$staff) {
            return redirect()->route('login');
        }
        $products = Product::withSum('branches as total_stock_quantity', 'stock_quantity')->paginate(15);

        foreach ($products as $product) {
            $product->low_stock_alert = $product->branches->contains(function ($branch) {
                return $branch->stock_quantity == 0;
            });
        }

    
        return view('inv-view-inventory', compact('products'));
    }
    
    public function store(Request $request)
    {     
         $validated = $request->validate([
             'image_path' => 'required|image|mimes:jpg,jpeg,png|max:2048', //maximun image to reduce chance of potential errors
             'name' => 'required|string|max:255',
             'platform' => 'required|string|max:255',
             'product_type' => 'required|string|max:255',
             'price' => 'required|numeric',
             'description' => 'required|string',
         ]);

         $product = new Product;
     
         if ($request->hasFile('image_path')) {
             $file = $request->file('image_path');
             $extension = $file->getClientOriginalExtension();
 
             $filename = time() . '.' . $extension;

             if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                 $file->move(public_path('uploads/products'), $filename);
                 $product->image_path = 'uploads/products/' . $filename;
             } else {
                 return back()->withErrors(['image_path' => 'The uploaded file must be a valid image (jpg, jpeg, or png).']);
             }
         }

         $product->name = $request->input('name');
         $product->platform = $request->input('platform');
         $product->product_type = $request->input('product_type');
         $product->price = $request->input('price');
         $product->stock_quantity = $request->input('stock_quantity', 0);
         $product->units_sold = $request->input('units_sold', 0);
         $product->description = $request->input('description');

         $product->save();

         return redirect()->route('inv.add');
    }

    public function editProduct($id)
    {
         $product = Product::with('branches')->findOrFail($id);
     
         $branches = Branch::all(); 

         return view('inv-edit-item', compact('product', 'branches'));
    }
     
    public function updateBranchStock(Request $request)
    {
         $validated = $request->validate([
             'product_id' => 'required|exists:products,id',
             'branches' => 'required|array',
             'branches.*' => 'required|integer|min:0',
         ]);
     
         foreach ($request->branches as $branchId => $stock) {
             ProductInBranch::updateOrCreate(
                 [
                     'product_id' => $request->product_id,
                     'branch_id' => $branchId,
                 ],
                 [
                     'stock_quantity' => $stock,
                     'units_sold' => 0, 
                 ]
             );
         }
     
         return redirect()->route('inv.branchStock', ['id' => $request->product_id]);
    }

    public function deleteProduct($productId)
    {
        try {
            $product = Product::findOrFail($productId);

            DB::table('product_in_branches')->where('product_id', $productId)->delete();

            $product->delete();

            return redirect()->route('inv.view')->with('success', 'Product deleted successfully');
        } catch (\Exception $e) {
        }
    }
     
}
