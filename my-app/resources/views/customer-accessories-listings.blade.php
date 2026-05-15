@extends('layouts.app')

@section('content')

@include('customer-menu')

<div class ="title mt-4">
  <h1> Accessories </h1>
</div>
<div class="customer-searchbar">
    <form class="form-inline my-2 my-lg-0" method="get" action="{{ route('customer-accessories') }}">
        <input class="form-control mr-sm-2" type="search" name="search" placeholder="Search Product" aria-label="Search" value="{{ request()->get('search') }}">
        
        <select class="form-control form-control-sm select-size" name="order">
            <option value="">Order by</option>
            <option value="Price" {{ request()->get('order') == 'Price' ? 'selected' : '' }}>Price Low to High</option>
        </select>
        
        <button class="btn btn-primary" type="submit">Search</button>
    </form>
</div>

<div class = "content">

@foreach($products->chunk(3) as $productChunk)
    <div class="row">
        @foreach ($productChunk as $product)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100;">
                    <div class="ratio ratio-4x3">
                        <img 
                            src="{{ asset($product->image_path) }}" 
                            alt="{{ $product->name }}" 
                            class="img-fluid"
                            style="object-fit: contain;"
                        >
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <h5 class="card-title">£{{ $product->price }}</h5>
                        <a href="{{ route('customer.view',['id' => $product->id] ) }}" class="btn btn-primary">View Product</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endforeach

</div>

    
</div>

@endsection