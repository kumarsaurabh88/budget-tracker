<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'budget_limit_id',
        'alert_type',
        'triggered_amount',
        'limit_amount',
        'message',
        'is_read',
        'triggered_at',
    ];

    protected $casts = [
        'triggered_amount' => 'decimal:2',
        'limit_amount' => 'decimal:2',
        'is_read' => 'boolean',
        'triggered_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function budgetLimit(): BelongsTo
    {
        return $this->belongsTo(BudgetLimit::class);
    }

    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    public function markAsUnread()
    {
        $this->update(['is_read' => false]);
    }
}
