@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-5">
    <div class="col-6 col-md-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, #0d6efd, #0043a8);">
            <div class="card-body p-4 text-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-uppercase small fw-bold mb-0 opacity-75">Today's Sales</h6>
                    <i class="bi bi-cart-check fs-4"></i>
                </div>
                <h2 class="mb-0 fw-bold">{{ \App\Models\Setting::get('currency_symbol', 'Rs.') }} {{ number_format($todaySales) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, #dc3545, #a71d2a);">
            <div class="card-body p-4 text-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-uppercase small fw-bold mb-0 opacity-75">Today's Expenses</h6>
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
                <h2 class="mb-0 fw-bold">{{ \App\Models\Setting::get('currency_symbol', 'Rs.') }} {{ number_format($todayExpenses) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, #198754, #0f5132);">
            <div class="card-body p-4 text-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-uppercase small fw-bold mb-0 opacity-75">Today's Profit</h6>
                    <i class="bi bi-graph-up-arrow fs-4"></i>
                </div>
                <h2 class="mb-0 fw-bold">{{ \App\Models\Setting::get('currency_symbol', 'Rs.') }} {{ number_format($netProfit) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, #ffc107, #997404);">
            <div class="card-body p-4 text-dark">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-uppercase small fw-bold mb-0 opacity-75">Low Stock</h6>
                    <i class="bi bi-box-seam fs-4"></i>
                </div>
                <h2 class="mb-0 fw-bold">{{ $lowStockCount }} <span class="fs-6 opacity-75">items</span></h2>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin() || auth()->user()->isShopBoy())
<div class="row mb-5">
    <div class="col-12">
        <div class="card border-0" style="background-color: rgba(255,255,255,0.02);">
            <div class="card-body p-4">
                <h5 class="card-title mb-4 fw-bold text-white">Quick Actions</h5>
                <div class="row g-3">
                    @if(auth()->user()->isShopBoy())
                    <div class="col-6 col-md-3">
                        <a href="{{ route('pos.index') }}" class="btn btn-primary w-100 py-3 d-flex flex-column align-items-center">
                            <i class="bi bi-plus-circle mb-2 fs-3"></i> NEW ORDER
                        </a>
                    </div>
                    @endif
                    <div class="col-6 col-md-3">
                        <a href="{{ route('ingredients.index') }}" class="btn btn-dark border-secondary w-100 py-3 d-flex flex-column align-items-center">
                            <i class="bi bi-box mb-2 fs-3"></i> INVENTORY
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a href="{{ route('expenses.index') }}" class="btn btn-dark border-secondary w-100 py-3 d-flex flex-column align-items-center">
                            <i class="bi bi-cash-coin mb-2 fs-3"></i> EXPENSES
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a href="{{ route('reports.index') }}" class="btn btn-dark border-secondary w-100 py-3 d-flex flex-column align-items-center">
                            <i class="bi bi-file-earmark-bar-graph mb-2 fs-3"></i> REPORTS
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row g-4">
    <div class="col-md-7">
        <div class="card h-100 border-0">
            <div class="card-header border-0 bg-transparent py-4">
                <h5 class="mb-0 fw-bold">Recent Orders</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Type</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $recentOrders = \App\Models\Order::latest()->take(6)->get(); @endphp
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td class="ps-4 fw-bold text-white">{{ $order->order_number }}</td>
                                    <td><span class="badge bg-secondary opacity-75">{{ $order->type }}</span></td>
                                    <td class="text-end pe-4 fw-bold text-orange">{{ \App\Models\Setting::get('currency_symbol', 'Rs.') }} {{ number_format($order->grand_total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">No recent orders</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card h-100 border-0">
            <div class="card-header border-0 bg-transparent py-4">
                <h5 class="mb-0 fw-bold">Stock Alerts</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Ingredient</th>
                                <th class="text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $lowStockItems = \App\Models\Ingredient::whereColumn('current_quantity', '<=', 'min_stock')->take(6)->get(); @endphp
                            @forelse($lowStockItems as $item)
                                <tr>
                                    <td class="ps-4 fw-bold text-white">{{ $item->name }}</td>
                                    <td class="text-end pe-4">
                                        <span class="text-danger small fw-bold">{{ $item->current_quantity }} {{ $item->unit }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center py-5 text-muted">All stock is sufficient</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
