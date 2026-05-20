@extends('layouts.app')

@section('title', 'Recipe for ' . $menuItem->name)

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('menu-items.updateRecipe', $menuItem) }}" method="POST">
                    @csrf
                    <div id="recipe-items-container">
                        @php $recipeItems = $menuItem->recipe ? $menuItem->recipe->recipeItems : collect(); @endphp
                        
                        @forelse($recipeItems as $index => $recipeItem)
                            <div class="row mb-3 recipe-row">
                                <div class="col-md-6">
                                    <label class="form-label">Ingredient</label>
                                    <select class="form-select" name="ingredients[{{ $index }}][id]" required>
                                        @foreach($ingredients as $ing)
                                            <option value="{{ $ing->id }}" {{ $recipeItem->ingredient_id == $ing->id ? 'selected' : '' }}>
                                                {{ $ing->name }} ({{ $ing->unit }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Quantity per portion</label>
                                    <input type="number" step="0.001" class="form-control" name="ingredients[{{ $index }}][quantity]" value="{{ $recipeItem->quantity }}" required>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">Remove</button>
                                </div>
                            </div>
                        @empty
                            <div class="row mb-3 recipe-row">
                                <div class="col-md-6">
                                    <label class="form-label">Ingredient</label>
                                    <select class="form-select" name="ingredients[0][id]" required>
                                        <option value="">Select Ingredient</option>
                                        @foreach($ingredients as $ing)
                                            <option value="{{ $ing->id }}">{{ $ing->name }} ({{ $ing->unit }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Quantity per portion</label>
                                    <input type="number" step="0.001" class="form-control" name="ingredients[0][quantity]" required>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">Remove</button>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" onclick="addRow()">Add Ingredient</button>
                        <div>
                            <a href="{{ route('menu-items.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Recipe</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let rowCount = {{ $recipeItems->count() > 0 ? $recipeItems->count() : 1 }};

    function addRow() {
        const container = document.getElementById('recipe-items-container');
        const firstRow = container.querySelector('.recipe-row');
        const newRow = firstRow.cloneNode(true);
        
        // Update input names
        const selects = newRow.querySelectorAll('select');
        const inputs = newRow.querySelectorAll('input');
        
        selects.forEach(s => {
            s.name = `ingredients[${rowCount}][id]`;
            s.value = '';
        });
        inputs.forEach(i => {
            i.name = `ingredients[${rowCount}][quantity]`;
            i.value = '';
        });
        
        container.appendChild(newRow);
        rowCount++;
    }

    function removeRow(btn) {
        const rows = document.querySelectorAll('.recipe-row');
        if (rows.length > 1) {
            btn.closest('.recipe-row').remove();
        } else {
            alert('At least one ingredient is required or leave it empty to clear recipe.');
        }
    }
</script>
@endsection
