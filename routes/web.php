<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\PropertyController;

// Public login
// Redirect home page to login
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.post');
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

// Admin group
Route::prefix('admin')->middleware('admin.auth')->name('admin.')->group(function () {
    Route::get('/dashboard', function(){
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('properties', PropertyController::class)->names('properties');

    Route::get('properties-trash', [PropertyController::class,'trash'])->name('properties.trash');
    Route::post('properties-restore/{id}', [PropertyController::class,'restore'])->name('properties.restore');
    Route::delete('properties-forcedelete/{id}', [PropertyController::class,'forceDelete'])->name('properties.forceDelete');
});
