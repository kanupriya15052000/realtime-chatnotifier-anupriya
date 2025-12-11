<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\MessageController;

Route::post('/messages', [MessageController::class, 'store']);

Route::get('/', function () {
    return view('welcome');
});
