<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['game','package'])->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function store(Request $request, $game)
    {
        $request->validate([
            'customer_name'=>'required',
            'phone'=>'required',
            'player_id'=>'required',
            'package_id'=>'required',
            'payment_method'=>'required',
        ]);

        $package = Package::findOrFail($request->package_id);

        $order = Order::create([
            'order_number'=>'EZ'.time(),
            'customer_name'=>$request->customer_name,
            'phone'=>$request->phone,
            'game_id'=>$game,
            'package_id'=>$package->id,
            'player_id'=>$request->player_id,
            'server_id'=>$request->server_id,
            'payment_method'=>$request->payment_method,
            'total_price'=>$package->price,
            'status'=>'Pending',
        ]);

        return redirect('/success/'.$order->id);
    }

    public function success(Order $order)
    {
        return view('orders.success',compact('order'));
    }

    public function show(Order $order){}

    public function create(){}

    public function edit(Order $order)
    {
        return view('orders.edit',compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $order->status=$request->status;
        $order->save();

        return redirect('/admin/orders');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return back();
    }
}
