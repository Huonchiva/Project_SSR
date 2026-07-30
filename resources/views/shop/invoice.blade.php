<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $orderData['order_id'] }}</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; max-width: 800px; margin: 0 auto; color: #333; }
        .invoice-header { display: flex; justify-content: space-between; border-bottom: 2px solid #eee; padding-bottom: 1rem; }
        .details { margin: 2rem 0; display: flex; justify-content: space-between; }
        table { width: 100%; border-collapse: collapse; margin: 1.5rem 0; }
        th, td { border-bottom: 1px solid #ddd; padding: 0.75rem; text-align: left; }
        th { background: #f8f8f8; }
        .total-row { font-weight: bold; font-size: 1.1rem; }
        .btn-print { background: #0f172a; color: #fff; padding: 0.5rem 1rem; border: none; cursor: pointer; border-radius: 4px; }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body>
    <button onclick="window.print()" class="btn-print" style="float: right;">🖨️ Print Invoice</button>
    <div class="invoice-header">
        <div>
            <h2>INVOICE</h2>
            <p><strong>Order ID:</strong> {{ $orderData['order_id'] }}</p>
            <p><strong>Date:</strong> {{ $orderData['date'] }}</p>
        </div>
        <div style="text-align: right;">
            <h3>SSR Store Inc.</h3>
            <p>support@ssrstore.test</p>
        </div>
    </div>

    <div class="details">
        <div>
            <h4>Billed To:</h4>
            <p>{{ $orderData['customer_name'] }}</p>
            <p>{{ $orderData['customer_email'] }}</p>
            <p>{{ $orderData['address'] }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item Description</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orderData['items'] as $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>${{ number_format($item['price'], 2) }}</td>
                    <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="width: 300px; margin-left: auto;">
        <p style="display: flex; justify-content: space-between;">
            <span>Subtotal:</span>
            <span>${{ number_format($orderData['subtotal'], 2) }}</span>
        </p>
        <p style="display: flex; justify-content: space-between;">
            <span>Tax (8%):</span>
            <span>${{ number_format($orderData['tax'], 2) }}</span>
        </p>
        <hr style="margin: 0.5rem 0;">
        <p class="total-row" style="display: flex; justify-content: space-between;">
            <span>Total:</span>
            <span>${{ number_format($orderData['total'], 2) }}</span>
        </p>
    </div>
</body>
</html>