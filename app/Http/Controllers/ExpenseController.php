<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::latest()->paginate(15);
        $categories = ['Gas', 'Vegetables', 'Salary', 'Electricity', 'Miscellaneous'];
        return view('expenses.index', compact('expenses', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'category' => 'required',
            'amount' => 'required|numeric',
        ]);

        Expense::create($request->all());
        return back()->with('success', 'Expense recorded!');
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'date' => 'required|date',
            'category' => 'required',
            'amount' => 'required|numeric',
        ]);

        $expense->update($request->all());
        return back()->with('success', 'Expense updated!');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return back()->with('success', 'Expense deleted!');
    }
}
