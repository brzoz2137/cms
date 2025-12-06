<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PageController;
use App\Models\Page;

// Publiczna strona
Route::get('/', function () {
    $page = \App\Models\Page::where('slug','home')->first();
    return view('frontend.home', compact('page'));
});

// Panel admina
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('pages', PageController::class);
});

Route::get('/', function () {
    $page = Page::where('slug','home')->first();
    return view('frontend.home', compact('page'));
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('/admin/pages', PageController::class)->middleware('auth')->names('admin.pages');


require __DIR__.'/auth.php';
