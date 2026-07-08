<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use App\Models\Package;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index',[
            'games' => Game::count(),
            'packages' => Package::count(),
            'orders' => Order::count(),
            'revenue' => Order::sum('total_price')
        ]);
    }
}
