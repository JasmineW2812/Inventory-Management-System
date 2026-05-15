@extends('layouts.app')

@section('content')

@include('customer-menu')

<div class="d-flex justify-content-center align-items-center">
    <div class="container" style="max-width: 400px;">
        <h1 class="text-center mb-4">Login</h1>
        <div class="border border-dark p-4 rounded shadow-sm bg-light">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group mt-3">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block mt-4">Login</button>
            </form>
        </div>
    </div>
</div>

@endsection
