<?php

use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MenuSectionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin', fn() => Inertia::render('Admin/Dashboard/Index'))->name('admin.index');

    Route::resource('/admin/items', ItemController::class)->names('items');
    Route::resource('/admin/menus', MenuController::class)->names('menus');
    Route::resource('/admin/sections', MenuSectionController::class)->names('sections');
    Route::resource('/admin/branches', BranchController::class)->names('branches');
});

require __DIR__ . '/auth.php';
