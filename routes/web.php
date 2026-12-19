<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Route::view('/', 'welcome')->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::view('dashboard', 'dashboard')->name('dashboard');
// });

Route::redirect('/', '/login')->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function (Request $request) {
        return $request->user()->role === 'admin'
            ? to_route('admin.repairs')
            : to_route('repairs.index');
    })->name('dashboard');

    Route::middleware('user')->group(function () {
        Route::livewire('/repairs', 'pages::repairs.index')->name('repairs.index');
        Route::livewire('/repairs/create', 'pages::repairs.create')->name('repairs.create');
    });

    Route::middleware('admin')->group(function () {
        Route::livewire('/admin/repairs', 'pages::admin.repairs')->name('admin.repairs');
    });
});

require __DIR__.'/settings.php';
