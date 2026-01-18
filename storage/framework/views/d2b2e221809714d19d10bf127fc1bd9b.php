<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Budget Tracker'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="<?php echo e(route('dashboard')); ?>" class="text-2xl font-bold text-blue-600">
                            <i class="fas fa-wallet"></i> Budget Tracker
                        </a>
                    </div>
                    <?php if(auth()->guard()->check()): ?>
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 <?php echo e(request()->routeIs('dashboard') ? 'border-blue-500' : 'border-transparent'); ?> text-sm font-medium text-gray-900">
                            Dashboard
                        </a>
                        <a href="<?php echo e(route('budgets.index')); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 <?php echo e(request()->routeIs('budgets.*') ? 'border-blue-500' : 'border-transparent'); ?> text-sm font-medium text-gray-900">
                            Budgets
                        </a>
                        <a href="<?php echo e(route('categories.index')); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 <?php echo e(request()->routeIs('categories.*') ? 'border-blue-500' : 'border-transparent'); ?> text-sm font-medium text-gray-900">
                            Categories
                        </a>
                        <a href="<?php echo e(route('alerts.index')); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 <?php echo e(request()->routeIs('alerts.*') ? 'border-blue-500' : 'border-transparent'); ?> text-sm font-medium text-gray-900">
                            Alerts
                            <?php if(auth()->user()->alerts()->where('is_read', false)->count() > 0): ?>
                            <span class="ml-1 bg-red-500 text-white rounded-full px-2 py-0.5 text-xs">
                                <?php echo e(auth()->user()->alerts()->where('is_read', false)->count()); ?>

                            </span>
                            <?php endif; ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="flex items-center">
                    <?php if(auth()->guard()->check()): ?>
                    <div class="ml-3 relative flex items-center space-x-4">
                        <span class="text-gray-700"><?php echo e(auth()->user()->name); ?></span>
                        <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                Logout
                            </button>
                        </form>
                    </div>
                    <?php else: ?>
                    <div class="space-x-4">
                        <a href="<?php echo e(route('login')); ?>" class="text-gray-700 hover:text-blue-600">Login</a>
                        <a href="<?php echo e(route('register')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Register</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo e(session('success')); ?>

            </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo e(session('error')); ?>

            </div>
            <?php endif; ?>

            <?php if(session('message')): ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                <?php echo e(session('message')); ?>

            </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <footer class="bg-white shadow-lg mt-12">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-gray-500 text-sm">
                &copy; <?php echo e(date('Y')); ?> Budget Tracker. All rights reserved.
            </p>
        </div>
    </footer>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\project\resources\views/layouts/app.blade.php ENDPATH**/ ?>