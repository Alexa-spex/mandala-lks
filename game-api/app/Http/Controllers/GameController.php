<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Game;

class GameController extends Controller
{
    public function index()
    {
        return Game::all(); 
    }

    public function show($id)
    {
        $game = Game::find($id);

        if (!$game) {
            return response()->json([
                'status' => 'error',
                'message' => 'Game tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $game
        ], 200, [], JSON_PRETTY_PRINT);
    }
}
