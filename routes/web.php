<?php

use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\CompanyJobController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/theme', [ProfileController::class, 'updateTheme'])->name('profile.theme');
});

Route::middleware(['auth', 'role:company_hr'])->prefix('company')->name('company.')->group(function () {
    Route::get('/jobs', [CompanyJobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/create', [CompanyJobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [CompanyJobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{job}/edit', [CompanyJobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [CompanyJobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job}', [CompanyJobController::class, 'destroy'])->name('jobs.destroy');

    Route::get('/advertisements', [AdvertisementController::class, 'index'])->name('advertisements.index');
    Route::post('/advertisements', [AdvertisementController::class, 'store'])->name('advertisements.store');
    Route::delete('/advertisements/{advertisement}', [AdvertisementController::class, 'destroy'])->name('advertisements.destroy');

    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
});

Route::middleware(['auth', 'role:employee'])->group(function () {
    Route::get('/jobs/{job}/apply', [ApplicationController::class, 'create'])->name('jobs.apply');
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('jobs.apply.store');
});

require __DIR__.'/auth.php';
