@extends('layouts.app')

@section('title', 'Order Details: ' . $order->order_number)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Order Items</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->menuItem->name }}</td>
                                    <td class="text-center">{{ number_format($item->price) }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format($item->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Subtotal:</th>
                                <th class="text-end">{{ number_format($order->subtotal) }}</th>
                            </tr>
                            @if($order->discount > 0)
                                <tr>
                                    <th colspan="3" class="text-end">Discount:</th>
                                    <th class="text-end">-{{ number_format($order->discount) }}</th>
                                </tr>
                            @endif
                            <tr class="fs-5">
                                <th colspan="3" class="text-end">Grand Total:</th>
                                <th class="text-end text-primary">{{ \App\Models\Setting::get('currency_symbol') }} {{ number_format($order->grand_total) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Order Info</h5>
            </div>
            <div class="card-body">
                <p><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
                <p><strong>Type:</strong> {{ $order->type }}</p>
                <p><strong>Customer:</strong> {{ $order->customer_name ?? 'N/A' }}</p>
                
                <hr>

                <div class="d-grid gap-2">
                    <a href="{{ route('orders.print', $order) }}" target="_blank" class="btn btn-outline-primary">
                        <i class="bi bi-printer"></i> Print Bill & KOT
                    </a>
                    <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this order?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100 mt-2">
                            <i class="bi bi-trash"></i> Delete Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
