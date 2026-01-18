

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">My Budgets</h1>
            <p class="text-gray-600 mt-1">Manage your monthly budgets and track spending</p>
        </div>
        <a href="<?php echo e(route('budgets.create')); ?>" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
            <i class="fas fa-plus mr-2"></i>Create New Budget
        </a>
    </div>

    <?php if($budgets->count() > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $budget): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $totalSpent = $budget->getTotalSpent();
                    $remaining = $budget->getRemainingBudget();
                    $percentage = $budget->getBudgetPercentage();
                    $isOverBudget = $remaining < 0;
                    $isWarning = $percentage >= 70 && $percentage < 90;
                    $isDanger = $percentage >= 90;
                ?>

                <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition overflow-hidden">
                    <!-- Budget Header -->
                    <div class="p-6 <?php echo e($budget->is_active ? 'bg-gradient-to-r from-blue-500 to-blue-600' : 'bg-gray-400'); ?>">
                        <div class="flex justify-between items-start">
                            <div>
                                <h2 class="text-xl font-bold text-white">
                                    <?php echo e(\Carbon\Carbon::createFromFormat('Y-m', $budget->month)->format('F Y')); ?>

                                </h2>
                                <?php if($budget->description): ?>
                                    <p class="text-blue-100 text-sm mt-1"><?php echo e(Str::limit($budget->description, 50)); ?></p>
                                <?php endif; ?>
                            </div>
                            <?php if($budget->is_active): ?>
                                <span class="bg-white text-blue-600 text-xs font-semibold px-2 py-1 rounded-full">
                                    Active
                                </span>
                            <?php else: ?>
                                <span class="bg-gray-600 text-white text-xs font-semibold px-2 py-1 rounded-full">
                                    Inactive
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Budget Details -->
                    <div class="p-6">
                        <!-- Budget Amount -->
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-600">Budget Limit</span>
                                <span class="text-lg font-bold text-gray-800">$<?php echo e(number_format($budget->monthly_limit, 2)); ?></span>
                            </div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-600">Total Spent</span>
                                <span class="text-lg font-bold <?php echo e($isOverBudget ? 'text-red-600' : 'text-gray-800'); ?>">
                                    $<?php echo e(number_format($totalSpent, 2)); ?>

                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Remaining</span>
                                <span class="text-lg font-bold <?php echo e($remaining >= 0 ? 'text-green-600' : 'text-red-600'); ?>">
                                    $<?php echo e(number_format($remaining, 2)); ?>

                                </span>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-xs font-medium text-gray-600">Progress</span>
                                <span class="text-xs font-medium text-gray-600"><?php echo e(number_format($percentage, 1)); ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500 
                                    <?php if($isDanger || $isOverBudget): ?> bg-red-500
                                    <?php elseif($isWarning): ?> bg-yellow-500
                                    <?php else: ?> bg-green-500
                                    <?php endif; ?>"
                                    style="width: <?php echo e(min($percentage, 100)); ?>%">
                                </div>
                            </div>
                        </div>

                        <!-- Status Badge -->
                        <div class="mb-4">
                            <?php if($isOverBudget): ?>
                                <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full font-medium bg-red-100 text-red-700">
                                    <i class="fas fa-exclamation-circle mr-1"></i>Over Budget
                                </span>
                            <?php elseif($isDanger): ?>
                                <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full font-medium bg-red-100 text-red-700">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Critical
                                </span>
                            <?php elseif($isWarning): ?>
                                <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full font-medium bg-yellow-100 text-yellow-700">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Warning
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full font-medium bg-green-100 text-green-700">
                                    <i class="fas fa-check-circle mr-1"></i>On Track
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Category Limits Count -->
                        <?php
                            $categoryCount = $budget->budgetLimits()->count();
                            $expenseCount = $budget->expenses()->count();
                        ?>
                        <div class="flex items-center text-sm text-gray-600 mb-4">
                            <i class="fas fa-list mr-2"></i>
                            <span><?php echo e($categoryCount); ?> <?php echo e(Str::plural('category', $categoryCount)); ?></span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-receipt mr-2"></i>
                            <span><?php echo e($expenseCount); ?> <?php echo e(Str::plural('expense', $expenseCount)); ?></span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-2">
                            <a href="<?php echo e(route('budgets.show', $budget)); ?>" class="flex-1 px-4 py-2 bg-blue-500 text-white text-center rounded-lg hover:bg-blue-600 transition text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>View Details
                            </a>
                            <a href="<?php echo e(route('budgets.set-limits', $budget)); ?>" class="px-4 py-2 bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 transition text-sm">
                                <i class="fas fa-sliders-h"></i>
                            </a>
                            <a href="<?php echo e(route('budgets.edit', $budget)); ?>" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Pagination -->
        <?php if($budgets->hasPages()): ?>
            <div class="mt-6">
                <?php echo e($budgets->links()); ?>

            </div>
        <?php endif; ?>
    <?php else: ?>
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
                <a href="<?php echo e(route('budgets.create')); ?>" class="inline-block px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-medium">
                    <i class="fas fa-plus mr-2"></i>Create Your First Budget
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\project\resources\views/budgets/index.blade.php ENDPATH**/ ?>