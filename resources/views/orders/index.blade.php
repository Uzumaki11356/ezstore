@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">

<h2>Orders Management</h2>

</div>

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>No</th>

<th>Customer</th>

<th>Game</th>

<th>Package</th>

<th>Payment</th>

<th>Total</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>

<tbody>

@foreach($orders as $order)

<tr>

<td>{{ $order->order_number }}</td>

<td>{{ $order->customer_name }}</td>

<td>{{ $order->game->name }}</td>

<td>{{ $order->package->package_name }}</td>

<td>{{ $order->payment_method }}</td>

<td>${{ number_format($order->total_price,2) }}</td>

<td>

@if($order->status=="Pending")

<span class="badge bg-warning">
Pending
</span>

@elseif($order->status=="Paid")

<span class="badge bg-primary">
Paid
</span>

@else

<span class="badge bg-success">
Completed
</span>

@endif

</td>

<td>

<a
href="/admin/orders/{{ $order->id }}/edit"
class="btn btn-warning btn-sm">

Edit

</a>

<form
action="/admin/orders/{{ $order->id }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this order?')">

Delete

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

@endsection
