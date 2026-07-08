@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Game Management</h2>

    <a href="{{ route('games.create') }}" class="btn btn-success">
        + Add Game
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
        <th>Image</th>
        <th>Name</th>
        <th>Publisher</th>
        <th width="180">Action</th>
    </tr>

    </thead>

    <tbody>

    @foreach($games as $game)

    <tr>

        <td>{{ $game->id }}</td>

        <td>

            @if($game->image)
                <img src="{{ asset('storage/'.$game->image) }}"
                     width="90"
                     class="rounded">
            @endif

        </td>

        <td>{{ $game->name }}</td>

        <td>{{ $game->publisher }}</td>

        <td>

            <a href="{{ route('games.edit',$game) }}"
               class="btn btn-warning btn-sm">
                Edit
            </a>

            <form action="{{ route('games.destroy',$game) }}"
                  method="POST"
                  class="d-inline">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete this game?')">

                    Delete

                </button>

            </form>

        </td>

    </tr>

    @endforeach

    </tbody>

</table>

@endsection
