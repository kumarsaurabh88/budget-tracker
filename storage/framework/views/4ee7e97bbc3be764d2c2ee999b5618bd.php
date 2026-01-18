

<?php $__env->startSection('title', 'Alerts'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-900">Budget Alerts</h1>
    <div class="space-x-2">
        <form action="<?php echo e(route('alerts.mark-all-as-read')); ?>" method="POST" class="inline">
            <?php echo csrf_field(); ?>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Mark All as Read
            </button>
        </form>
        <form action="<?php echo e(route('alerts.clear-read')); ?>" method="POST" class="inline" onsubmit="return confirm('Clear all read alerts?')">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                Clear Read
            </button>
        </form>
    </div>
</div>

<div class="space-y-4">
    <?php $__empty_1 = true; $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="bg-white rounded-lg shadow p-6 <?php echo e($alert->is_read ? 'opacity-60' : ''); ?>">
        <div class="flex items-start justify-between">
            <div class="flex items-start space-x-4 flex-1">
                <div class="mt-1">
                    <?php if($alert->alert_type === 'limit_exceeded'): ?>
                    <i class="fas fa-exclamation-circle text-red-600 text-2xl"></i>
                    <?php elseif($alert->alert_type === 'threshold_reached'): ?>
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl"></i>
                    <?php else: ?>
                    <i class="fas fa-info-circle text-blue-600 text-2xl"></i>
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-1">
                        <span class="px-2 py-1 text-xs rounded font-semibold <?php echo e($alert->alert_type === 'limit_exceeded' ? 'bg-red-100 text-red-800' : ($alert->alert_type === 'threshold_reached' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800')); ?>">
                            <?php echo e(str_replace('_', ' ', ucfirst($alert->alert_type))); ?>

                        </span>
                        <?php if(!$alert->is_read): ?>
                        <span class="px-2 py-1 text-xs rounded font-semibold bg-green-100 text-green-800">New</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-gray-800 mb-2"><?php echo e($alert->message); ?></p>
                    <p class="text-sm text-gray-500"><?php echo e($alert->triggered_at->diffForHumans()); ?></p>
                </div>
            </div>
            <?php if(!$alert->is_read): ?>
            <form action="<?php echo e(route('alerts.mark-as-read', $alert)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="text-blue-600 hover:underline text-sm">
                    Mark as read
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="bg-white p-12 rounded-lg shadow text-center">
        <i class="fas fa-bell-slash text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500">No alerts to display. You're on track!</p>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\project\resources\views/alerts/index.blade.php ENDPATH**/ ?>