<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Package;

class HomeController extends Controller
{
    public function index()
    {
        $games = Game::where('status',1)->get();

        return view('home.index',compact('games'));
    }

    public function topup(Game $game)
    {
        $packages = Package::where('game_id',$game->id)
            ->orderBy('price')
            ->get();

        return view('home.topup',compact('game','packages'));
    }
}
