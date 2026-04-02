<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ToDoController;
use App\Http\Controllers\DiariesController;
use App\Http\Controllers\CreateControler;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/why', function () {
    return view('why');
});

Route::get('/todos', [ToDoController::class, 'index']);
Route::get('/todos/create', [ToDoController::class, 'create']);
Route::get('/diaries', [DiariesController::class, 'index']);
Route::get('/diaries/create', [DiariesController::class, 'create']);
Route::get('/diaries/{diary}', [DiariesController::class, 'show']);
Route::get('/todos/{todo}', [ToDoController::class, 'show']);
Route::post('/todos', [ToDoController::class, 'store']);
Route::post('/diaries', [DiariesController::class, 'store']);
Route::get('/todos/{todo}/edit', [ToDoController::class, 'edit']);  
Route::put('/todos/{todo}', [ToDoController::class, 'update']);