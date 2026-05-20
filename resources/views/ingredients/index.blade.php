@extends('layouts.app')

@section('title', 'Inventory Management')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Add New Ingredient</h5>
                <form action="{{ route('ingredients.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required placeholder="e.g. Chicken">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unit</label>
                        <select class="form-select" name="unit" required>
                            <option value="kg">kg</option>
                            <option value="gram">gram</option>
                            <option value="liter">liter</option>
                            <option value="piece">piece</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Opening Quantity</label>
                        <input type="number" step="0.001" class="form-control" name="current_quantity" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Min Stock Level</label>
                        <input type="number" step="0.001" class="form-control" name="min_stock" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Ingredient</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Current Stock</th>
                                <th>Min Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ingredients as $ing)
                                <tr>
                                    <td>{{ $ing->name }} ({{ $ing->unit }})</td>
                                    <td class="fw-bold {{ $ing->current_quantity <= $ing->min_stock ? 'text-danger' : 'text-success' }}">
                                        {{ $ing->current_quantity }} {{ $ing->unit }}
                                    </td>
                                    <td>{{ $ing->min_stock }} {{ $ing->unit }}</td>
                                    <td>
                                        @if($ing->current_quantity <= $ing->min_stock)
                                            <span class="badge bg-danger">Low Stock</span>
                                        @else
                                            <span class="badge bg-success">Normal</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#stockModal{{ $ing->id }}">Update Stock</button>
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $ing->id }}">Edit</button>
                                        </div>

                                        <!-- Stock Update Modal -->
                                        <div class="modal fade" id="stockModal{{ $ing->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Update Stock: {{ $ing->name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('ingredients.updateStock', $ing) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Transaction Type</label>
                                                                <select class="form-select" name="type" required>
                                                                    <option value="in">Stock In (Purchase)</option>
                                                                    <option value="out">Stock Out (Waste/Adjustment)</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Quantity ({{ $ing->unit }})</label>
                                                                <input type="number" step="0.001" class="form-control" name="quantity" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Note</label>
                                                                <input type="text" class="form-control" name="note" placeholder="e.g. Weekly purchase">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Update Stock</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal{{ $ing->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Ingredient</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('ingredients.update', $ing) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Name</label>
                                                                <input type="text" class="form-control" name="name" value="{{ $ing->name }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Unit</label>
                                                                <select class="form-select" name="unit" required>
                                                                    <option value="kg" {{ $ing->unit == 'kg' ? 'selected' : '' }}>kg</option>
                                                                    <option value="gram" {{ $ing->unit == 'gram' ? 'selected' : '' }}>gram</option>
                                                                    <option value="liter" {{ $ing->unit == 'liter' ? 'selected' : '' }}>liter</option>
                                                                    <option value="piece" {{ $ing->unit == 'piece' ? 'selected' : '' }}>piece</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Min Stock Level</label>
                                                                <input type="number" step="0.001" class="form-control" name="min_stock" value="{{ $ing->min_stock }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Update Ingredient</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
