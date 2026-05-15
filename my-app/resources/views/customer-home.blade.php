@extends('layouts.app')

@section('content')

@include('customer-menu')

<div id="caroselGameOffers" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="https://image-placeholder.com/images/actual-size/600x400.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="https://image-placeholder.com/images/actual-size/600x400.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="https://image-placeholder.com/images/actual-size/600x400.png" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#caroselGameOffers" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#caroselGameOffers" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

</div>

<div class ="title mt-5">
  <h1> Recently Added </h1>
</div>

<div class="content">
@foreach($products->take(6)->chunk(3) as $productChunk)
    <div class="row">
        @foreach($productChunk as $product)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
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

@endsection