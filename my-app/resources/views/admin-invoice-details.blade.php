@extends('layouts.app')

@section('content')

@include('admin-menu')

<header>
    <h1>Customer Invoices</h1>
</header>

<div class="content">
    <h3>Invoices</h3>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Customer Name</th>
                <th scope="col">Products</th>
                <th scope="col">Quantity</th>
                <th scope="col">Total</th>
                <th scope="col">Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <th scope="row">{{ $order->id }}</th>
                    <td>
                        <a>
                            {{ $order->customer->first_name }}
                        </a>
                    </td>
                    <td>
                        @foreach($order->products as $product)
                            <div>
                                <a>
                                    {{ $product->name }}
                                </a>
                            </div>
                        @endforeach
                    </td>
                    <td>
                        @foreach($order->products as $product)
                            <div>{{ $product->pivot->ordered_quantity }}</div>
                        @endforeach
                    </td>

                    <td>{{ number_format($order->total, 2) }}</td>
                    <td>
                    @if($order->created_at)
                        {{ $order->created_at->format('Y-m-d') }}
                    @else
                        <span>Unknown date</span>
                    @endif
                </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
