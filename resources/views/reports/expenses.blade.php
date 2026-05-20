@extends('layouts.app')

@section('title', 'Expense Report')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('reports.expenses') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Start Date</label>
                <input type="date" class="form-control" name="start_date" value="{{ $start->format('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">End Date</label>
                <input type="date" class="form-control" name="end_date" value="{{ $end->format('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-danger w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-danger">
    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Expense Data ({{ $start->format('d M, Y') }} - {{ $end->format('d M, Y') }})</h5>
        <button onclick="window.print()" class="btn btn-sm btn-outline-light no-print">Print</button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalExp = 0; @endphp
                    @forelse($expenses as $exp)
                        @php $totalExp += $exp->amount; @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($exp->date)->format('d/m/Y') }}</td>
                            <td>{{ $exp->category }}</td>
                            <td>{{ $exp->description }}</td>
                            <td class="text-end">{{ number_format($exp->amount) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No expenses found for this period</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="text-danger">
                    <tr>
                        <th colspan="3" class="text-end">Total Expenses:</th>
                        <th class="text-end">{{ \App\Models\Setting::get('currency_symbol') }} {{ number_format($totalExp) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
