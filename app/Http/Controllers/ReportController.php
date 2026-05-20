<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function sales(Request $request)
    {
        $start = $request->start_date ? Carbon::parse($request->start_date) : Carbon::today();
        $end = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::today()->endOfDay();

        $orders = Order::whereBetween('created_at', [$start, $end])
            ->where('status', '!=', 'Cancelled')
            ->get();

        return view('reports.sales', compact('orders', 'start', 'end'));
    }

    public function expenses(Request $request)
    {
        $start = $request->start_date ? Carbon::parse($request->start_date) : Carbon::today();
        $end = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::today()->endOfDay();

        $expenses = Expense::whereBetween('date', [$start, $end])->get();

        return view('reports.expenses', compact('expenses', 'start', 'end'));
    }

    public function profit(Request $request)
    {
        $start = $request->start_date ? Carbon::parse($request->start_date) : Carbon::today()->startOfMonth();
        $end = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::today()->endOfDay();

        $sales = Order::whereBetween('created_at', [$start, $end])
            ->where('status', '!=', 'Cancelled')
            ->sum('grand_total');

        $expenses = Expense::whereBetween('date', [$start, $end])->sum('amount');

        return view('reports.profit', compact('sales', 'expenses', 'start', 'end'));
    }

    public function inventory()
    {
        $ingredients = Ingredient::all();
        return view('reports.inventory', compact('ingredients'));
    }
}
