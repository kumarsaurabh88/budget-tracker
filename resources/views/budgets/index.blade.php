@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">My Budgets</h1>
            <p class="text-gray-600 mt-1">Manage your monthly budgets and track spending</p>
        </div>
        <a href="{{ route('budgets.create') }}" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
            <i class="fas fa-plus mr-2"></i>Create New Budget
        </a>
    </div>

    @if($budgets->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($budgets as $budget)
                @php
                    $totalSpent = $budget->getTotalSpent();
                    $remaining = $budget->getRemainingBudget();
                    $percentage = $budget->getBudgetPercentage();
                    $isOverBudget = $remaining < 0;
                    $isWarning = $percentage >= 70 && $percentage < 90;
                    $isDanger = $percentage >= 90;
                @endphp

                <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition overflow-hidden">
                    <!-- Budget Header -->
                    <div class="p-6 {{ $budget->is_active ? 'bg-gradient-to-r from-blue-500 to-blue-600' : 'bg-gray-400' }}">
                        <div class="flex justify-between items-start">
                            <div>
                                <h2 class="text-xl font-bold text-white">
                                    {{ \Carbon\Carbon::createFromFormat('Y-m', $budget->month)->format('F Y') }}
                                </h2>
                                @if($budget->description)
                                    <p class="text-blue-100 text-sm mt-1">{{ Str::limit($budget->description, 50) }}</p>
                                @endif
                            </div>
                            @if($budget->is_active)
                                <span class="bg-white text-blue-600 text-xs font-semibold px-2 py-1 rounded-full">
                                    Active
                                </span>
                            @else
                                <span class="bg-gray-600 text-white text-xs font-semibold px-2 py-1 rounded-full">
                                    Inactive
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Budget Details -->
                    <div class="p-6">
                        <!-- Budget Amount -->
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-600">Budget Limit</span>
                                <span class="text-lg font-bold text-gray-800">${{ number_format($budget->monthly_limit, 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-600">Total Spent</span>
                                <span class="text-lg font-bold {{ $isOverBudget ? 'text-red-600' : 'text-gray-800' }}">
                                    ${{ number_format($totalSpent, 2) }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Remaining</span>
                                <span class="text-lg font-bold {{ $remaining >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    ${{ number_format($remaining, 2) }}
                                </span>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-xs font-medium text-gray-600">Progress</span>
                                <span class="text-xs font-medium text-gray-600">{{ number_format($percentage, 1) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500 
                                    @if($isDanger || $isOverBudget) bg-red-500
                                    @elseif($isWarning) bg-yellow-500
                                    @else bg-green-500
                                    @endif"
                                    style="width: {{ min($percentage, 100) }}%">
                                </div>
                            </div>
                        </div>

                        <!-- Status Badge -->
                        <div class="mb-4">
                            @if($isOverBudget)
                                <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full font-medium bg-red-100 text-red-700">
                                    <i class="fas fa-exclamation-circle mr-1"></i>Over Budget
                                </span>
                            @elseif($isDanger)
                                <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full font-medium bg-red-100 text-red-700">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Critical
                                </span>
                            @elseif($isWarning)
                                <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full font-medium bg-yellow-100 text-yellow-700">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Warning
                                </span>
                            @else
                                <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full font-medium bg-green-100 text-green-700">
                                    <i class="fas fa-check-circle mr-1"></i>On Track
                                </span>
                            @endif
                        </div>

                        <!-- Category Limits Count -->
                        @php
                            $categoryCount = $budget->budgetLimits()->count();
                            $expenseCount = $budget->expenses()->count();
                        @endphp
                        <div class="flex items-center text-sm text-gray-600 mb-4">
                            <i class="fas fa-list mr-2"></i>
                            <span>{{ $categoryCount }} {{ Str::plural('category', $categoryCount) }}</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-receipt mr-2"></i>
                            <span>{{ $expenseCount }} {{ Str::plural('expense', $expenseCount) }}</span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-2">
                            <a href="{{ route('budgets.show', $budget) }}" class="flex-1 px-4 py-2 bg-blue-500 text-white text-center rounded-lg hover:bg-blue-600 transition text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>View Details
                            </a>
                            <a href="{{ route('budgets.set-limits', $budget) }}" class="px-4 py-2 bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 transition text-sm">
                                <i class="fas fa-sliders-h"></i>
                            </a>
                            <a href="{{ route('budgets.edit', $budget) }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($budgets->hasPages())
            <div class="mt-6">
                {{ $budgets->links() }}
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-wallet text-blue-500 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">No Budgets Yet</h3>
                <p class="text-gray-600 mb-6">
                    Get started by creating your first monthly budget. Track your spending and stay on top of your finances.
                </p>
                <a href="{{ route('budgets.create') }}" class="inline-block px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-medium">
                    <i class="fas fa-plus mr-2"></i>Create Your First Budget
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
