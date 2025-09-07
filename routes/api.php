<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\ShopifyShippingController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::options('/{any}', function (Request $request) {
    $allowedOrigins = [
        'https://ledsigncity.com',
        'https://signrack.com'
    ];
    
    $origin = $request->header('Origin');
    $allowOrigin = in_array($origin, $allowedOrigins) ? $origin : 'https://ledsigncity.com';
    
    return response('', 200)
        ->header('Access-Control-Allow-Origin', $allowOrigin)
        ->header('Access-Control-Allow-Methods', 'POST, GET, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type');
})->where('any', '.*');

Route::post('/shopify/shipping-rates', [ShopifyShippingController::class, 'calculateRates'])->middleware('api');