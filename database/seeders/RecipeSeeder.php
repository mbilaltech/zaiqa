<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\MenuItem;
use App\Models\Recipe;
use App\Models\RecipeItem;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $tikka = MenuItem::where('name', 'Chicken Tikka')->first();
        $chicken = Ingredient::where('name', 'Chicken')->first();
        $masala = Ingredient::where('name', 'Masala')->first();
        $coal = Ingredient::where('name', 'Coal')->first();

        if ($tikka && $chicken && $masala && $coal) {
            $recipe = Recipe::create(['menu_item_id' => $tikka->id]);
            
            RecipeItem::create(['recipe_id' => $recipe->id, 'ingredient_id' => $chicken->id, 'quantity' => 0.25]);
            RecipeItem::create(['recipe_id' => $recipe->id, 'ingredient_id' => $masala->id, 'quantity' => 0.02]);
            RecipeItem::create(['recipe_id' => $recipe->id, 'ingredient_id' => $coal->id, 'quantity' => 0.01]);
        }
    }
}
