

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600">Welcome back, <?php echo e(auth()->user()->name); ?>!</p>
</div>

<!-- Budget Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-600">Monthly Budget</h3>
            <i class="fas fa-dollar-sign text-blue-600 text-2xl"></i>
        </div>
        <p class="text-3xl font-bold text-gray-900">$<?php echo e(number_format($currentBudget->monthly_limit, 2)); ?></p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-600">Total Spent</h3>
            <i class="fas fa-shopping-cart text-red-600 text-2xl"></i>
        </div>
        <p class="text-3xl font-bold text-gray-900">$<?php echo e(number_format($totalSpent, 2)); ?></p>
        <p class="text-sm <?php echo e($remainingBudget >= 0 ? 'text-green-600' : 'text-red-600'); ?>">
            <?php echo e(number_format($budgetPercentage, 1)); ?>% used
        </p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-600">Remaining</h3>
            <i class="fas fa-wallet text-green-600 text-2xl"></i>
        </div>
        <p class="text-3xl font-bold <?php echo e($remainingBudget >= 0 ? 'text-green-600' : 'text-red-600'); ?>">
            $<?php echo e(number_format($remainingBudget, 2)); ?>

        </p>
    </div>
</div>

<!-- Progress Bar -->
<div class="bg-white p-6 rounded-lg shadow mb-8">
    <h3 class="text-lg font-semibold mb-4">Budget Usage</h3>
    <div class="w-full bg-gray-200 rounded-full h-6">
        <div class="h-6 rounded-full <?php echo e($budgetPercentage > 100 ? 'bg-red-600' : ($budgetPercentage > 80 ? 'bg-yellow-500' : 'bg-green-500')); ?>" 
             style="width: <?php echo e(min($budgetPercentage, 100)); ?>%"></div>
    </div>
    <p class="text-sm text-gray-600 mt-2"><?php echo e(number_format($budgetPercentage, 1)); ?>% of monthly budget used</p>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Expenses by Category Pie Chart -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Expenses by Category</h3>
        <canvas id="expensesPieChart"></canvas>
    </div>

    <!-- Budget Limits Status -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Category Budget Status</h3>
        <div class="space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $budgetLimits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $limit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div>
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-medium"><?php echo e($limit['category']); ?></span>
                    <span class="text-sm <?php echo e($limit['status'] === 'exceeded' ? 'text-red-600' : ($limit['status'] === 'warning' ? 'text-yellow-600' : 'text-green-600')); ?>">
                        $<?php echo e(number_format($limit['spent'], 2)); ?> / $<?php echo e(number_format($limit['limit'], 2)); ?>

                    </span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-4">
                    <div class="h-4 rounded-full <?php echo e($limit['status'] === 'exceeded' ? 'bg-red-600' : ($limit['status'] === 'warning' ? 'bg-yellow-500' : 'bg-green-500')); ?>" 
                         style="width: <?php echo e(min($limit['percentage'], 100)); ?>%"></div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-gray-500">No category limits set. <a href="<?php echo e(route('budgets.set-limits', $currentBudget)); ?>" class="text-blue-600">Set limits</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Alerts -->
<?php if($alerts->count() > 0): ?>
<div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-8">
    <div class="flex items-center mb-2">
        <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
        <h3 class="text-lg font-semibold">Active Alerts</h3>
    </div>
    <div class="space-y-2">
        <?php $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex items-center justify-between bg-white p-3 rounded">
            <p class="text-sm"><?php echo e($alert->message); ?></p>
            <form action="<?php echo e(route('alerts.mark-as-read', $alert)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="text-blue-600 hover:underline text-sm">Mark as read</button>
            </form>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>

<!-- Recent Expenses -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="text-lg font-semibold">Recent Expenses</h3>
        <a href="<?php echo e(route('expenses.create', $currentBudget)); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            <i class="fas fa-plus"></i> Add Expense
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php $__empty_1 = true; $__currentLoopData = $recentExpenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo e($expense->expense_date->format('M d, Y')); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded" style="background-color: <?php echo e($expense->category->color); ?>20; color: <?php echo e($expense->category->color); ?>">
                            <?php echo e($expense->category->name); ?>

                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm"><?php echo e($expense->description); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-semibold">$<?php echo e(number_format($expense->amount, 2)); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">No expenses recorded yet</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Expenses Pie Chart
const ctx = document.getElementById('expensesPieChart').getContext('2d');
const expenseData = <?php echo json_encode($expensesByCategory, 15, 512) ?>;

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: expenseData.map(item => item.category),
        datasets: [{
            data: expenseData.map(item => item.amount),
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
                position: 'bottom'
            }
        }
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\project\resources\views/dashboard.blade.php ENDPATH**/ ?>