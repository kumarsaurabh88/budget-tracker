<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\BudgetLimit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Auth::user()->budgets()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('budgets.index', compact('budgets'));
    }

    public function create()
    {
        $categories = Auth::user()->categories;

        return view('budgets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'monthly_limit' => 'required|numeric|min:0.01',
            'month' => 'required|date_format:Y-m|unique:budgets,month,NULL,id,user_id,' . Auth::id(),
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['is_active'] = true;

        $budget = Budget::create($validated);

        return redirect()->route('budgets.show', $budget)
            ->with('success', 'Budget created successfully!');
    }

    public function show(Budget $budget)
    {
        $this->authorize('view', $budget);

        $expenses = $budget->expenses()
            ->with('category')
            ->orderBy('expense_date', 'desc')
            ->get();

        $expensesByCategory = $budget->expenses()
            ->with('category')
            ->get()
            ->groupBy('category_id')
            ->map(function ($items, $categoryId) {
                $category = $items->first()->category;
                return [
                    'category' => $category->name,
                    'color' => $category->color ?? '#6B7280',
                    'total' => $items->sum('amount')
                ];
            })
            ->values();

        return view('budgets.show', compact(
            'budget',
            'expenses',
            'expensesByCategory'
        ));
    }

    public function edit(Budget $budget)
    {
        $this->authorize('update', $budget);

        return view('budgets.edit', compact('budget'));
    }

    public function update(Request $request, Budget $budget)
    {
        $this->authorize('update', $budget);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'monthly_limit' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $budget->update($validated);

        return redirect()->route('budgets.show', $budget)
            ->with('success', 'Budget updated successfully!');
    }

    public function destroy(Budget $budget)
    {
        $this->authorize('delete', $budget);

        $budget->delete();

        return redirect()->route('budgets.index')
            ->with('success', 'Budget deleted successfully!');
    }

    public function setLimits(Budget $budget)
    {
        $this->authorize('update', $budget);

        $categories = Auth::user()->categories;
        $existingLimits = $budget->budgetLimits()->pluck('limit_amount', 'category_id');
        $existingThresholds = $budget->budgetLimits()->pluck('alert_threshold_percentage', 'category_id');

        return view('budgets.set-limits', compact('budget', 'categories', 'existingLimits', 'existingThresholds'));
    }

    public function saveLimits(Request $request, Budget $budget)
    {
        $this->authorize('update', $budget);

        $validated = $request->validate([
            'limits' => 'required|array',
            'limits.*.category_id' => 'required|integer|exists:categories,id',
            'limits.*.limit_amount' => 'required|numeric|min:0.01',
            'limits.*.alert_threshold_percentage' => 'required|numeric|min:1|max:100',
        ]);

        foreach ($validated['limits'] as $limit) {
            BudgetLimit::updateOrCreate(
                [
                    'budget_id' => $budget->id,
                    'category_id' => $limit['category_id'],
                ],
                [
                    'limit_amount' => $limit['limit_amount'],
                    'alert_threshold_percentage' => $limit['alert_threshold_percentage'],
                ]
            );
        }

        return redirect()->route('budgets.show', $budget)
            ->with('success', 'Budget limits saved successfully!');
    }
}
