<?php

use App\Http\Controllers\CareerController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\SessionController;
use App\Jobs\TranslateCareer;
use App\Models\Career;
use Illuminate\Support\Facades\Route;


Route::view('/', 'dashboard');
Route::view('/contact', 'contact');

Route::get('/careers', [CareerController::class, 'index']);
Route::get('/careers/create', [CareerController::class, 'create']);
Route::post('/careers', [CareerController::class, 'store'])->middleware('auth');
Route::get('/careers/{career}', [CareerController::class, 'show']);

Route::get('/careers/{career}/edit', [CareerController::class, 'edit'])
    ->middleware('auth')
    ->can('edit', 'career');

Route::patch('/careers/{career}', [CareerController::class, 'update'])
    ->middleware('auth')
    ->can('edit', 'career');

Route::delete('/careers/{career}', [CareerController::class, 'destroy'])
    ->middleware('auth')
    ->can('edit', 'career');


// Auth
Route::get('/register', [RegisterUserController::class, 'create']);
Route::post('/register', [RegisterUserController::class, 'store']);

Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store']);
Route::post('/logout', [SessionController::class, 'destroy']);