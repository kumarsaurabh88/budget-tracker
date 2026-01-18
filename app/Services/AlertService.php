<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\BudgetLimit;
use App\Models\Expense;

class AlertService
{
    /**
     * Check and create alerts for a new expense
     */
    public function checkAndCreateAlerts(Expense $expense): void
    {
        $budgetLimit = BudgetLimit::where('budget_id', $expense->budget_id)
            ->where('category_id', $expense->category_id)
            ->first();

        if (!$budgetLimit) {
            return;
        }

        $categorySpent = $budgetLimit->getCategorySpent();
        $percentage = $budgetLimit->getCategoryPercentage();

        // Check if limit is exceeded
        if ($categorySpent > $budgetLimit->limit_amount) {
            $this->createLimitExceededAlert($expense->user_id, $budgetLimit, $categorySpent);
        }
        // Check if threshold is reached
        elseif ($percentage >= $budgetLimit->alert_threshold_percentage) {
            $this->createThresholdAlert($expense->user_id, $budgetLimit, $categorySpent);
        }
    }

    /**
     * Create a threshold reached alert
     */
    private function createThresholdAlert(int $userId, BudgetLimit $budgetLimit, float $categorySpent): void
    {
        $existingAlert = Alert::where('user_id', $userId)
            ->where('budget_limit_id', $budgetLimit->id)
            ->where('alert_type', 'threshold_reached')
            ->where('is_read', false)
            ->first();

        if ($existingAlert) {
            return;
        }

        Alert::create([
            'user_id' => $userId,
            'budget_limit_id' => $budgetLimit->id,
            'alert_type' => 'threshold_reached',
            'triggered_amount' => $categorySpent,
            'limit_amount' => $budgetLimit->limit_amount,
            'message' => "You've reached {$budgetLimit->alert_threshold_percentage}% of your {$budgetLimit->category->name} budget limit. " .
                         "Amount spent: \${$categorySpent} out of \${$budgetLimit->limit_amount}",
        ]);
    }

    /**
     * Create a limit exceeded alert
     */
    private function createLimitExceededAlert(int $userId, BudgetLimit $budgetLimit, float $categorySpent): void
    {
        $existingAlert = Alert::where('user_id', $userId)
            ->where('budget_limit_id', $budgetLimit->id)
            ->where('alert_type', 'limit_exceeded')
            ->where('is_read', false)
            ->first();

        if ($existingAlert) {
            return;
        }

        $overAmount = $categorySpent - $budgetLimit->limit_amount;

        Alert::create([
            'user_id' => $userId,
            'budget_limit_id' => $budgetLimit->id,
            'alert_type' => 'limit_exceeded',
            'triggered_amount' => $categorySpent,
            'limit_amount' => $budgetLimit->limit_amount,
            'message' => "You've exceeded your {$budgetLimit->category->name} budget limit by \${$overAmount}. " .
                         "Total spent: \${$categorySpent} out of \${$budgetLimit->limit_amount}",
        ]);
    }

    /**
     * Get unread alerts for a user
     */
    public function getUnreadAlerts(int $userId)
    {
        return Alert::where('user_id', $userId)
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get all alerts for a user
     */
    public function getAllAlerts(int $userId, int $limit = 50)
    {
        return Alert::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Mark alert as read
     */
    public function markAsRead(Alert $alert): void
    {
        $alert->markAsRead();
    }

    /**
     * Clear all read alerts
     */
    public function clearReadAlerts(int $userId): void
    {
        Alert::where('user_id', $userId)
            ->where('is_read', true)
            ->delete();
    }
}
