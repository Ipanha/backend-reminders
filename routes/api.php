<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\AuthenticationController;

Route::get('/user', function (Request $request){
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthenticationController::class, 'login'])->name('login');
Route::post('/register', [AuthenticationController::class, 'register']);


Route::middleware('auth:sanctum')->group(function (){
    Route::get('/index', [TaskController::class, 'index']);
    Route::post('/add', [TaskController::class, 'store']);
    Route::get('/task/{id}', [TaskController::class, 'show']);
    Route::delete('/delete-task/{id}', [TaskController::class, 'destroy']);
    Route::put('/update-task/{id}', [TaskController::class, 'update']);

    
});
