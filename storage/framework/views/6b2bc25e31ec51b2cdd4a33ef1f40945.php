

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-3 mb-2">
            <a href="<?php echo e(route('budgets.show', $budget)); ?>" class="text-gray-600 hover:text-gray-800">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Edit Budget</h1>
        </div>
        <p class="text-gray-600">Update your budget details</p>
    </div>

    <!-- Edit Form -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="<?php echo e(route('budgets.update', $budget)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <!-- Budget Month (Display Only) -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Budget Period
                </label>
                <div class="px-4 py-3 bg-gray-50 rounded-lg border border-gray-200">
                    <span class="text-gray-800 font-medium">
                        <?php echo e(\Carbon\Carbon::createFromFormat('Y-m', $budget->month)->format('F Y')); ?>

                    </span>
                </div>
                <p class="mt-1 text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>Budget period cannot be changed after creation
                </p>
            </div>

            <!-- Budget Name -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Budget Name <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    value="<?php echo e(old('name', $budget->name)); ?>"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    placeholder="e.g., Monthly Budget"
                    required
                >
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Monthly Limit -->
            <div class="mb-6">
                <label for="monthly_limit" class="block text-sm font-medium text-gray-700 mb-2">
                    Monthly Budget Limit <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">$</span>
                    <input 
                        type="number" 
                        name="monthly_limit" 
                        id="monthly_limit" 
                        value="<?php echo e(old('monthly_limit', $budget->monthly_limit)); ?>"
                        step="0.01"
                        min="0.01"
                        class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ['monthly_limit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        placeholder="0.00"
                        required
                    >
                </div>
                <?php $__errorArgs = ['monthly_limit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <p class="mt-1 text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>Total amount you plan to spend this month
                </p>
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Description <span class="text-gray-400 text-xs">(Optional)</span>
                </label>
                <textarea 
                    name="description" 
                    id="description" 
                    rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    placeholder="Add notes about this budget..."
                ><?php echo e(old('description', $budget->description)); ?></textarea>
                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Is Active -->
            <div class="mb-6">
                <label class="flex items-center cursor-pointer">
                    <input 
                        type="hidden" 
                        name="is_active" 
                        value="0"
                    >
                    <input 
                        type="checkbox" 
                        name="is_active" 
                        id="is_active"
                        value="1"
                        <?php echo e(old('is_active', $budget->is_active) ? 'checked' : ''); ?>

                        class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                    >
                    <span class="ml-3 text-sm font-medium text-gray-700">
                        Active Budget
                    </span>
                </label>
                <p class="mt-1 ml-8 text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>Only active budgets will be used for tracking expenses
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 pt-4 border-t">
                <button 
                    type="submit" 
                    class="flex-1 px-6 py-3 bg-blue-500 text-white font-medium rounded-lg hover:bg-blue-600 transition"
                >
                    <i class="fas fa-save mr-2"></i>Update Budget
                </button>
                <a 
                    href="<?php echo e(route('budgets.show', $budget)); ?>" 
                    class="px-6 py-3 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition"
                >
                    Cancel
                </a>
                <button 
                    type="button"
                    onclick="if(confirm('Are you sure you want to delete this budget? This action cannot be undone.')) { document.getElementById('delete-form').submit(); }"
                    class="px-6 py-3 bg-red-500 text-white font-medium rounded-lg hover:bg-red-600 transition"
                >
                    <i class="fas fa-trash mr-2"></i>Delete
                </button>
            </div>
        </form>

        <!-- Delete Form -->
        <form id="delete-form" action="<?php echo e(route('budgets.destroy', $budget)); ?>" method="POST" class="hidden">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
        </form>
    </div>

    <!-- Budget Statistics -->
    <div class="mt-6 bg-blue-50 rounded-xl p-6 border border-blue-100">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-chart-line mr-2 text-blue-500"></i>Current Budget Status
        </h3>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <p class="text-sm text-gray-600 mb-1">Total Spent</p>
                <p class="text-xl font-bold text-gray-800">$<?php echo e(number_format($budget->getTotalSpent(), 2)); ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-600 mb-1">Remaining</p>
                <p class="text-xl font-bold <?php echo e($budget->getRemainingBudget() >= 0 ? 'text-green-600' : 'text-red-600'); ?>">
                    $<?php echo e(number_format($budget->getRemainingBudget(), 2)); ?>

                </p>
            </div>
            <div>
                <p class="text-sm text-gray-600 mb-1">Progress</p>
                <p class="text-xl font-bold text-gray-800"><?php echo e(number_format($budget->getBudgetPercentage(), 1)); ?>%</p>
            </div>
        </div>
        <?php if($budget->expenses()->count() > 0): ?>
            <p class="mt-4 text-sm text-gray-600">
                <i class="fas fa-info-circle mr-1"></i>
                This budget has <strong><?php echo e($budget->expenses()->count()); ?></strong> expense(s) recorded. Changing the budget limit will affect your remaining balance.
            </p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\project\resources\views/budgets/edit.blade.php ENDPATH**/ ?>