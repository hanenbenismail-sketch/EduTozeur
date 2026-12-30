
<?php

use App\Http\Controllers\ApprenantDashboardController;
use App\Http\Controllers\ApprenantInscriptionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Back\FormationController;
use App\Http\Controllers\Back\FormateurController;
use App\Http\Controllers\FormateurDashboardController;
use App\Http\Controllers\FormateurInscriptionController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', [PageController::class, 'index'])->name('home');

// Pages eLEARNING
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/courses', [PageController::class, 'courses'])->name('courses');
Route::get('/team', [PageController::class, 'team'])->name('team');
Route::get('/testimonial', [PageController::class, 'testimonial'])->name('testimonial');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/categories', [PageController::class, 'categories'])->name('categories');

// Dashboard Admin
Route::middleware(['auth', 'admin'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {
        Route::view('/', 'back.layout.home')->name('home');

        Route::resource('formations', FormationController::class);
        Route::resource('formateurs', FormateurController::class);
    });

// Dashboard Formateur
Route::middleware(['auth', 'role:formateur'])
    ->prefix('formateur')
    ->name('formateur.')
    ->group(function () {
        Route::get('/dashboard', [FormateurDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/inscriptions', [FormateurInscriptionController::class, 'index'])
            ->name('inscriptions.index');

        Route::patch('/inscriptions/{id}/status', [FormateurInscriptionController::class, 'updateStatus'])
            ->name('inscriptions.updateStatus');
    });

// Dashboard Apprenant
Route::middleware(['auth', 'role:apprenant'])
    ->prefix('apprenant')
    ->name('apprenant.')
    ->group(function () {
        Route::get('/dashboard', [ApprenantDashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('/formations/{formation}/inscription',
            [ApprenantInscriptionController::class, 'store']
        )->name('inscriptions.store');
    });

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
