@extends('layouts.app')

@section('content')

@include('inv-menu')

<div class="content">
    <div class="p-4 bg-light border rounded shadow mt-4">
        <form method="POST" action="{{ route('inv.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col mt-4">
                    <input type="file" class="form-control" name="image_path" required>
                </div>
            </div>

            <div class="row">
                <div class="col mt-4">
                    <input type="text" class="form-control" name="name" placeholder="Name" value="{{ old('name') }}" required>
                </div>
            </div>

            <div class="row">
                <div class="col mt-4">
                    <input type="text" class="form-control" name="platform" placeholder="Platform" value="{{ old('platform') }}" required>
                </div>
            </div>

            <div class="row">
                <div class="col mt-4">
                    <input type="text" class="form-control" name="product_type" placeholder="product_type" value="{{ old('product_type') }}" required>
                </div>
            </div>

            <div class="row">
                <div class="col mt-4">
                    <input type="number" step="0.01" class="form-control" name="price" placeholder="Price" value="{{ old('price') }}" required>
                </div>
            </div>


            <div class="row">
                <div class="col mt-4">
                    <textarea class="form-control" name="description" placeholder="Description" required>{{ old('description') }}</textarea>
                </div>
            </div>

            <button class="btn btn-primary btn-size mt-4" type="submit">Add Product</button>
        </form>
    </div>
</div>

@endsection
