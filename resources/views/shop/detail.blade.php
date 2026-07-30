@extends('layouts.app')
@section('title', $product['name'])

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <span style="font-size: 0.85rem; color: #64748b; font-weight: 600;">{{ $product['category'] }}</span>
    <h1 style="margin: 0.5rem 0;">{{ $product['name'] }}</h1>
    <p style="color: #475569; margin-bottom: 1rem;">{{ $product['desc'] }}</p>
    <h2 style="color: #0f172a; margin-bottom: 1.5rem;">${{ number_format($product['price'], 2) }}</h2>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product['id'] }}">
        <div class="form-group" style="display: flex; gap: 1rem; align-items: center;">
            <label for="qty" style="margin: 0;">Qty:</label>
            <input type="number" id="qty" name="quantity" value="1" min="1" style="width: 80px;">
            <button type="submit" class="btn btn-success" style="flex: 1;">Add to Cart</button>
        </div>
    </form>
</div>
@endsection