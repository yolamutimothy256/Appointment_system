<?php

use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

    Route::get('create',[AppointmentController::class,'create']);
    Route::post('create',[AppointmentController::class,'store'])->name('book');
    
    Route::get('index',[AppointmentController::class,'show'])->name('display');
    Route::delete('delete/{id}',[AppointmentController::class,'destroy'])->name('delete');
    Route::get('edit/{id}',[AppointmentController::class,'edit'])->name('edit');
    Route::patch('update/{id}',[AppointmentController::class,'update'])->name('up');