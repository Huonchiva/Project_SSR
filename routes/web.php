<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Sample Data Array (10 products)
function getProducts() {
    return [
        1 => ['id' => 1, 'name' => 'Wireless Noise-Canceling Headphones', 'price' => 199.99, 'category' => 'Electronics', 'desc' => 'High-fidelity audio with active noise cancellation and 30-hour battery life.'],
        2 => ['id' => 2, 'name' => 'Ergonomic Mechanical Keyboard', 'price' => 129.50, 'category' => 'Electronics', 'desc' => 'RGB backlighting with tactile mechanical switches for comfortable typing.'],
        3 => ['id' => 3, 'name' => 'Ultra-Wide Curved Monitor 34"', 'price' => 499.00, 'category' => 'Electronics', 'desc' => 'Immersive 144Hz display optimal for productivity and gaming.'],
        4 => ['id' => 4, 'name' => 'Stainless Steel Water Bottle', 'price' => 24.99, 'category' => 'Lifestyle', 'desc' => 'Double-wall vacuum insulation keeps drinks cold for 24 hours.'],
        5 => ['id' => 5, 'name' => 'Leather Laptop Backpack', 'price' => 89.95, 'category' => 'Fashion', 'desc' => 'Durable full-grain leather with dedicated 15-inch laptop sleeve.'],
        6 => ['id' => 6, 'name' => 'Smart Fitness Watch', 'price' => 149.99, 'category' => 'Electronics', 'desc' => 'Track heart rate, sleep patterns, steps, and workout sessions in real time.'],
        7 => ['id' => 7, 'name' => 'Organic Ceramic Coffee Mug', 'price' => 18.00, 'category' => 'Home', 'desc' => 'Handcrafted ceramic mug designed for espresso and pour-over coffee.'],
        8 => ['id' => 8, 'name' => 'Compact Desk Lamp', 'price' => 34.50, 'category' => 'Home', 'desc' => 'Adjustable brightness levels and color temperature control via touch sensor.'],
        9 => ['id' => 9, 'name' => 'Noise-Isolating Earbuds', 'price' => 45.00, 'category' => 'Electronics', 'desc' => 'Sweat-resistant ear tips with crisp acoustics and inline microphone.'],
        10 => ['id' => 10, 'name' => 'Minimalist Wall Clock', 'price' => 29.99, 'category' => 'Home', 'desc' => 'Silent quartz sweep movement with modern matte frame.'],
    ];
}

// 1. Catalog / Home Page
Route::get('/', function () {
    $products = getProducts();
    return view('shop.catalog', compact('products'));
})->name('catalog');

// 2. Product Detail Page
Route::get('/product/{id}', function ($id) {
    $products = getProducts();
    abort_if(!isset($products[$id]), 404);
    $product = $products[$id];
    return view('shop.detail', compact('product'));
})->name('product.detail');

// 3. Add to Cart (POST)
Route::post('/cart/add', function (Request $request) {
    $products = getProducts();
    $productId = $request->input('product_id');
    $quantity = max(1, (int) $request->input('quantity', 1));

    if (!isset($products[$productId])) {
        return redirect()->back();
    }

    $cart = session()->get('cart', []);

    if (isset($cart[$productId])) {
        $cart[$productId]['quantity'] += $quantity;
    } else {
        $cart[$productId] = [
            'id' => $products[$productId]['id'],
            'name' => $products[$productId]['name'],
            'price' => $products[$productId]['price'],
            'quantity' => $quantity,
        ];
    }

    session()->put('cart', $cart);
    return redirect()->route('cart.list')->with('success', 'Product added to cart!');
})->name('cart.add');

// 4. Cart List Page
Route::get('/cart', function () {
    $cart = session()->get('cart', []);
    $total = array_reduce($cart, fn($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);
    return view('shop.cart', compact('cart', 'total'));
})->name('cart.list');

// 5. Checkout Page
Route::get('/checkout', function () {
    $cart = session()->get('cart', []);
    if (empty($cart)) {
        return redirect()->route('catalog');
    }
    $total = array_reduce($cart, fn($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);
    return view('shop.checkout', compact('cart', 'total'));
})->name('checkout');

// Process Checkout & Show Invoice HTML
Route::post('/checkout/process', function (Request $request) {
    $request->validate([
        'customer_name'  => 'required|string|max:100',
        'customer_email' => 'required|email',
        'address'        => 'required|string|max:255',
    ]);

    $cart = session()->get('cart', []);
    if (empty($cart)) {
        return redirect()->route('catalog');
    }

    $orderData = [
        'order_id'       => 'INV-' . strtoupper(uniqid()),
        'date'           => now()->format('Y-m-d H:i'),
        'customer_name'  => $request->customer_name,
        'customer_email' => $request->customer_email,
        'address'        => $request->address,
        'items'          => $cart,
        'subtotal'       => array_reduce($cart, fn($sum, $i) => $sum + ($i['price'] * $i['quantity']), 0),
        'tax'            => array_reduce($cart, fn($sum, $i) => $sum + ($i['price'] * $i['quantity']), 0) * 0.08,
    ];
    $orderData['total'] = $orderData['subtotal'] + $orderData['tax'];

    // Clear cart after checkout
    session()->forget('cart');

    return view('shop.invoice', compact('orderData'));
})->name('checkout.process');
