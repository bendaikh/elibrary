

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">Welcome to Your Digital Library</h1>
        <p class="text-gray-600 text-lg">Explore resources, practice WAEC questions, and get AI-powered study assistance</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Quick Stats -->
        <div class="card p-6 bg-gradient-to-br from-blue-500 to-blue-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Resources</p>
                    <p class="text-3xl font-bold"><?php echo e($recentResources->count()); ?>+</p>
                </div>
                <span class="text-5xl">📚</span>
            </div>
        </div>
        
        <div class="card p-6 bg-gradient-to-br from-purple-500 to-purple-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Subjects Available</p>
                    <p class="text-3xl font-bold"><?php echo e(count($subjects)); ?></p>
                </div>
                <span class="text-5xl">📖</span>
            </div>
        </div>
        
        <div class="card p-6 bg-gradient-to-br from-pink-500 to-pink-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-pink-100 text-sm">WAEC Questions</p>
                    <p class="text-3xl font-bold"><?php echo e(count($waecYears)); ?> Years</p>
                </div>
                <span class="text-5xl">📝</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- AI Assistant -->
        <div id="ai-assistant-app">
            <ai-assistant></ai-assistant>
        </div>
        
        <!-- WAEC Practice -->
        <div id="waec-app">
            <waec-practice 
                :subjects="<?php echo e(json_encode($waecSubjects->toArray())); ?>" 
                :years="<?php echo e(json_encode($waecYears->toArray())); ?>"
            ></waec-practice>
        </div>
    </div>

    <!-- Library Shelves -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Digital Bookshelves</h2>
            <div class="flex gap-2">
                <select id="filter-subject" class="input-field text-sm">
                    <option value="">All Subjects</option>
                    <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($subject); ?>"><?php echo e($subject); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
        
        <div id="app-resources">
            <resource-grid :resources="<?php echo e(json_encode($recentResources)); ?>"></resource-grid>
        </div>
    </div>

    <!-- Subject Shelves -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Browse by Subject</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="#" class="card p-6 text-center hover:shadow-xl transform hover:scale-105 transition">
                    <div class="text-4xl mb-2">📚</div>
                    <h3 class="font-semibold text-gray-800"><?php echo e($subject); ?></h3>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Espacegamers\Documents\elibrary\resources\views/dashboard/student.blade.php ENDPATH**/ ?>