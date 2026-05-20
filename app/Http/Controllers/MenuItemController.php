<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\MenuItem;
use App\Models\Recipe;
use App\Models\RecipeItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::with('category')->get();
        $categories = Category::all();
        return view('menu-items.index', compact('menuItems', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'price' => 'required|numeric',
        ]);

        MenuItem::create($request->all());
        return back()->with('success', 'Menu item created!');
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'price' => 'required|numeric',
        ]);

        $menuItem->update($request->all());
        return back()->with('success', 'Menu item updated!');
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();
        return back()->with('success', 'Menu item deleted!');
    }

    public function recipe(MenuItem $menuItem)
    {
        $menuItem->load('recipe.recipeItems.ingredient');
        $ingredients = Ingredient::all();
        return view('menu-items.recipe', compact('menuItem', 'ingredients'));
    }

    public function updateRecipe(Request $request, MenuItem $menuItem)
    {
        $recipe = Recipe::firstOrCreate(['menu_item_id' => $menuItem->id]);
        
        // Clear existing recipe items
        $recipe->recipeItems()->delete();

        if ($request->has('ingredients')) {
            foreach ($request->ingredients as $ing) {
                if ($ing['id'] && $ing['quantity'] > 0) {
                    RecipeItem::create([
                        'recipe_id' => $recipe->id,
                        'ingredient_id' => $ing['id'],
                        'quantity' => $ing['quantity'],
                    ]);
                }
            }
        }

        return redirect()->route('menu-items.index')->with('success', 'Recipe updated!');
    }
}
