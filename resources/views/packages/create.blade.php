@extends('layouts.app')

@section('content')

<h2>Add Package</h2>

<form
action="/admin/packages"
method="POST">

@csrf

<div class="mb-3">

<label>Game</label>

<select
name="game_id"
class="form-select">

@foreach($games as $game)

<option
value="{{ $game->id }}">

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
class="form-control">

</div>

<div class="mb-3">

<label>Diamonds</label>

<input
type="number"
name="diamonds"
class="form-control">

</div>

<div class="mb-3">

<label>Price ($)</label>

<input
type="number"
step="0.01"
name="price"
class="form-control">

</div>

<button
class="btn btn-primary">

Save Package

</button>

</form>

@endsection
