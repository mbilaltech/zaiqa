@extends('layouts.app')

@section('title', 'Inventory Stock Report')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Current Stock Status</h5>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary no-print">Print</button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Ingredient Name</th>
                        <th>Unit</th>
                        <th class="text-center">Current Quantity</th>
                        <th class="text-center">Min Stock Level</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ingredients as $ing)
                        <tr>
                            <td>{{ $ing->name }}</td>
                            <td>{{ $ing->unit }}</td>
                            <td class="text-center fw-bold {{ $ing->current_quantity <= $ing->min_stock ? 'text-danger' : '' }}">
                                {{ $ing->current_quantity }}
                            </td>
                            <td class="text-center">{{ $ing->min_stock }}</td>
                            <td>
                                @if($ing->current_quantity <= $ing->min_stock)
                                    <span class="badge bg-danger">Low Stock - Restock Required</span>
                                @else
                                    <span class="badge bg-success">In Stock</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
