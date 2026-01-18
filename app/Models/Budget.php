<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'monthly_limit',
        'month',
        'description',
        'is_active',
    ];

    protected $casts = [
        'monthly_limit' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function budgetLimits(): HasMany
    {
        return $this->hasMany(BudgetLimit::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class, 'budget_limit_id');
    }

    public function getTotalSpent()
    {
        return $this->expenses()->sum('amount');
    }

    public function getRemainingBudget()
    {
        return $this->monthly_limit - $this->getTotalSpent();
    }

    public function getBudgetPercentage()
    {
        $spent = $this->getTotalSpent();
        return $this->monthly_limit > 0 ? ($spent / $this->monthly_limit) * 100 : 0;
    }
}
