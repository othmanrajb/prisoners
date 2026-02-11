<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Prisonerscontroller;
use App\Http\Controllers\PrisonController;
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
Route::get('/prisoners', [Prisonerscontroller::class, 'index']);
Route::get('/prisoners/create', [Prisonerscontroller::class, 'create']);
Route::post('/prisoners', [Prisonerscontroller::class, 'store']);
Route::get('/prisoners/{id}', [Prisonerscontroller::class, 'show']);
Route::put('/prisoners/{id}', [Prisonerscontroller::class, 'update']);
Route::delete('/prisoners/{id}', [Prisonerscontroller::class, 'destory']);
route::get('/prisoners/{id}', [Prisonerscontroller::class, 'edit']);
 

route::get('/prisons', [PrisonController::class, 'index']);
route::get('/prisons/create', [PrisonController::class, 'create']);
route::post('/prisons', [PrisonController::class, 'store']);
route::get('/prisons/{id}/edit', [PrisonController::class, 'edit']);
route::put('/prisons/{id}', [PrisonController::class, 'update']);
route::delete('/prisons/{id}', [PrisonController::class, 'destroy']);

