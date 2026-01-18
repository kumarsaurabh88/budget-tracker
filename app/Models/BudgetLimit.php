<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetLimit extends Model
{
    use HasFactory;

    protected $fillable = [
        'budget_id',
        'category_id',
        'limit_amount',
        'alert_threshold_percentage',
    ];

    protected $casts = [
        'limit_amount' => 'decimal:2',
        'alert_threshold_percentage' => 'decimal:2',
    ];

    public function budget(): BelongsTo
    {
        return $this->belongsTo(Budget::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    public function getCategorySpent()
    {
        return $this->category->expenses()
            ->where('budget_id', $this->budget_id)
            ->sum('amount');
    }

    public function getCategoryRemainingBudget()
    {
        return $this->limit_amount - $this->getCategorySpent();
    }

    public function getCategoryPercentage()
    {
        $spent = $this->getCategorySpent();
        return $this->limit_amount > 0 ? ($spent / $this->limit_amount) * 100 : 0;
    }

    public function isThresholdReached()
    {
        return $this->getCategoryPercentage() >= $this->alert_threshold_percentage;
    }

    public function isLimitExceeded()
    {
        return $this->getCategorySpent() > $this->limit_amount;
    }
}
