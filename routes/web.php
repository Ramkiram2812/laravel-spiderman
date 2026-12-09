<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpiderManController;
use App\Http\Controllers\SpiderImageController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/spiderman', [SpiderManController::class, 'index']);
Route::get('/spider', [SpiderImageController::class, 'index']);

Route::post('/spider/upload', [SpiderImageController::class, 'store'])
    ->name('spider.upload');
