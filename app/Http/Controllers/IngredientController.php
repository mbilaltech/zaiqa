<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::all();
        return view('ingredients.index', compact('ingredients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:ingredients',
            'unit' => 'required',
            'current_quantity' => 'required|numeric',
            'min_stock' => 'required|numeric',
        ]);

        Ingredient::create($request->all());
        return back()->with('success', 'Ingredient created!');
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $request->validate([
            'name' => 'required|unique:ingredients,name,' . $ingredient->id,
            'unit' => 'required',
            'min_stock' => 'required|numeric',
        ]);

        $ingredient->update($request->all());
        return back()->with('success', 'Ingredient updated!');
    }

    public function updateStock(Request $request, Ingredient $ingredient)
    {
        $request->validate([
            'type' => 'required|in:in,out',
            'quantity' => 'required|numeric|min:0.001',
        ]);

        return DB::transaction(function () use ($request, $ingredient) {
            if ($request->type == 'in') {
                $ingredient->increment('current_quantity', $request->quantity);
            } else {
                $ingredient->decrement('current_quantity', $request->quantity);
            }

            StockTransaction::create([
                'ingredient_id' => $ingredient->id,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'note' => $request->note ?? 'Manual stock adjustment',
            ]);

            return back()->with('success', 'Stock updated successfully!');
        });
    }

    public function destroy(Ingredient $ingredient)
    {
        if ($ingredient->recipeItems()->count() > 0) {
            return back()->with('error', 'Cannot delete ingredient used in recipes!');
        }
        $ingredient->delete();
        return back()->with('success', 'Ingredient deleted!');
    }
}
