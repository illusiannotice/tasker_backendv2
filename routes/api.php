<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\UsersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\tokenCustomAuth;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/login', [UsersController::class, 'login']);
Route::post('/register', [UsersController::class, 'register']);
Route::post('/logout', [UsersController::class, 'logout']);


Route::middleware(tokenCustomAuth::class)->group(function (){

    Route::get('/get_user', [UsersController::class, 'get_user']);
    
    Route::get('/get_tasks', [TaskController::class, 'get_all_tasks']);
    Route::post('/add_task', [TaskController::class, 'add_task']);
});