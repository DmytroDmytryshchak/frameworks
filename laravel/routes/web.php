<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/transactions', [
    TestController::class,
    'index'
]);

Route::post('/transactions', [
    TestController::class,
    'create'
]);

Route::get('/transactions/{id}', [
    TestController::class,
    'show'
]);

Route::patch('/transactions/{id}', [
    TestController::class,
    'update'
]);

Route::delete('/transactions/{id}', [
    TestController::class,
    'delete'
]);
