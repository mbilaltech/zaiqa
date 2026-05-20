@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="row g-4">
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-cart-check fs-1 text-primary mb-3"></i>
                <h5>Sales Report</h5>
                <p class="text-muted small">View daily and periodic sales data.</p>
                <a href="{{ route('reports.sales') }}" class="btn btn-outline-primary w-100">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack fs-1 text-danger mb-3"></i>
                <h5>Expense Report</h5>
                <p class="text-muted small">Track all expenses recorded in the system.</p>
                <a href="{{ route('reports.expenses') }}" class="btn btn-outline-danger w-100">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-pie-chart fs-1 text-success mb-3"></i>
                <h5>Profit & Loss</h5>
                <p class="text-muted small">Calculate net profit after deducting expenses.</p>
                <a href="{{ route('reports.profit') }}" class="btn btn-outline-success w-100">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-box-seam fs-1 text-warning mb-3"></i>
                <h5>Stock Report</h5>
                <p class="text-muted small">Check current inventory levels and low stock items.</p>
                <a href="{{ route('reports.inventory') }}" class="btn btn-outline-warning w-100">View Report</a>
            </div>
        </div>
    </div>
</div>
@endsection
