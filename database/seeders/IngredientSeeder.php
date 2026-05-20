<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = [
            ['name' => 'Chicken', 'unit' => 'kg', 'current_quantity' => 50, 'min_stock' => 10],
            ['name' => 'Beef', 'unit' => 'kg', 'current_quantity' => 30, 'min_stock' => 5],
            ['name' => 'Masala', 'unit' => 'kg', 'current_quantity' => 10, 'min_stock' => 2],
            ['name' => 'Coal', 'unit' => 'kg', 'current_quantity' => 100, 'min_stock' => 20],
            ['name' => 'Oil', 'unit' => 'liter', 'current_quantity' => 20, 'min_stock' => 5],
            ['name' => 'Soft Drinks', 'unit' => 'piece', 'current_quantity' => 200, 'min_stock' => 50],
            ['name' => 'Vegetables', 'unit' => 'kg', 'current_quantity' => 20, 'min_stock' => 5],
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::create($ingredient);
        }
    }
}
