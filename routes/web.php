<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\StatistikController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('mata-kuliah', MataKuliahController::class);
    Route::resource('tugas', TugasController::class)->parameters([
        'tugas' => 'tugas'
    ]);
    Route::get('statistik-tugas', [StatistikController::class,'index'])->name('statistik-tugas.index');
});
require __DIR__.'/auth.php';
