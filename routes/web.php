<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CommentsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/create', [BlogController::class, 'create']);
Route::get('/blog/{blog}', [BlogController::class, 'show']);
Route::post('/blog', [BlogController::class, 'store']);
Route::delete('/blog/{blog}', [BlogController::class, 'destroy']);
Route::post('/blog/{blog}/comments', [CommentsController::class, 'store']);
Route::get('/categories', [CategoriesController::class, 'index']);
Route::get('/categories/create', [CategoriesController::class, 'create']);
Route::get('/categories/{category}', [CategoriesController::class, 'show']);
Route::post('/categories', [CategoriesController::class, 'store']);
