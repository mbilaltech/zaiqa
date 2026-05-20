<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        $categories = Category::with('menuItems')->get();
        $taxPercentage = Setting::get('tax_percentage', 0);
        $fbrPosFee = Setting::get('fbr_pos_fee', 0);
        return view('pos.index', compact('categories', 'taxPercentage', 'fbrPosFee'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'type' => 'required',
                'items' => 'required|array|min:1',
                'subtotal' => 'required|numeric',
                'grand_total' => 'required|numeric',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => implode(' ', \Illuminate\Support\Arr::flatten($e->errors())),
                'errors' => $e->errors()
            ], 422);
        }

        return DB::transaction(function () use ($request) {
            $orderNumber = 'ORD-' . time();
            
            $order = Order::create([
                'order_number' => $orderNumber,
                'type' => $request->type,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'subtotal' => $request->subtotal,
                'discount' => $request->discount ?? 0,
                'grand_total' => $request->grand_total,
                'status' => 'Pending',
                'special_instructions' => $request->special_instructions,
            ]);

            foreach ($request->items as $item) {
                $menuItem = MenuItem::findOrFail($item['id']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $item['quantity'],
                    'price' => $menuItem->price,
                    'total' => $menuItem->price * $item['quantity'],
                ]);

                // Deduct Inventory based on Recipe
                $this->deductInventory($menuItem, $item['quantity']);
            }

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully!',
                'order_id' => $order->id
            ]);
        });
    }

    private function deductInventory($menuItem, $orderQuantity)
    {
        $recipe = $menuItem->recipe;
        if (!$recipe) return;

        foreach ($recipe->recipeItems as $recipeItem) {
            $ingredient = $recipeItem->ingredient;
            $deductQuantity = $recipeItem->quantity * $orderQuantity;

            $ingredient->decrement('current_quantity', $deductQuantity);

            StockTransaction::create([
                'ingredient_id' => $ingredient->id,
                'type' => 'out',
                'quantity' => $deductQuantity,
                'note' => "Order deduction for {$menuItem->name}",
            ]);
        }
    }

    public function orders()
    {
        $orders = Order::latest()->paginate(15);
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('orderItems.menuItem');
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated!');
    }

    public function printMerged(Order $order)
    {
        $order->load('orderItems.menuItem');
        return view('orders.print-merged', compact('order'));
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return back()->with('success', 'Order deleted successfully!');
    }
}
