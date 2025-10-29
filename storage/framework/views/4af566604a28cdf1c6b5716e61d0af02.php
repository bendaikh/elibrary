<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'AI-Powered E-Library')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-cyan-50">
    <!-- Background Pattern -->
    <div class="fixed inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-40"></div>
    
    <?php if(auth()->guard()->check()): ?>
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 z-50 w-64 bg-white/90 backdrop-blur-lg shadow-2xl border-r border-gray-200/50">
        <div class="flex flex-col h-full">
            <!-- Logo -->
            <div class="flex items-center justify-center h-16 px-4 border-b border-gray-200/50">
                <a href="/dashboard" class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <span class="text-white text-xl font-bold">📚</span>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">E-Library</span>
                </a>
            </div>
            
            <!-- User Info -->
            <div class="px-4 py-6 border-b border-gray-200/50">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                        <span class="text-white font-semibold text-lg"><?php echo e(substr(auth()->user()->name, 0, 1)); ?></span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900"><?php echo e(auth()->user()->name); ?></h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            <?php if(auth()->user()->role === 'admin'): ?> bg-red-100 text-red-800
                            <?php elseif(auth()->user()->role === 'teacher'): ?> bg-green-100 text-green-800
                            <?php else: ?> bg-blue-100 text-blue-800
                            <?php endif; ?>">
                            <?php echo e(ucfirst(auth()->user()->role)); ?>

                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="/dashboard" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group">
                    <span class="text-xl">🏠</span>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                <a href="/library" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group">
                    <span class="text-xl">📚</span>
                    <span class="font-medium">Library</span>
                </a>
                
                <a href="/waec" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group">
                    <span class="text-xl">📝</span>
                    <span class="font-medium">WAEC Practice</span>
                </a>
                
                <a href="/ai-assistant" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group">
                    <span class="text-xl">🤖</span>
                    <span class="font-medium">AI Assistant</span>
                </a>
                
                <?php if(auth()->user()->role === 'teacher' || auth()->user()->role === 'admin'): ?>
                <a href="/upload" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group">
                    <span class="text-xl">📤</span>
                    <span class="font-medium">Upload Resources</span>
                </a>
                <?php endif; ?>
                
                <?php if(auth()->user()->role === 'admin'): ?>
                <a href="/users" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group">
                    <span class="text-xl">👥</span>
                    <span class="font-medium">Manage Users</span>
                </a>
                
                <a href="/analytics" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group">
                    <span class="text-xl">📊</span>
                    <span class="font-medium">Analytics</span>
                </a>
                <?php endif; ?>
            </nav>
            
            <!-- Logout -->
            <div class="p-4 border-t border-gray-200/50">
                <form method="POST" action="/logout">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 transition-all duration-200 group">
                        <span class="text-xl">🚪</span>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Main Content with Sidebar -->
    <div class="ml-64 min-h-screen">
        <main class="py-8 px-8">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
    <?php else: ?>
    <!-- Guest Layout (Login/Register) -->
    <main class="min-h-screen flex items-center justify-center">
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    <?php endif; ?>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>

<?php /**PATH C:\Users\Espacegamers\Documents\elibrary\resources\views/layouts/app.blade.php ENDPATH**/ ?>