@extends('layouts.app')

@section('content')

@include('inv-menu')

<header>
    <h1>Edit Branch Stock for {{ $product->name }}</h1>
</header>

<div class="content">
    <form method="POST" action="{{ route('inv.updateBranchStock') }}">
        @csrf
        @method('PATCH')
        <input type="hidden" name="product_id" value="{{ $product->id }}">

        <h3>Branches</h3>
        <div>
            @foreach($branches as $branch)
                <div class="mb-3">
                    <label for="branch-{{ $branch->id }}" class="form-label">
                        {{ $branch->name }}
                    </label>
                    <input 
                        type="number" 
                        class="form-control" 
                        id="branch-{{ $branch->id }}" 
                        name="branches[{{ $branch->id }}]" 
                        value="{{ old('branches.' . $branch->id, $product->branches->firstWhere('branch_id', $branch->id)->stock_quantity ?? 0) }}" 
                        required>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

@endsection


