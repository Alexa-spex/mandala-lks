<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;


Route::get('/test', function () {
    return response()->json([
        'status' => 'API OK',
        'message' => 'Laravel backend ready'
    ]);
});


Route::get('/games', [GameController::class, 'index']);