@extends('layouts.app')
@section('title', 'Product Catalog')

@section('content')
<h1 style="margin-bottom: 1.5rem;">Featured Products</h1>

<div class="grid">
    @foreach($products as $product)
        <div class="card">
            <div>
                <!-- 📸 ADDED IMAGE CONTAINER HERE -->
                <div class="product-image-container">
                    <img 
                        src="{{ $product['image_url'] ?? $product['image'] ?? 'https://cdn.britannica.com/77/170477-050-1C747EE3/Laptop-computer.jpg' }}" 
                        alt="{{ $product['name'] }}" 
                        class="product-image"
                        loading="lazy"
                    >
                </div>
                
                <span style="font-size: 0.8rem; color: #64748b; font-weight: 600;">{{ $product['category'] }}</span>
                <h3 style="margin: 0.4rem 0;">{{ $product['name'] }}</h3>
                <p style="font-weight: 700; color: #0f172a; margin-bottom: 1rem;">${{ number_format($product['price'], 2) }}</p>
            </div>
            <a href="{{ route('product.detail', $product['id']) }}" class="btn">View Details</a>
        </div>
    @endforeach
</div>
@endsection