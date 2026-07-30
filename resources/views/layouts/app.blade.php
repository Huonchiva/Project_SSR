<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel SSR Store')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        body { background: #f8fafc; color: #1e293b; line-height: 1.5; min-height: 100vh; }
        
        /* Header & Navigation */
        header { 
            background: #0f172a; 
            color: #fff; 
            padding: 1rem 2rem; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            flex-wrap: wrap;
            gap: 1rem;
        }
        header a { color: #fff; text-decoration: none; font-weight: 600; }
        nav { display: flex; align-items: center; gap: 1.5rem; }
        nav a { color: #cbd5e1; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; }
        nav a:hover { color: #fff; }
        
        /* Cart Badge */
        .cart-badge {
            background: #2563eb;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.15rem 0.5rem;
            border-radius: 9999px;
            line-height: 1;
        }
        
        /* Layout Container */
        .container { 
            max-width: 1280px; 
            margin: 2rem auto; 
            padding: 0 1.5rem; 
        }

        /* Product Grid */
        .grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); 
            gap: 1.5rem; 
        }

        /* Product Cards & Images */
        .card { 
            background: #fff; 
            border: 1px solid #e2e8f0; 
            border-radius: 8px; 
            padding: 1.25rem; 
            display: flex; 
            flex-direction: column; 
            justify-content: space-between;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .product-image-container {
            width: 100%;
            height: 200px;
            border-radius: 6px;
            overflow: hidden;
            background-color: #f1f5f9;
            margin-bottom: 1rem;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Buttons */
        .btn { 
            display: inline-block; 
            width: 100%;
            background: #2563eb; 
            color: #fff; 
            padding: 0.6rem 1.2rem; 
            border-radius: 6px; 
            text-decoration: none; 
            border: none; 
            cursor: pointer; 
            font-size: 0.9rem; 
            text-align: center; 
            font-weight: 500;
            transition: background-color 0.2s;
        }
        .btn:hover { background: #1d4ed8; }
        .btn-success { background: #16a34a; }
        .btn-success:hover { background: #15803d; }

        /* Tables & Forms */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; margin-bottom: 1.5rem; }
        th, td { padding: 0.85rem 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; }
        
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.3rem; font-weight: 600; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.6rem; border: 1px solid #cbd5e1; border-radius: 6px; }
        .alert { background: #dcfce7; color: #15803d; padding: 0.75rem 1rem; border-radius: 6px; margin-bottom: 1rem; }

        /* Mobile Adjustments */
        @media (max-width: 640px) {
            header {
                padding: 1rem;
            }
            .container {
                padding: 0 1rem;
                margin: 1rem auto;
            }
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('catalog') }}" style="font-size: 1.25rem;">🛍️ SSR Store</a>
        <nav>
            <a href="{{ route('catalog') }}">Catalog</a>
            <a href="{{ route('cart.list') }}">
                <span>🛒 Cart</span>
                <span class="cart-badge">
                    {{ array_sum(array_column(session('cart', []), 'quantity')) }}
                </span>
            </a>
        </nav>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>