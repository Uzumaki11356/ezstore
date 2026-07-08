@extends('layouts.app')

@section('content')

<h2>Edit Package</h2>

<form
action="/admin/packages/{{ $package->id }}"
method="POST">

@csrf

@method('PUT')

<div class="mb-3">

<label>Game</label>

<select
name="game_id"
class="form-select">

@foreach($games as $game)

<option
value="{{ $game->id }}"
{{ $package->game_id==$game->id ? 'selected':'' }}>

{{ $game->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Package Name</label>

<input
type="text"
name="package_name"
class="form-control"
value="{{ $package->package_name }}">

</div>

<div class="mb-3">

<label>Diamonds</label>

<input
type="number"
name="diamonds"
class="form-control"
value="{{ $package->diamonds }}">

</div>

<div class="mb-3">

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
value="{{ $package->price }}">

</div>

<button
class="btn btn-success">

Update Package

</button>

</form>

@endsection
