<?php

use App\Http\Controllers\Account\DashboardController;
use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Account\ProjectController as AccountProjectController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DesignerController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// Публичные страницы (этап 1: PROFILE-01…04, PROJECT-04…05)
Route::get('/designers/{designerProfile}', [DesignerController::class, 'show'])->name('designers.show');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

// Аутентификация (AUTH-01…04)
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Подтверждение email (AUTH-02)
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

// Личный кабинет (AUTH-05, PROFILE-05, PROJECT-01…07)
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    Route::middleware('role:designer,admin')->prefix('projects')->name('projects.')->group(function () {
        Route::get('/', [AccountProjectController::class, 'index'])->name('index');
        Route::get('/create', [AccountProjectController::class, 'create'])->name('create');
        Route::post('/', [AccountProjectController::class, 'store'])->name('store');
        Route::get('/{project}/edit', [AccountProjectController::class, 'edit'])->name('edit');
        Route::put('/{project}', [AccountProjectController::class, 'update'])->name('update');
        Route::delete('/{project}', [AccountProjectController::class, 'destroy'])->name('destroy');
        Route::post('/{project}/submit', [AccountProjectController::class, 'submit'])->name('submit');

        Route::post('/{project}/images', [AccountProjectController::class, 'uploadImages'])->name('images.store');
        Route::delete('/{project}/images/{image}', [AccountProjectController::class, 'deleteImage'])->name('images.destroy');
        Route::post('/{project}/images/{image}/cover', [AccountProjectController::class, 'setCover'])->name('images.cover');
        Route::patch('/{project}/images/{image}/kind', [AccountProjectController::class, 'updateImageKind'])->name('images.kind');
        Route::post('/{project}/images/order', [AccountProjectController::class, 'reorderImages'])->name('images.order');
    });
});
