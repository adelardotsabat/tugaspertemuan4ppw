<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactAdminController;

// ===== Route publik =====
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/about', [PortfolioController::class, 'about'])->name('about');
Route::get('/education', [PortfolioController::class, 'education'])->name('education');

Route::get('/portfolio', [PortfolioController::class, 'projects'])->name('portfolio.projects');
Route::get('/portfolio/{project:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

// ===== Route khusus user login (semua role) =====
Route::get('/profile-saya', function () {
    return view('profile-saya');
})->middleware('auth')->name('profile.saya');

// ===== Route admin (semua URL diawali /post) =====
Route::prefix('post')->middleware(['auth', 'admin'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('dashboard/cache/clear', [DashboardController::class, 'clearCache'])->name('dashboard.cache.clear');

    Route::resource('projects', ProjectController::class);

    // Route tugas praktikum (Trash, Restore, Force Delete)
    Route::get('projects-trash', [ProjectController::class, 'trash'])->name('projects.trash');
    Route::post('projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
    Route::delete('projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])->name('projects.forceDelete');

    // Gallery
    Route::post('projects/{project}/images', [ProjectGalleryController::class, 'store'])->name('projects.images.store');
    Route::put('projects/{project}/images/{image}', [ProjectGalleryController::class, 'update'])->name('projects.images.update');
    Route::delete('projects/{project}/images/{image}', [ProjectGalleryController::class, 'destroy'])->name('projects.images.destroy');

    // Latihan Mandiri: edit & update skill
    Route::resource('skills', SkillController::class)->only(['edit', 'update']);

    // Kategori (rename -> invalidasi cache)
    Route::resource('categories', CategoryController::class)->only(['index', 'edit', 'update']);

    // Latihan Mandiri: Admin Contacts
    Route::get('contacts', [ContactAdminController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{contact}', [ContactAdminController::class, 'show'])->name('contacts.show');
});

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// Route login/logout dari Breeze
require __DIR__.'/auth.php';