@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header">

<h3>Update Order</h3>

</div>

<div class="card-body">

<form action="/admin/orders/{{ $order->id }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Order Number</label>

<input
type="text"
class="form-control"
value="{{ $order->order_number }}"
readonly>

</div>

<div class="mb-3">

<label>Customer</label>

<input
type="text"
class="form-control"
value="{{ $order->customer_name }}"
readonly>

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option
value="Pending"
{{ $order->status=='Pending'?'selected':'' }}>

Pending

</option>

<option
value="Paid"
{{ $order->status=='Paid'?'selected':'' }}>

Paid

</option>

<option
value="Completed"
{{ $order->status=='Completed'?'selected':'' }}>

Completed

</option>

</select>

</div>

<button
class="btn btn-success">

Update Status

</button>

<a
href="/admin/orders"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

@endsection
