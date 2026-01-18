

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="mb-6 flex items-center gap-3">
        <a href="<?php echo e(route('budgets.show', $budget)); ?>" class="text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Set Category Limits</h1>
            <p class="text-gray-600">Define limits and alert thresholds for each category in <?php echo e(\Carbon\Carbon::createFromFormat('Y-m', $budget->month)->format('F Y')); ?></p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="<?php echo e(route('budgets.save-limits', $budget)); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Limit Amount ($)</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alert Threshold (%)</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $limitValue = old("limits.{$category->id}.limit_amount", $existingLimits[$category->id] ?? null);
                                $thresholdValue = old("limits.{$category->id}.alert_threshold_percentage", $existingThresholds[$category->id] ?? 80);
                            ?>
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-800 flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full" style="background-color: <?php echo e($category->color ?? '#6B7280'); ?>"></span>
                                    <?php echo e($category->name); ?>

                                    <input type="hidden" name="limits[<?php echo e($category->id); ?>][category_id]" value="<?php echo e($category->id); ?>">
                                </td>
                                <td class="px-4 py-3">
                                    <input
                                        type="number"
                                        name="limits[<?php echo e($category->id); ?>][limit_amount]"
                                        value="<?php echo e($limitValue); ?>"
                                        step="0.01"
                                        min="0.01"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ["limits.{$category->id}.limit_amount"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        placeholder="0.00"
                                    >
                                    <?php $__errorArgs = ["limits.{$category->id}.limit_amount"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </td>
                                <td class="px-4 py-3">
                                    <input
                                        type="number"
                                        name="limits[<?php echo e($category->id); ?>][alert_threshold_percentage]"
                                        value="<?php echo e($thresholdValue); ?>"
                                        step="1"
                                        min="1"
                                        max="100"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php $__errorArgs = ["limits.{$category->id}.alert_threshold_percentage"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        placeholder="80"
                                    >
                                    <?php $__errorArgs = ["limits.{$category->id}.alert_threshold_percentage"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                                    No categories found. Create categories first to set limits.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-between items-center mt-6">
                <div class="text-sm text-gray-600">
                    <p><i class="fas fa-info-circle mr-1"></i>Alert threshold will trigger a warning when spending reaches this percentage of the limit.</p>
                </div>
                <div class="flex gap-3">
                    <a href="<?php echo e(route('budgets.show', $budget)); ?>" class="px-5 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">Cancel</a>
                    <button type="submit" class="px-5 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                        <i class="fas fa-save mr-2"></i>Save Limits
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\project\resources\views/budgets/set-limits.blade.php ENDPATH**/ ?>