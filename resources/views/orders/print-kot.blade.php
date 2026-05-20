<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KOT - {{ $order->order_number }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 16px; /* Slightly larger for kitchen */
            width: 80mm;
            margin: 0 auto;
            padding: 10px;
        }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .divider { border-bottom: 2px solid #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; border-bottom: 1px solid #000; }
        .qty { font-size: 20px; font-weight: bold; }
        @media print {
            body { width: 100%; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Print Now</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer;">Close</button>
    </div>

    <div class="text-center">
        <h1 style="margin: 0;">KITCHEN ORDER</h1>
        <h2 style="margin: 5px 0;">#{{ $order->order_number }}</h2>
    </div>

    <div class="divider"></div>

    <div style="display: flex; justify-content: space-between; font-weight: bold;">
        <span>Type: {{ $order->type }}</span>
        <span>{{ $order->created_at->format('H:i') }}</span>
    </div>
    @if($order->customer_name)
        <p style="margin: 5px 0;">Customer: {{ $order->customer_name }}</p>
    @endif

    <div class="divider"></div>

    <table>
        <thead>
            <tr>
                <th>Item Name</th>
                <th class="text-center">Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $item)
                <tr>
                    <td style="padding: 10px 0;">{{ $item->menuItem->name }}</td>
                    <td class="text-center qty">{{ $item->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    <div class="text-center">
        <p>{{ $order->created_at->format('d M, Y') }}</p>
    </div>
</body>
</html>
