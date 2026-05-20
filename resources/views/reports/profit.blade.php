@extends('layouts.app')

@section('title', 'Profit & Loss Report')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('reports.profit') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Start Date</label>
                <input type="date" class="form-control" name="start_date" value="{{ $start->format('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">End Date</label>
                <input type="date" class="form-control" name="end_date" value="{{ $end->format('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-success w-100">Calculate</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h6>Total Sales</h6>
                <h2>{{ \App\Models\Setting::get('currency_symbol') }} {{ number_format($sales) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h6>Total Expenses</h6>
                <h2>{{ \App\Models\Setting::get('currency_symbol') }} {{ number_format($expenses) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-{{ ($sales - $expenses) >= 0 ? 'success' : 'dark' }} text-white">
            <div class="card-body text-center">
                <h6>Net Profit / Loss</h6>
                <h2>{{ \App\Models\Setting::get('currency_symbol') }} {{ number_format($sales - $expenses) }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <h5>Summary Table</h5>
        <table class="table">
            <tr>
                <td>Total Revenue (Sales)</td>
                <td class="text-end text-primary fw-bold">+ {{ number_format($sales) }}</td>
            </tr>
            <tr>
                <td>Total Operating Expenses</td>
                <td class="text-end text-danger fw-bold">- {{ number_format($expenses) }}</td>
            </tr>
            <tr class="fs-5" style="background-color: rgba(255,255,255,0.05);">
                <td class="fw-bold">Net Result</td>
                <td class="text-end fw-bold {{ ($sales - $expenses) >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ ($sales - $expenses) >= 0 ? 'Profit' : 'Loss' }}: 
                    {{ \App\Models\Setting::get('currency_symbol') }} {{ number_format(abs($sales - $expenses)) }}
                </td>
            </tr>
        </table>
    </div>
</div>
@endsection
