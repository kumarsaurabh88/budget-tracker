<?php

namespace App\Providers;

use App\Models\Alert;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Expense;
use App\Policies\AlertPolicy;
use App\Policies\BudgetPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\ExpensePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Budget::class => BudgetPolicy::class,
        Expense::class => ExpensePolicy::class,
        Category::class => CategoryPolicy::class,
        Alert::class => AlertPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
