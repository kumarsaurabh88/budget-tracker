<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    public function getCurrentBudget()
    {
        return $this->budgets()
            ->where('month', now()->format('Y-m'))
            ->where('is_active', true)
            ->first();
    }

    public function getTotalMonthlySpent()
    {
        $budget = $this->getCurrentBudget();
        return $budget ? $budget->getTotalSpent() : 0;
    }
}
