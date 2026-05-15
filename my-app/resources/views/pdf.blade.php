<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

</head>
<body>
<h2>Invoice</h2>
<div class="content">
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
            <tr>
                <th scope="row">{{ $order->id }}</th>
                <td>{{ $order->customer->first_name }}</td>
                <td>
                    @foreach($order->products as $product)
                    <div>{{ $product->name }}</div>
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
        </tbody>
    </table>
</div>
</body>
</html>


