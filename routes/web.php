<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/cabinet', function () {
        return view('cabinet');
    })->name('cabinet');

    Route::name('applications.')->prefix('applications')->group(function () {
        Route::get('', [ApplicationController::class, 'index'])->name('index');
        Route::get('create', [ApplicationController::class, 'create'])->name('create');
        Route::post('', [ApplicationController::class, 'store'])->name('store');
        Route::get('{application}/review', [ApplicationController::class, 'reviewCreate'])->name('review');
        Route::post('{application}/review', [ApplicationController::class, 'reviewStore'])->name('review.store');
    });

    Route::middleware('admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('', AdminDashboardController::class)->name('dashboard');
            Route::patch('applications/{application}/status', [AdminApplicationController::class, 'updateStatus'])
                ->name('applications.status');
            Route::resource('applications', AdminApplicationController::class)->except('show');
            Route::resource('reviews', AdminReviewController::class)->except('show');
            Route::resource('rooms', AdminRoomController::class)->except('show');
            Route::resource('users', AdminUserController::class)->except('show');
        });
});
