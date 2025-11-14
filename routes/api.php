<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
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

Route::post('/test-endpoint', function (Request $request) {
    // Log the received data to laravel.log
    Log::info('NodeMCU Data Received:', $request->all());

    return response()->json([
        'success' => true,
        'message' => 'Data received successfully!',
        'data' => $request->all(),
    ]);
});


// routes/api.php

// Route::prefix('v1')->group(function () {
//     Route::get('/users', [UserController::class, 'v1_index']);
//     Route::delete('/users/{id}', [UserController::class, 'v1_destroy']);
//     Route::put('users/{id}', [UserController::class, 'v1_update']);
//     Route::post('/login', [AuthController::class, 'login']);

// });
