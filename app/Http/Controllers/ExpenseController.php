<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Expense;
use App\Services\AlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    protected AlertService $alertService;

    public function __construct(AlertService $alertService)
    {
        $this->alertService = $alertService;
    }

    public function create(Budget $budget)
    {
        $this->authorize('view', $budget);

        $categories = Auth::user()->categories;

        return view('expenses.create', compact('budget', 'categories'));
    }

    public function store(Request $request, Budget $budget)
    {
        $this->authorize('view', $budget);

        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['budget_id'] = $budget->id;

        $expense = Expense::create($validated);

        // Check and create alerts
        $this->alertService->checkAndCreateAlerts($expense);

        return redirect()->route('budgets.show', $budget)
            ->with('success', 'Expense recorded successfully!');
    }

    public function edit(Expense $expense)
    {
        $this->authorize('update', $expense);

        $categories = Auth::user()->categories;

        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $this->authorize('update', $expense);

        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $expense->update($validated);

        // Re-check alerts after update
        $this->alertService->checkAndCreateAlerts($expense);

        return redirect()->route('budgets.show', $expense->budget)
            ->with('success', 'Expense updated successfully!');
    }

    public function destroy(Expense $expense)
    {
        $this->authorize('delete', $expense);

        $budget = $expense->budget;
        $expense->delete();

        return redirect()->route('budgets.show', $budget)
            ->with('success', 'Expense deleted successfully!');
    }

    public function list(Budget $budget)
    {
        $this->authorize('view', $budget);

        $expenses = $budget->expenses()
            ->with('category')
            ->orderBy('expense_date', 'desc')
            ->paginate(25);

        return view('expenses.list', compact('budget', 'expenses'));
    }
}
