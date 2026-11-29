<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\CertificatePublicController;
use App\Http\Controllers\ContactMessagePublicController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectPublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');

// Public Projects Showcase
Route::get('/projects', [ProjectPublicController::class, 'index'])->name('projects.index');
Route::get('/projects/{project:slug}', [ProjectPublicController::class, 'show'])->name('projects.show');

// Public Certificates Showcase
Route::get('/certificates', [CertificatePublicController::class, 'index'])->name('certificates.index');
Route::get('/certificates/{certificate:slug}', [CertificatePublicController::class, 'show'])->name('certificates.show');

// Public Contact Form Submission
Route::post('/contact', [ContactMessagePublicController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

// Administrative Authentication & Protected Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest only (unauthenticated users)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
    });

    // Protected routes (requires authentication)
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Projects Management
        Route::resource('projects', ProjectController::class)->except(['show']);
        Route::delete('projects/{project}/gallery/{gallery}', [ProjectController::class, 'destroyGallery'])
            ->name('projects.gallery.destroy');

        // Certificates Management
        Route::resource('certificates', CertificateController::class)->except(['show']);

        // Messages Inbox Management
        Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::patch('messages/{message}/toggle-read', [MessageController::class, 'toggleRead'])
            ->name('messages.toggle-read');
        Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    });
});
