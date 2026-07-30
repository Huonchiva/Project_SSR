@extends('layouts.app')
@section('title', 'Shopping Cart')

@section('content')
<h1 style="margin-bottom: 1.5rem;">Your Shopping Cart</h1>

@if(empty($cart))
    <p>Your cart is empty. <a href="{{ route('catalog') }}">Browse catalog</a></p>
@else
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cart as $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>${{ number_format($item['price'], 2) }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Total: ${{ number_format($total, 2) }}</h2>
        <a href="{{ route('checkout') }}" class="btn btn-success">Proceed to Checkout</a>
    </div>
@endif
@endsection