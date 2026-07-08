@extends('layouts.app')

@section('content')

<div class="text-center">

<div class="card shadow p-5">

<h1 class="text-success">
✅ Order Submitted
</h1>

<h3>{{ $order->order_number }}</h3>

<hr>

<p>

<strong>Name</strong>

<br>

{{ $order->customer_name }}

</p>

<p>

<strong>Player ID</strong>

<br>

{{ $order->player_id }}

</p>

<p>

<strong>Payment</strong>

<br>

{{ $order->payment_method }}

</p>

<p>

<strong>Total</strong>

<br>

${{ $order->total_price }}

</p>

<p>

Status

<br>

<span class="badge bg-warning">

{{ $order->status }}

</span>

</p>

<a href="/"
class="btn btn-primary">

Back Home

</a>

</div>

</div>

@endsection
