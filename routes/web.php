<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegLogController;
use App\Http\Controllers\UfcController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('main');
Route::get('/ufcwar', [MainController::class, 'ufcwar'])->name('ufcwar')->middleware(['auth']);



Route::get('/register', [RegLogController::class, 'register'])->name('register');
Route::post('/register', [RegLogController::class, 'registerPost'])->name('register');
Route::get('/login', [RegLogController::class, 'login'])->name('login');
Route::post('/login', [RegLogController::class, 'loginPost'])->name('login');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';


Route::get('admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard')->middleware(['auth', 'admin']);

Route::get('admin/logo', [AdminController::class, 'logo'])->name('logo');
Route::post('admin/logo',[AdminController::class,'logoPost'])->name('logoPost');

Route::resource('ufcform',UfcController::class);


