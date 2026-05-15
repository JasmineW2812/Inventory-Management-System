@extends('layouts.app')

@section('content')

@include('customer-menu')

<div class="mt-4 col">
    <div class="content row justify-content-center">
        <div class="col-md-4 product-image me-4">
            <div style="width: 100%; height: auto;">
                <div class="ratio ratio-4x3">
                    <img 
                        src="{{ asset($product->image_path) }}" 
                        alt="{{ $product->name }}" 
                        class="img-fluid"
                        style="object-fit: contain;">
                </div>
            </div>
        </div>

        <div class="col-md-7 container-fluid">
            <h2 class="fw-bold fs-1">{{ $product->name }}</h2>
            <p class="text-muted">{{ $product->product_type }} / {{ $product->platform }}</p>
            <p class="fw-bold fs-2">£{{ $product->price }}</p>
            
            <div class="mt-5">
                <h5>Check Availability</h5>
                <div class="mb-3">
                    <select class="form-select w-25" id="branch-select">
                        <option value="" selected disabled>Choose a branch</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" data-stock="{{ $branch->stock_quantity }}">
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                <div id="availability-message" class="mt-3">
                </div>
            </div>

    <div class="border-top mt-2 text-break"> 
        <h3 class="mt-2">Description</h3>
        <p>{{ $product->description }}</p>
    </div>

    
</div>

<script> //text is displayed for availabiltiy of product for each branch
    document.addEventListener('DOMContentLoaded', function () {
        const branchSelect = document.getElementById('branch-select');
        const availabilityMessage = document.getElementById('availability-message');

        branchSelect.addEventListener('change', function () {
            const selectedOption = branchSelect.options[branchSelect.selectedIndex];
            const stockQuantity = selectedOption.getAttribute('data-stock');

            if (stockQuantity > 0) {
                availabilityMessage.innerHTML = '<p class="text-success fw-bold">Available</p>';
            } else {
                availabilityMessage.innerHTML = '<p class="text-danger fw-bold">Out of Stock</p>';
            }
        });
    });
</script>
@endsection
