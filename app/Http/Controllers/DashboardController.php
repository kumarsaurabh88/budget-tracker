<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $currentBudget = $user->getCurrentBudget();

        if (!$currentBudget) {
            return redirect()->route('budgets.create')
                ->with('message', 'Create your monthly budget to get started!');
        }

        $totalSpent = $currentBudget->getTotalSpent();
        $remainingBudget = $currentBudget->getRemainingBudget();
        $budgetPercentage = $currentBudget->getBudgetPercentage();

        // Get expenses by category
        $expensesByCategory = $currentBudget->expenses()
            ->with('category')
            ->groupBy('category_id')
            ->selectRaw('category_id, SUM(amount) as total')
            ->get()
            ->map(function ($item) {
                return [
                    'category' => $item->category->name ?? 'Unknown',
                    'amount' => $item->total,
                    'color' => $item->category->color ?? '#3498db',
                ];
            });

        // Get recent expenses
        $recentExpenses = $currentBudget->expenses()
            ->with('category')
            ->orderBy('expense_date', 'desc')
            ->limit(10)
            ->get();

        // Get unread alerts
        $alerts = $user->alerts()
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get budget limit status
        $budgetLimits = $currentBudget->budgetLimits()
            ->with('category')
            ->get()
            ->map(function ($limit) {
                return [
                    'category' => $limit->category->name,
                    'spent' => $limit->getCategorySpent(),
                    'limit' => $limit->limit_amount,
                    'percentage' => $limit->getCategoryPercentage(),
                    'status' => $this->getStatusLabel($limit),
                ];
            });

        return view('dashboard', compact(
            'currentBudget',
            'totalSpent',
            'remainingBudget',
            'budgetPercentage',
            'expensesByCategory',
            'recentExpenses',
            'alerts',
            'budgetLimits'
        ));
    }

    private function getStatusLabel($budgetLimit)
    {
        if ($budgetLimit->isLimitExceeded()) {
            return 'exceeded';
        } elseif ($budgetLimit->isThresholdReached()) {
            return 'warning';
        }
        return 'on-track';
    }
}
