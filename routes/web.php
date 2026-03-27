<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use app\Http\Middleware\AgeCheck;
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
Route::get('/', function () {
    return view('welcome');
})->name('welcome');


Route::get('/testing', function () {
    return view('testing');
});

Route::get('/userform', [UserController::class, 'index'])->name('userform');

Route::post('/add', [UserController::class, 'adduser'])->name('adduser ');

Route::get('/home', [UserController::class, 'indexHome'])
    ->name('home')
    ->middleware(['agecheck','countrycheck']);
    
    
Route::get('/about', [UserController::class, 'indexAbout'])
    ->name('about')
    ->middleware('agecheck');


