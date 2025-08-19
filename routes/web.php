<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/add', [PageController::class, 'add'])->name('add');
Route::get('/subtract', [PageController::class, 'subtract'])->name('subtract');
Route::get('/multiply', [PageController::class, 'multiply'])->name('multiply');
Route::get('/division', [PageController::class, 'division'])->name('division');