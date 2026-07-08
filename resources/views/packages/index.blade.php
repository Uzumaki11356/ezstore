@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

<h2>Package Management</h2>

<a href="/admin/packages/create"
class="btn btn-primary">

+ Add Package

</a>

</div>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>

<th>Game</th>

<th>Package</th>

<th>Diamonds</th>

<th>Price</th>

<th width="180">Action</th>

</tr>

</thead>

<tbody>

@foreach($packages as $package)

<tr>

<td>{{ $package->id }}</td>

<td>{{ $package->game->name }}</td>

<td>{{ $package->package_name }}</td>

<td>{{ $package->diamonds }}</td>

<td>${{ $package->price }}</td>

<td>

<a
href="/admin/packages/{{ $package->id }}/edit"
class="btn btn-warning btn-sm">

Edit

</a>

<form
action="/admin/packages/{{ $package->id }}"
method="POST"
class="d-inline">

@csrf

@method('DELETE')

<button
class="btn btn-danger btn-sm">

Delete

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

@endsection
