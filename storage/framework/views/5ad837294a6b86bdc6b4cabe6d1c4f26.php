

<?php $__env->startSection('title', 'Categories'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-900">Expense Categories</h1>
    <a href="<?php echo e(route('categories.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        <i class="fas fa-plus"></i> New Category
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-full flex items-center justify-center" style="background-color: <?php echo e($category->color); ?>20">
                    <i class="fas fa-tag text-xl" style="color: <?php echo e($category->color); ?>"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold"><?php echo e($category->name); ?></h3>
                    <p class="text-sm text-gray-500"><?php echo e($category->expenses_count); ?> expenses</p>
                </div>
            </div>
        </div>
        
        <?php if($category->description): ?>
        <p class="text-gray-600 text-sm mb-4"><?php echo e($category->description); ?></p>
        <?php endif; ?>
        
        <div class="flex space-x-2">
            <a href="<?php echo e(route('categories.edit', $category)); ?>" class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-800 py-2 rounded">
                Edit
            </a>
            <form action="<?php echo e(route('categories.destroy', $category)); ?>" method="POST" class="flex-1" onsubmit="return confirm('Are you sure?')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="w-full bg-red-100 hover:bg-red-200 text-red-600 py-2 rounded">
                    Delete
                </button>
            </form>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-span-full bg-white p-12 rounded-lg shadow text-center">
        <i class="fas fa-folder-open text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 mb-4">No categories yet. Create your first category to start tracking expenses.</p>
        <a href="<?php echo e(route('categories.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded">
            Create First Category
        </a>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\project\resources\views/categories/index.blade.php ENDPATH**/ ?>