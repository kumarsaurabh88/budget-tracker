

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">
    <!-- Budget Header -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                <?php echo e(\Carbon\Carbon::createFromFormat('Y-m', $budget->month)->format('F Y')); ?> Budget
            </h1>
            <p class="text-gray-600 mt-1">Track your spending and manage your budget limits</p>
        </div>
        <div class="flex gap-3">
            <a href="<?php echo e(route('budgets.edit', $budget)); ?>" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                <i class="fas fa-edit mr-2"></i>Edit Budget
            </a>
            <a href="<?php echo e(route('budgets.set-limits', $budget)); ?>" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition">
                <i class="fas fa-sliders-h mr-2"></i>Set Limits
            </a>
            <a href="<?php echo e(route('expenses.create', $budget)); ?>" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                <i class="fas fa-plus mr-2"></i>Add Expense
            </a>
        </div>
    </div>

    <!-- Budget Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Budget -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Budget</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">$<?php echo e(number_format($budget->monthly_limit, 2)); ?></p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-wallet text-blue-500 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Spent -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Spent</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">$<?php echo e(number_format($budget->getTotalSpent(), 2)); ?></p>
                </div>
                <div class="bg-red-100 p-3 rounded-full">
                    <i class="fas fa-shopping-cart text-red-500 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Remaining -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Remaining</p>
                    <p class="text-3xl font-bold <?php echo e($budget->getRemainingBudget() >= 0 ? 'text-green-600' : 'text-red-600'); ?> mt-2">
                        $<?php echo e(number_format($budget->getRemainingBudget(), 2)); ?>

                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-piggy-bank text-green-500 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Budget Progress Bar -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <div class="flex justify-between items-center mb-2">
            <h2 class="text-lg font-semibold text-gray-800">Overall Budget Progress</h2>
            <span class="text-sm font-medium text-gray-600"><?php echo e(number_format($budget->getBudgetPercentage(), 1)); ?>%</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
            <div class="h-full rounded-full transition-all duration-500 
                <?php if($budget->getBudgetPercentage() < 70): ?> bg-green-500
                <?php elseif($budget->getBudgetPercentage() < 90): ?> bg-yellow-500
                <?php else: ?> bg-red-500
                <?php endif; ?>"
                style="width: <?php echo e(min($budget->getBudgetPercentage(), 100)); ?>%">
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Category Limits -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-list-ul mr-2 text-blue-500"></i>Category Budgets
            </h2>
            
            <?php if($budget->budgetLimits->count() > 0): ?>
                <div class="space-y-4">
                    <?php $__currentLoopData = $budget->budgetLimits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $limit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $spent = $limit->getCategorySpent();
                            $percentage = $limit->limit_amount > 0 ? ($spent / $limit->limit_amount) * 100 : 0;
                            $isExceeded = $limit->isLimitExceeded();
                            $isWarning = $limit->isThresholdReached() && !$isExceeded;
                        ?>
                        
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full" style="background-color: <?php echo e($limit->category->color ?? '#6B7280'); ?>"></span>
                                    <span class="font-semibold text-gray-800"><?php echo e($limit->category->name); ?></span>
                                </div>
                                <div class="text-right">
                                    <span class="font-semibold <?php echo e($isExceeded ? 'text-red-600' : 'text-gray-800'); ?>">
                                        $<?php echo e(number_format($spent, 2)); ?>

                                    </span>
                                    <span class="text-gray-500">/ $<?php echo e(number_format($limit->limit_amount, 2)); ?></span>
                                </div>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500 
                                    <?php if($isExceeded): ?> bg-red-500
                                    <?php elseif($isWarning): ?> bg-yellow-500
                                    <?php else: ?> bg-green-500
                                    <?php endif; ?>"
                                    style="width: <?php echo e(min($percentage, 100)); ?>%">
                                </div>
                            </div>
                            
                            <!-- Status Badge -->
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-xs px-2 py-1 rounded-full font-medium
                                    <?php if($isExceeded): ?> bg-red-100 text-red-700
                                    <?php elseif($isWarning): ?> bg-yellow-100 text-yellow-700
                                    <?php else: ?> bg-green-100 text-green-700
                                    <?php endif; ?>">
                                    <?php if($isExceeded): ?>
                                        <i class="fas fa-exclamation-circle mr-1"></i>Exceeded
                                    <?php elseif($isWarning): ?>
                                        <i class="fas fa-exclamation-triangle mr-1"></i>Warning
                                    <?php else: ?>
                                        <i class="fas fa-check-circle mr-1"></i>On Track
                                    <?php endif; ?>
                                </span>
                                <span class="text-xs text-gray-600"><?php echo e(number_format($percentage, 1)); ?>%</span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-3"></i>
                    <p>No category limits set for this budget</p>
                    <a href="<?php echo e(route('budgets.set-limits', $budget)); ?>" class="text-blue-500 hover:underline mt-2 inline-block">
                        Set category limits
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Expense Chart -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-chart-pie mr-2 text-blue-500"></i>Expense Breakdown
            </h2>
            
            <?php if($expenses->count() > 0): ?>
                <canvas id="expenseChart" class="max-h-64"></canvas>
            <?php else: ?>
                <div class="text-center py-12 text-gray-500">
                    <i class="fas fa-chart-pie text-4xl mb-3"></i>
                    <p>No expenses recorded yet</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Expenses -->
    <div class="bg-white rounded-xl shadow-md p-6 mt-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-receipt mr-2 text-blue-500"></i>All Expenses
            </h2>
        </div>

        <?php if($expenses->count() > 0): ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo e(\Carbon\Carbon::parse($expense->expense_date)->format('M d, Y')); ?>

                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <?php echo e($expense->description); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" 
                                        style="background-color: <?php echo e($expense->category->color ?? '#E5E7EB'); ?>22; color: <?php echo e($expense->category->color ?? '#6B7280'); ?>">
                                        <?php echo e($expense->category->name); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    $<?php echo e(number_format($expense->amount, 2)); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="<?php echo e(route('expenses.edit', $expense)); ?>" class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?php echo e(route('expenses.destroy', $expense)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this expense?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-12 text-gray-500">
                <i class="fas fa-receipt text-4xl mb-3"></i>
                <p class="mb-4">No expenses recorded for this budget</p>
                <a href="<?php echo e(route('expenses.create', $budget)); ?>" class="inline-block px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                    <i class="fas fa-plus mr-2"></i>Add Your First Expense
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if($expenses->count() > 0): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Expense Breakdown Chart
    const ctx = document.getElementById('expenseChart').getContext('2d');
    const expenseData = <?php echo json_encode($expensesByCategory, 15, 512) ?>;
    
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: expenseData.map(item => item.category),
            datasets: [{
                data: expenseData.map(item => item.total),
                backgroundColor: expenseData.map(item => item.color),
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return label + ': $' + value.toFixed(2) + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\project\resources\views/budgets/show.blade.php ENDPATH**/ ?>