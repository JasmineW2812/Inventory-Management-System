@extends('layouts.app')

@section('content')
@include('admin-menu')

<header>
    <h1>Admin Dashboard</h1>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
</header>

<div class="content">
    <h3>General Statistics Overview</h3>
    <div class="row">
        <div class="col-sm-4">
            <div class="card stats-card orders-card">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <p class="card-text">{{ $totalOrders }}</p>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card stats-card revenue-card">
                <div class="card-body">
                    <h5 class="card-title">Revenue</h5>
                    <p class="card-text">£{{ $revenue }}</p>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card stats-card users-card">
                <div class="card-body">
                    <h5 class="card-title">Unique Customers</h5>
                    <p class="card-text">{{ $customer }}</p>
                </div>
            </div>
        </div>
    </div>

    <h3>Generate Report</h3>

    <p>Select two dates to generate a report between those dates</p>

<!--sales report -->
<form action="{{ route('generate.report') }}" method="GET">
    <h4>Orders Report</h4>
    <label for="orders_start_date">Start Date</label>
    <input type="date" name="start_date" id="orders_start_date" required>
    <label for="orders_end_date">End Date</label>
    <input type="date" name="end_date" id="orders_end_date" required>
    <button class="btn btn-primary mt-2" type="submit">Generate Orders Report</button>
</form>




</div>

@endsection
