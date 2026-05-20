<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill - {{ $order->order_number }}</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            width: 80mm;
            margin: 0 auto;
            padding: 5mm;
            color: #000;
            background: #fff;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider { border-bottom: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        .item-row td { padding: 2px 0; }
        .totals-row td { padding: 1px 0; }
        .fbr-section { margin-top: 15px; font-size: 10px; }
        .urdu-text { font-family: 'Urdu Typesetting', 'Noto Nastaliq Urdu', serif; direction: rtl; font-size: 14px; margin: 10px 0; }
        @media print {
            body { width: 80mm; padding: 2mm; }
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
        <h2 style="margin: 0; text-transform: uppercase;">{{ \App\Models\Setting::get('restaurant_name') }}</h2>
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
            @php $taxRate = \App\Models\Setting::get('tax_percentage', 0); @endphp
            @if($taxRate > 0)
                <tr style="font-size: 10px;">
                    <td colspan="3" class="text-center">{{ $taxRate }}% GST</td>
                </tr>
            @endif
        @endforeach
    </table>

    <div class="divider"></div>

    <table class="totals-table">
        <tr class="totals-row">
            <td>Total items</td>
            <td class="text-right">{{ $order->orderItems->sum('quantity') }}</td>
        </tr>
        <div class="divider"></div>
        <tr class="totals-row">
            <td>You have saved</td>
            <td class="text-right">{{ number_format($order->discount, 2) }}</td>
        </tr>
        <div class="divider"></div>
        <tr class="totals-row">
            <td class="bold">Gross</td>
            <td class="text-right bold">{{ number_format($order->subtotal, 2) }}</td>
        </tr>
        <div class="divider"></div>
        <tr class="totals-row">
            <td>FBR POS Service Fee</td>
            <td class="text-right">{{ number_format(\App\Models\Setting::get('fbr_pos_fee', 0), 2) }}</td>
        </tr>
        <div class="divider"></div>
        <tr class="totals-row">
            <td>GST {{ \App\Models\Setting::get('tax_percentage') }}%</td>
            <td class="text-right">{{ number_format($order->grand_total - $order->subtotal - \App\Models\Setting::get('fbr_pos_fee', 0), 2) }}</td>
        </tr>
        <div class="divider"></div>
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
        <div class="divider"></div>
        <tr class="totals-row bold">
            <td>Total Payment</td>
            <td class="text-right">{{ number_format($order->grand_total, 2) }}</td>
        </tr>
        <tr class="totals-row">
            <td>Change Due</td>
            <td class="text-right">0.00</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="urdu-text text-center">
        نوٹ: مہربانی فرما کر اپنی رسید ضرور حاصل کریں، خریدا ہوا مال واپس اور تبدیل نہیں کیا جائے گا۔ شکریہ
    </div>

    <div class="divider"></div>

    <div class="fbr-section text-center">
        <p style="margin-bottom: 5px;">FBR Invoice #<br><strong>{{ strtoupper(Str::random(10)) }}{{ $order->id }}*test*</strong></p>
        <div style="display: flex; justify-content: space-around; align-items: center; margin: 10px 0;">
            <div style="border: 1px solid #000; padding: 5px; width: 60px;">
                <span class="bold">FBR</span><br>
                <span style="font-size: 8px;">POS</span>
            </div>
            <div style="border: 1px solid #000; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                <span style="font-size: 8px;">QR CODE</span>
            </div>
        </div>
        <p style="margin-top: 10px; font-size: 9px;">Verify this invoice through FBR TaxAsaan MobileApp or SMS at 9966 and win exciting prizes in draw</p>
    </div>

    <div class="divider"></div>
    <div class="text-center" style="font-size: 10px; margin-top: 10px;">
        {{ \App\Models\Setting::get('receipt_footer') }}<br>
        Software by Trae AI
    </div>

    <script>
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
