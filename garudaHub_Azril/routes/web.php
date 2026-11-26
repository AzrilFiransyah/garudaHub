<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class, 'index'])->name('home');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pasang proyek wajib login
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');

    // Bidding & pemilihan pemenang wajib login
    Route::post('/projects/{project}/bids', [BidController::class, 'store'])->name('bids.store');
    Route::post('/projects/{project}/bids/{bid}/winner', [BidController::class, 'pickWinner'])->name('bids.winner');
});

// Diletakkan setelah /projects/create agar 'create' tidak tertangkap sebagai {project}
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
