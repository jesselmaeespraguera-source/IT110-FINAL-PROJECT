<?php

use App\Http\Controllers\ProjectController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public portfolio
Route::get('/', fn () => Inertia::render('Welcome', [
    'projects' => Project::latest('id')->get(),
]))->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    // Owner only
    Route::resource('projects', ProjectController::class)
        ->only(['index','store', 'update', 'destroy'])
        ->middleware('can:manage-projects');
});

require __DIR__.'/settings.php';

