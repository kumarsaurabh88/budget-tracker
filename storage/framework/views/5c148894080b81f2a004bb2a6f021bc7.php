

<?php $__env->startSection('title', 'Welcome - Budget Tracker'); ?>

<?php $__env->startSection('content'); ?>
<div class="text-center py-12">
    <h1 class="text-5xl font-bold text-gray-900 mb-4">
        <i class="fas fa-wallet text-blue-600"></i> Budget Tracker
    </h1>
    <p class="text-xl text-gray-600 mb-8">Take control of your finances with smart budget management</p>
    
    <div class="grid md:grid-cols-3 gap-8 my-12">
        <div class="bg-white p-6 rounded-lg shadow">
            <i class="fas fa-chart-pie text-4xl text-blue-600 mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">Track Expenses</h3>
            <p class="text-gray-600">Record and categorize all your expenses in real-time</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <i class="fas fa-bell text-4xl text-yellow-600 mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">Smart Alerts</h3>
            <p class="text-gray-600">Get notified when you're approaching budget limits</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <i class="fas fa-chart-line text-4xl text-green-600 mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">Visual Insights</h3>
            <p class="text-gray-600">Understand your spending patterns with clear charts</p>
        </div>
    </div>

    <div class="space-x-4">
        <a href="<?php echo e(route('register')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg text-lg font-semibold">
            Get Started
        </a>
        <a href="<?php echo e(route('login')); ?>" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-8 py-3 rounded-lg text-lg font-semibold">
            Login
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\project\resources\views/welcome.blade.php ENDPATH**/ ?>