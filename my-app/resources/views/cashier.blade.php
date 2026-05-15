@extends('layouts.app')

@section('content')

<header class="d-flex justify-content-between">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
    <h1>Cashier - {{ $branch->name }}</h1>
</header>

<div class="admin-searchbar mt-3">
    <form class="form-inline" method="get" action="{{ route('cashier.searchProduct') }}">
        <input class="form-control mr-sm-2" type="search" name="search" placeholder="Search Product" aria-label="Search">
        <button class="btn btn-primary" type="submit">Search</button>
    </form>
</div>

<div class="container mt-5">
    <h3>Products</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Type</th>
                <th>Platform</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Add</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->product_type }}</td>
                    <td>{{ $product->platform }}</td>
                    <td>£{{ number_format($product->price, 2) }}</td>
                    <td>{{ $branch->productInBranches->where('product_id', $product->id)->first()->stock_quantity ?? 0 }}</td>
                    <td>
                        <a href="{{ route('add.to.basket', ['productId' => $product->id]) }}" class="btn btn-sm btn-success">+</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="pagination-wrapper">
        {{ $products->links() }}
    </div>
</div>

<div class="container mt-5">
    <h3>Basket</h3>
    <div class="border border-dark p-4">
        @if(session('cart'))
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(session('cart') as $productId => $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>£{{ number_format($item['price'], 2) }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>£{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                            <td>
                                <a href="{{ route('add.to.basket', ['productId' => $productId]) }}" class="btn btn-sm btn-success">+</a>
                                <a href="{{ route('remove.from.basket', ['productId' => $productId]) }}" class="btn btn-sm btn-danger">-</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <h4 class="text-right">Total: £{{ number_format($total, 2) }}</h4>
        @else
            <p>Customer basket is empty.</p>
        @endif
    </div>
</div>

<div class="container mt-5">
    <h3>Checkout</h3>
    <form method="POST" action="{{ route('order.create') }}">
        @csrf
        <input type="hidden" name="branch_id" value="{{ $branch_id }}">
        <input type="hidden" name="total" value="{{ $total }}">

        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Payment Method</label>
            <select name="payment_type" class="form-control" required>
                <option value="cash">Cash</option>
                <option value="card">Card</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary mt-2">Place Order</button>
    </form>
</div>



@endsection
