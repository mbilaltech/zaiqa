<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $todaySales = Order::whereDate('created_at', $today)
            ->where('status', '!=', 'Cancelled')
            ->sum('grand_total');

        $todayExpenses = Expense::whereDate('date', $today)
            ->sum('amount');

        $netProfit = $todaySales - $todayExpenses;

        $lowStockCount = Ingredient::whereColumn('current_quantity', '<=', 'min_stock')->count();
        $totalStockItems = Ingredient::count();

        return view('dashboard', compact(
            'todaySales',
            'todayExpenses',
            'netProfit',
            'lowStockCount',
            'totalStockItems'
        ));
    }
}
