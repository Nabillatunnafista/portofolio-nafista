<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ContactController;

// ─── PUBLIC ROUTES ────────────────────────────────────────────────────────────
Route::get('/',        [PortfolioController::class, 'home'])->name('home');
Route::get('/about',   [PortfolioController::class, 'about'])->name('about');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');
Route::post('/contact', [PortfolioController::class, 'sendContact'])->name('contact.send');

// ─── ADMIN AUTH ───────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ─── PROTECTED ADMIN ROUTES ───────────────────────────────────────────
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Profile (single record – no index/show)
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile',      [ProfileController::class, 'update'])->name('profile.update');

        // Education CRUD
        Route::resource('education', EducationController::class)->except(['show']);

        // Skill CRUD
        Route::resource('skill', SkillController::class)->except(['show']);

        // Project CRUD
        Route::resource('project', ProjectController::class)->except(['show']);
        
        // --- TAMBAHAN: PESAN MASUK ---
        Route::get('/contacts', [ContactController::class, 'index'])->name('contact.index');
        Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');
    });
});