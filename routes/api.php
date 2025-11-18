<?php

use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\tokenCustomAuth;
use Illuminate\Foundation\Testing\Concerns\MakesHttpRequests;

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

    Route::get('/get_user', [UsersController::class, 'getUser']);
    
    Route::post('/get_directories', [DirectoryController::class, 'get_directories']);
    Route::post('/add_directory', [DirectoryController::class,'make_directory']);
    Route::post('/delete', [DirectoryController::class, 'remove_directory']);

    Route::post('/create_file', [FileController::class, 'create_file']);
    Route::post('/get_files', [FileController::class, 'get_files']);
    Route::post('/delete_file', [FileController::class, 'delete']);

    Route::get('/admin/get_users', [AdminController::class, 'get_users']);
    Route::get('/admin/get_directories/{user_id}', [AdminController::class, 'get_directories']);
    Route::get('/admin/get_files/{name}/{path}/{user_id}', [AdminController::class, 'get_files']);
    Route::post('/admin/delete_user', [AdminController::class, 'del_user']);
    Route::post('/admin/delete_directory', [AdminController::class, 'del_directory']);
    Route::post('/admin/delete_file', [AdminController::class, 'del_file']);
});