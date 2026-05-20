<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $bbq = Category::where('name', 'BBQ')->first();
        $karahi = Category::where('name', 'Karahi')->first();
        $drinks = Category::where('name', 'Drinks')->first();
        $fastFood = Category::where('name', 'Fast Food')->first();

        $items = [
            ['category_id' => $bbq->id, 'name' => 'Chicken Tikka', 'price' => 250],
            ['category_id' => $bbq->id, 'name' => 'Seekh Kabab', 'price' => 300],
            ['category_id' => $karahi->id, 'name' => 'Chicken Karahi', 'price' => 1200],
            ['category_id' => $drinks->id, 'name' => 'Pepsi 500ml', 'price' => 60],
            ['category_id' => $fastFood->id, 'name' => 'Zinger Burger', 'price' => 350],
        ];

        foreach ($items as $item) {
            MenuItem::create($item);
        }
    }
}
