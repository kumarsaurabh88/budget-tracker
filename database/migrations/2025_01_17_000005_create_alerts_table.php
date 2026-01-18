<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('budget_limit_id')->nullable()->constrained()->cascadeOnDelete();
            $table->enum('alert_type', ['threshold_reached', 'limit_exceeded', 'budget_overview']);
            $table->decimal('triggered_amount', 12, 2);
            $table->decimal('limit_amount', 12, 2);
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamp('triggered_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_id', 'is_read']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
