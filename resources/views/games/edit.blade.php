@extends('layouts.app')

@section('content')

<h2>Edit Game</h2>

<form action="{{ route('games.update',$game) }}"
method="POST"
enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="mb-3">

<label>Game Name</label>

<input
type="text"
name="name"
class="form-control"
value="{{ $game->name }}">

</div>

<div class="mb-3">

<label>Publisher</label>

<input
type="text"
name="publisher"
class="form-control"
value="{{ $game->publisher }}">

</div>

<div class="mb-3">

<label>New Image</label>

<input
type="file"
name="image"
class="form-control">

</div>

@if($game->image)

<img src="{{ asset('storage/'.$game->image) }}"
width="180"
class="mb-3 rounded">

@endif

<button class="btn btn-success">

Update Game

</button>

</form>

@endsection
