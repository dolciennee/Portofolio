<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JourneyController;
use App\Http\Controllers\Admin\MomentController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Public Portfolio Route
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');

// Admin Authentication
Route::get('/manage/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/manage/login', [AuthController::class, 'login'])->name('admin.login.submit');

// Protected Laravel Admin Dashboard
Route::prefix('manage')->name('admin.')->middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('skills', SkillController::class)->except(['show']);
    Route::resource('projects', ProjectController::class)->except(['show']);
    Route::resource('journeys', JourneyController::class)->except(['show']);
    Route::resource('moments', MomentController::class)->except(['show']);
});
