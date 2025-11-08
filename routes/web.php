<?php

use Illuminate\Support\Facades\Route;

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

use App\Http\Controllers\TableController;

Route::get('/truncate', [TableController::class, 'index'])->name('truncate.index');
Route::post('/truncate', [TableController::class, 'truncate'])->name('truncate.run');

