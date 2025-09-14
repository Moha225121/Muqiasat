<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstimateController;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Route for viewing estimates
Route::get('/estimates', [EstimateController::class, 'index'])->name('estimates.index');

// Add the missing routes here
Route::get('/projects/view', [ProjectController::class, 'view'])->name('projects.view');
Route::get('/projects/compare', [ProjectController::class, 'compare'])->name('projects.compare');
Route::get('/projects/report', [ProjectController::class, 'report'])->name('projects.report');