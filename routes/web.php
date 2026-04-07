<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionController;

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
});

Route::get('sumar/{num1}/{num2}', [OperacionController::class, 'sumar']);
Route::get('restar/{num1}/{num2}', [OperacionController::class, 'restar']);


Route::get('cuadratica/{a}/{b}/{c}', [OperacionController::class, 'cuadratica']);
Route::get('areaEqui/{lado}', [OperacionController::class, 'areaEqui']);
Route::get('areaCircu/{radio}', [OperacionController::class, 'areaCircu']);
Route::get('factorial/{n}', [OperacionController::class, 'factorial']);