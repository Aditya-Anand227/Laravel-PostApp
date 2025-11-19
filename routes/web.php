<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    $title = 'Home Page';
    return view('pages.index')->with('title', $title);
});

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/services', function () {
    return view('pages.services');
});

// Route::get('/dashboard', function () {

//     return view('dashboard'); 


// })->middleware(['auth'])->name('dashboard');


Route::get('/dashboard', [DashboardController::class, 'index'])
      ->middleware(['auth'])
      ->name('dashboard');




// Route::resource('posts', PostsController::class)->middleware(['auth']);

Route::middleware('auth')->group(function () {
    Route::resource('posts', PostsController::class)
        ->except(['index', 'show']);
});

Route::resource('posts', PostsController::class)
    ->only(['index', 'show']);


// Breeze Auth Routes (keep them at the end)
require __DIR__.'/auth.php';
