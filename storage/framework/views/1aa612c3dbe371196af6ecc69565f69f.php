

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Admin Dashboard</h1>
        <p class="text-gray-600">Manage the entire E-Library system</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="card p-6 bg-gradient-to-br from-blue-500 to-blue-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Users</p>
                    <p class="text-3xl font-bold"><?php echo e($totalUsers); ?></p>
                </div>
                <span class="text-5xl">👥</span>
            </div>
        </div>
        
        <div class="card p-6 bg-gradient-to-br from-purple-500 to-purple-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Total Resources</p>
                    <p class="text-3xl font-bold"><?php echo e($totalResources); ?></p>
                </div>
                <span class="text-5xl">📚</span>
            </div>
        </div>
        
        <div class="card p-6 bg-gradient-to-br from-pink-500 to-pink-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-pink-100 text-sm">WAEC Questions</p>
                    <p class="text-3xl font-bold"><?php echo e($totalQuestions); ?></p>
                </div>
                <span class="text-5xl">📝</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <button class="btn-primary w-full">Manage Users</button>
                <button class="btn-primary w-full">Add WAEC Questions</button>
                <button class="btn-primary w-full">View Analytics</button>
                <button class="btn-primary w-full">System Settings</button>
            </div>
        </div>
        
        <div class="card p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">System Overview</h2>
            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-700">Active Students</span>
                    <span class="font-semibold text-gray-900">-</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-700">Active Teachers</span>
                    <span class="font-semibold text-gray-900">-</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-700">Total Downloads</span>
                    <span class="font-semibold text-gray-900">-</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Espacegamers\Documents\elibrary\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>