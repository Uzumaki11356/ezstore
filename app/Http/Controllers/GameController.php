<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::latest()->get();
        return view('games.index', compact('games'));
    }

    public function create()
    {
        return view('games.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'publisher' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = $request->file('image')->store('games', 'public');
        }

        Game::create([
            'name' => $request->name,
            'publisher' => $request->publisher,
            'image' => $imageName,
            'status' => 1
        ]);

        return redirect()->route('games.index')
            ->with('success', 'Game added successfully.');
    }

    public function edit(Game $game)
    {
        return view('games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $request->validate([
            'name' => 'required',
            'publisher' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('image')) {

            if ($game->image) {
                Storage::disk('public')->delete($game->image);
            }

            $game->image = $request->file('image')->store('games', 'public');
        }

        $game->name = $request->name;
        $game->publisher = $request->publisher;

        $game->save();

        return redirect()->route('games.index')
            ->with('success', 'Game updated successfully.');
    }

    public function destroy(Game $game)
    {
        if ($game->image) {
            Storage::disk('public')->delete($game->image);
        }

        $game->delete();

        return redirect()->route('games.index')
            ->with('success', 'Game deleted successfully.');
    }
}
