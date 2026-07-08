@extends('layouts.app')

@section('content')

<h2>Add New Game</h2>

<form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Game Name</label>
        <input type="text" name="name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Publisher</label>
        <input type="text" name="publisher" class="form-control">
    </div>

    <div class="mb-3">
        <label>Game Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-primary">
        Save Game
    </button>

</form>

@endsection
