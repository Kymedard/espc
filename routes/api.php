<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API v1 endpoints
Route::prefix('v1')->group(function () {
    Route::get('/pages', [ApiController::class, 'pages']);
    Route::get('/formations', [ApiController::class, 'formations']);
    Route::get('/posts', [ApiController::class, 'posts']);
    Route::get('/events', [ApiController::class, 'events']);
    Route::get('/testimonials', [ApiController::class, 'testimonials']);
    Route::get('/documents', [ApiController::class, 'documents']);
    Route::get('/search', [ApiController::class, 'search']);
    Route::get('/stats', [ApiController::class, 'stats']);
    Route::get('/navigation', [ApiController::class, 'navigation']);
});
