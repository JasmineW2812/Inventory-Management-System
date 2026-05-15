<?php
namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use App\Models\Product;
    
    class CustomerController extends Controller
    {
        //allows the products to be seen on the customer webpages
        public function displayProduct()
        {
            $products = Product::all();
    
            return view('/customer-home', compact('products'));
        }

        public function customerViewConsole(Request $request)
        {
            return $this->searchProduct($request, 'Console');
        }

        public function customerViewGame(Request $request)
        {
            return $this->searchProduct($request, 'Game');
        }
 
        public function customerViewAccessories(Request $request)
        {
            return $this->searchProduct($request, 'Accessory');
        }

        public function customerViewProduct($id) 
        {
            $product = DB::table('products')->where('id', $id)->first();
    
            $branches = DB::table('branches')
                ->leftJoin('product_in_branches', 'branches.id', '=', 'product_in_branches.branch_id')
                ->select('branches.*', 'product_in_branches.stock_quantity')
                ->where('product_in_branches.product_id', $id)
                ->orWhereNull('product_in_branches.product_id')
                ->get();
        
            return view('customer-view-product', compact('product', 'branches'));
        }

        public function searchProduct(Request $request, $product_type)
        {
            $search = $request->get('search');
            $order = $request->get('order');

            $query = DB::table('products')->where('product_type', '=', $product_type); 

            if ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            }
    

            if ($order == 'Price') {
                $query->orderBy('price', 'asc');
            }

            $products = $query->get();

            if ($product_type == 'Console') {
                return view('customer-console-listings', compact('products'));
            } elseif ($product_type == 'Game') {
                return view('customer-games-listings', compact('products'));
            } elseif ($product_type == 'Accessory') {
                return view('customer-accessories-listings', compact('products'));
            }
        }
    }
    

