<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BoardController;
use App\Events\ReverbTest;

Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);

Route::get('boards', [BoardController::class, 'getPublic']);
Route::get('board/{hash}', [BoardController::class, 'getByHash']);

Route::post('reverb/test', function (Request $request) {
    ReverbTest::dispatch([
        'number' => ($request->number + 5) ?? 0,
        'time' => now()->toIso8601String(),
    ]);

    return response()->json(['status' => 'sent']);
});

Route::middleware('auth:sanctum')->group(function() {
    Route::post('boards', [BoardController::class, 'store']);
    Route::post('boards/{board}/publish', [BoardController::class, 'publishBoard']);
    Route::post('boards/{board}/like', [BoardController::class, 'likeBoard']);
    
    Route::get('my-boards', [BoardController::class, 'getPrivate']);
    Route::get('allowed-boards', [BoardController::class, 'getAllowed']);

    Route::get('boards/{board}', [BoardController::class, 'show']);
    Route::put('boards/{board}', [BoardController::class, 'update']);
    Route::post('boards/{board}', [BoardController::class, 'update']);
    Route::post('allow-board', [BoardController::class, 'allowBoard']);

    Route::delete('boards/{board}', [BoardController::class, 'delete']);
});
