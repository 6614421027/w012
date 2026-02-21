<?php

use App\Http\Controllers\CommunityController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {  
    Route::get('/community',[CommunityController::class,'index'])->name('community.index');
 Route::get('/community/create',[CommunityController::class,'create'])->name('community.create');
    Route::post('/community/store',[CommunityController::class,'store'])->name('community.store');
    Route::get('/community/{community}/edit',[CommunityController::class,'edit'])->name('community.edit');
    Route::put('/community/{community}',[CommunityController::class,'update'])->name('community.update');
    Route::delete('/community/{community}',[CommunityController::class,'destroy'])->name('community.destroy');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
