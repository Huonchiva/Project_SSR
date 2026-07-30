@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<h1 style="margin-bottom: 1.5rem;">Checkout</h1>
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <div>
        <h3>Shipping Details</h3>
        <form action="{{ route('checkout.process') }}" method="POST" style="margin-top: 1rem;">
            @csrf
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="customer_name" required placeholder="John Doe">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="customer_email" required placeholder="john@example.com">
            </div>
            <div class="form-group">
                <label>Shipping Address</label>
                <textarea name="address" rows="3" required placeholder="123 Main Street..."></textarea>
            </div>
            <button type="submit" class="btn btn-success" style="width: 100%;">Place Order & Generate Invoice</button>
        </form>
    </div>
    <div>
        <h3>Order Summary</h3>
        <table style="margin-top: 1rem;">
            @foreach($cart as $item)
                <tr>
                    <td>{{ $item['name'] }} (x{{ $item['quantity'] }})</td>
                    <td style="text-align: right;">${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                </tr>
            @endforeach
            <tr>
                <th>Total</th>
                <th style="text-align: right;">${{ number_format($total, 2) }}</th>
            </tr>
        </table>
    </div>
</div>
@endsection