<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\WaecController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\API\ResourceController;
use App\Http\Controllers\API\WaecQuestionController;
use App\Http\Controllers\API\StudentAttemptController;
use App\Http\Controllers\API\AiAssistantController as ApiAiAssistantController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Main Section Routes
    Route::get('/library', [LibraryController::class, 'index'])->name('library');
    Route::get('/waec', [WaecController::class, 'index'])->name('waec');
    Route::get('/ai-assistant', [AiAssistantController::class, 'index'])->name('ai-assistant');
    
    // Teacher/Admin Routes
    Route::middleware('role:teacher,admin')->group(function () {
        Route::get('/upload', [UploadController::class, 'index'])->name('upload');
        Route::post('/upload', [UploadController::class, 'store']);
        Route::put('/upload/{id}', [UploadController::class, 'update']);
        Route::delete('/upload/{id}', [UploadController::class, 'destroy']);
        Route::patch('/upload/{id}/toggle-publish', [UploadController::class, 'togglePublish']);
    });
    
    // Admin Only Routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users');
        Route::post('/users', [UserManagementController::class, 'store']);
        Route::put('/users/{id}', [UserManagementController::class, 'update']);
        Route::delete('/users/{id}', [UserManagementController::class, 'destroy']);
        Route::patch('/users/{id}/toggle-status', [UserManagementController::class, 'toggleStatus']);
        
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
        Route::get('/analytics/export', [AnalyticsController::class, 'export']);
    });
    
    // WAEC Practice Routes
    Route::post('/waec/practice', [WaecController::class, 'practice']);
    Route::post('/waec/submit-attempt', [WaecController::class, 'submitAttempt']);
    
    // AI Assistant Routes
    Route::post('/ai-assistant/ask', [AiAssistantController::class, 'ask']);
    Route::get('/ai-assistant/history', [AiAssistantController::class, 'history']);
    
    // Library Filter Route
    Route::post('/library/filter', [LibraryController::class, 'filter']);
    
    // API Routes
    Route::prefix('api')->group(function () {
        Route::get('/resources', [ResourceController::class, 'index']);
        Route::get('/resources/{id}', [ResourceController::class, 'show']);
        Route::post('/resources', [ResourceController::class, 'store'])->middleware('role:teacher,admin');
        Route::put('/resources/{id}', [ResourceController::class, 'update'])->middleware('role:teacher,admin');
        Route::delete('/resources/{id}', [ResourceController::class, 'destroy'])->middleware('role:teacher,admin');
        
        Route::get('/waec-questions', [WaecQuestionController::class, 'index']);
        Route::get('/waec-questions/{id}', [WaecQuestionController::class, 'show']);
        Route::post('/waec-questions/practice', [WaecQuestionController::class, 'practice']);
        Route::post('/waec-questions', [WaecQuestionController::class, 'store'])->middleware('role:admin');
        
        Route::post('/attempts/submit', [StudentAttemptController::class, 'submit']);
        Route::get('/attempts/history', [StudentAttemptController::class, 'history']);
        Route::get('/attempts/analytics', [StudentAttemptController::class, 'analytics']);
        
        Route::post('/ai/ask', [ApiAiAssistantController::class, 'ask']);
        Route::get('/ai/history', [ApiAiAssistantController::class, 'history']);
    });
});

