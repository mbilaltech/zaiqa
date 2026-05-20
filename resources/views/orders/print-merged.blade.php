<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Order - {{ $order->order_number }}</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            width: 80mm;
            margin: 0 auto;
            padding: 0;
            color: #000;
            background: #fff;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider { border-bottom: 1px dashed #000; margin: 5px 0; }
        .heavy-divider { border-bottom: 2px solid #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        .receipt-section { padding: 5mm; }
        .item-row td { padding: 2px 0; }
        .totals-row td { padding: 1px 0; }
        .fbr-section { margin-top: 15px; font-size: 10px; }
        .urdu-text { font-family: 'Urdu Typesetting', 'Noto Nastaliq Urdu', serif; direction: rtl; font-size: 14px; margin: 10px 0; }
        .qty { font-size: 18px; font-weight: bold; }
        .page-break { page-break-after: always; border-bottom: 2px dashed #000; margin: 20px 0; }
        @media print {
            body { width: 80mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="padding: 20px; text-align: center; background: #eee;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; font-size: 16px; font-weight: bold;">PRINT BILL & KOT</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; font-size: 16px;">CLOSE</button>
    </div>

    <!-- SECTION 1: CUSTOMER BILL -->
    <div class="receipt-section">
        <div class="text-center">
            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Logo" style="max-height: 80px; margin-bottom: 5px;">
            @endif
            <h1 style="margin: 0; text-transform: uppercase; font-size: 24px; font-weight: 900;">{{ \App\Models\Setting::get('restaurant_name') }}</h1>
            <p style="margin: 2px 0;">{{ \App\Models\Setting::get('address') }}</p>
            <p style="margin: 2px 0;">Phone: {{ \App\Models\Setting::get('phone') }}</p>
        </div>

        <div class="divider"></div>

        <table class="item-table">
            @foreach($order->orderItems as $item)
                <tr class="item-row">
                    <td colspan="3" class="bold">{{ $item->menuItem->name }}</td>
                </tr>
                <tr class="item-row">
                    <td style="width: 30%;">{{ $item->quantity }} ea</td>
                    <td style="width: 40%;" class="text-center">{{ number_format($item->price, 2) }}</td>
                    <td style="width: 30%;" class="text-right">{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </table>

        <div class="divider"></div>

        <table class="totals-table">
            <tr class="totals-row">
                <td>Total items</td>
                <td class="text-right">{{ $order->orderItems->sum('quantity') }}</td>
            </tr>
            <tr class="totals-row">
                <td>You have saved</td>
                <td class="text-right">{{ number_format($order->discount, 2) }}</td>
            </tr>
            <tr class="totals-row">
                <td class="bold">Gross</td>
                <td class="text-right bold">{{ number_format($order->subtotal, 2) }}</td>
            </tr>
            <tr class="totals-row">
                <td>FBR POS Service Fee</td>
                <td class="text-right">{{ number_format(\App\Models\Setting::get('fbr_pos_fee', 0), 2) }}</td>
            </tr>
            <tr class="totals-row">
                <td>GST {{ \App\Models\Setting::get('tax_percentage') }}% (Included)</td>
                <td class="text-right">{{ number_format($order->grand_total - $order->subtotal - \App\Models\Setting::get('fbr_pos_fee', 0), 2) }}</td>
            </tr>
            <tr class="totals-row">
                <td class="bold">Net (Rs)</td>
                <td class="text-right bold">{{ number_format($order->grand_total, 2) }}</td>
            </tr>
        </table>

        <div class="divider"></div>
        <div class="text-center bold">Payments</div>
        <div class="divider"></div>

        <table>
            <tr class="totals-row">
                <td>Cash</td>
                <td class="text-right">{{ number_format($order->grand_total, 2) }}</td>
            </tr>
            <tr class="totals-row bold">
                <td>Total Payment</td>
                <td class="text-right">{{ number_format($order->grand_total, 2) }}</td>
            </tr>
        </table>

        <div class="divider"></div>
        <div class="urdu-text text-center">
            نوٹ: مہربانی فرما کر اپنی رسید ضرور حاصل کریں، خریدا ہوا مال واپس اور تبدیل نہیں کیا جائے گا۔ شکریہ
        </div>

        <div class="fbr-section text-center">
            <p style="font-size: 9px;">Verify through FBR TaxAsaan App or SMS at 9966</p>
        </div>
    </div>

    <!-- CUTTING LINE -->
    <div class="page-break"></div>

    <!-- SECTION 2: KITCHEN ORDER TICKET (KOT) -->
    <div class="receipt-section">
        <div class="text-center">
            <h1 style="margin: 0; font-size: 24px;">KITCHEN ORDER</h1>
            <h2 style="margin: 5px 0;">#{{ $order->order_number }}</h2>
        </div>

        <div class="heavy-divider"></div>

        <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 14px;">
            <span>TYPE: {{ strtoupper($order->type) }}</span>
            <span>{{ $order->created_at->format('H:i') }}</span>
        </div>
        @if($order->customer_name)
            <p style="margin: 5px 0; font-size: 14px;">CUSTOMER: {{ strtoupper($order->customer_name) }}</p>
        @endif

        <div class="heavy-divider"></div>

        <table>
            <thead>
                <tr style="font-size: 14px;">
                    <th style="text-align: left;">ITEM NAME</th>
                    <th style="text-align: center;">QTY</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                    <tr>
                        <td style="padding: 8px 0; font-size: 16px; font-weight: bold;">{{ strtoupper($item->menuItem->name) }}</td>
                        <td class="text-center qty">{{ $item->quantity }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="heavy-divider"></div>

        <div class="text-center">
            <p style="font-size: 14px; font-weight: bold;">{{ $order->created_at->format('d M, Y') }}</p>
            <p>Order ID: {{ $order->id }}</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            // Optional: window.print();
        }
    </script>
</body>
</html>
