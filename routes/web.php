<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\AboutController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/motor/tambah', [MotorController::class, 'create'])->name('motor.create');
Route::post('/motor/store', [MotorController::class, 'store'])->name('motor.store');
Route::get('/about', [AboutController::class, 'about'])->name('about');
Route::get('/edit-motor/{id}', [MotorController::class, 'edit'])->name('motor.edit');
Route::put('/update-motor/{id}', [MotorController::class, 'update'])->name('motor.update');
Route::delete('/hapus-motor/{id}', [MotorController::class, 'destroy'])->name('motor.destroy');
