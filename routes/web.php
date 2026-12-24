<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| MetaHub Web Routes
|--------------------------------------------------------------------------
*/

// Locale Switcher (accessible to all — session is available without auth)
Route::post('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Public / Guest Routes
Route::get('/', [AuthController::class, 'showWelcome'])->name('welcome');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('demo.login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password/send-code', [AuthController::class, 'sendResetCode'])->name('password.send_code');
Route::post('/forgot-password/reset', [AuthController::class, 'resetPassword'])->name('password.reset');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Home / Dashboard (FR002, Diagram 3.8)
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Study Material & Learning Content Subsystems (FR004-FR009)
    Route::get('/search', [MaterialController::class, 'search'])->name('materials.search');
    Route::get('/my-files', [MaterialController::class, 'myFiles'])->name('materials.my-files');
    Route::post('/materials/upload', [MaterialController::class, 'upload'])->name('materials.upload');
    Route::post('/materials/bulk-action', [MaterialController::class, 'bulkAction'])->name('materials.bulk-action');
    Route::get('/materials/{material}', [MaterialController::class, 'show'])->name('materials.show');
    Route::get('/materials/{material}/download', [MaterialController::class, 'download'])->name('materials.download');
    Route::post('/materials/{material}/share-chat', [MaterialController::class, 'shareToChat'])->name('materials.share-chat');
    Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');

    // Feedback and Evaluation Subsystem (FR010-FR012)
    Route::get('/materials/{material}/feedback', [ReviewController::class, 'index'])->name('materials.feedback');
    Route::post('/materials/{material}/reviews', [ReviewController::class, 'store'])->name('materials.reviews.store');
    Route::post('/reviews/{review}/helpful', [ReviewController::class, 'voteHelpful'])->name('reviews.helpful');

    // Chatbox Subsystem (FR013-FR015)
    Route::get('/inbox', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/inbox/start/{user}', [ChatController::class, 'startWith'])->name('chat.start');
    Route::get('/inbox/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/inbox/{conversation}/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/inbox/{conversation}/poll', [ChatController::class, 'poll'])->name('chat.poll');
    Route::post('/inbox/{conversation}/clear', [ChatController::class, 'clearHistory'])->name('chat.clear');

    // User Account & Profile Subsystem (FR003, Diagram 3.8 & 3.9)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/theme', [ProfileController::class, 'updateTheme'])->name('profile.theme');
    Route::post('/profile/clear-cache', [ProfileController::class, 'clearCache'])->name('profile.clear-cache');
});
