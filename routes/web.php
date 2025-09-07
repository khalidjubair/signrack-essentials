<?php

use App\Http\Controllers\ByosController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/create-variant', [ByosController::class, 'createVariant'])->middleware('customcors');
Auth::routes();
