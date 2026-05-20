@extends('layouts.app')

@section('title', 'Sales Report')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('reports.sales') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Start Date</label>
                <input type="date" class="form-control" name="start_date" value="{{ $start->format('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">End Date</label>
                <input type="date" class="form-control" name="end_date" value="{{ $end->format('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Sales Data ({{ $start->format('d M, Y') }} - {{ $end->format('d M, Y') }})</h5>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary no-print">Print</button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Order #</th>
                        <th>Type</th>
                        <th>Subtotal</th>
                        <th>Tax</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalSales = 0; @endphp
                    @forelse($orders as $order)
                        @php $totalSales += $order->grand_total; @endphp
                        <tr>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->type }}</td>
                            <td>{{ number_format($order->subtotal) }}</td>
                            <td>{{ number_format($order->grand_total - $order->subtotal) }}</td>
                            <td>{{ number_format($order->grand_total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No sales found for this period</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">Total Sales:</th>
                        <th>{{ \App\Models\Setting::get('currency_symbol') }} {{ number_format($totalSales) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
