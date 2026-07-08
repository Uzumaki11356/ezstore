<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Game;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('game')->latest()->get();

        return view('packages.index', compact('packages'));
    }

    public function create()
    {
        $games = Game::all();

        return view('packages.create', compact('games'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'game_id'=>'required',
            'package_name'=>'required',
            'diamonds'=>'required|numeric',
            'price'=>'required|numeric'
        ]);

        Package::create($request->all());

        return redirect('/admin/packages')
            ->with('success','Package Added Successfully');
    }

    public function edit(Package $package)
    {
        $games = Game::all();

        return view('packages.edit', compact('package','games'));
    }

    public function update(Request $request, Package $package)
    {
        $request->validate([
            'game_id'=>'required',
            'package_name'=>'required',
            'diamonds'=>'required|numeric',
            'price'=>'required|numeric'
        ]);

        $package->update($request->all());

        return redirect('/admin/packages')
            ->with('success','Package Updated Successfully');
    }

    public function destroy(Package $package)
    {
        $package->delete();

        return back()->with('success','Package Deleted');
    }

    public function show(Package $package)
    {
        //
    }
}
