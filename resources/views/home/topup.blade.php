@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col-lg-4">

        <div class="card shadow">

            @if($game->image)

            <img src="{{ asset('storage/'.$game->image) }}"
                 class="card-img-top"
                 style="height:300px;object-fit:cover;">

            @endif

            <div class="card-body text-center">

                <h3>{{ $game->name }}</h3>

                <p class="text-muted">{{ $game->publisher }}</p>

            </div>

        </div>

    </div>

    <div class="col-lg-8">

        <form action="/topup/{{ $game->id }}" method="POST">

            @csrf

            <div class="card shadow mb-4">

                <div class="card-header bg-primary text-white">

                    Account Information

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6">

                            <label>Player ID</label>

                            <input
                                type="text"
                                name="player_id"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-6">

                            <label>Server ID</label>

                            <input
                                type="text"
                                name="server_id"
                                class="form-control">

                        </div>

                    </div>

                    <div class="mt-3">

                        <label>Customer Name</label>

                        <input
                            type="text"
                            name="customer_name"
                            class="form-control"
                            required>

                    </div>

                    <div class="mt-3">

                        <label>Telegram Phone Number</label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            required>

                    </div>

                </div>

            </div>

            <div class="card shadow mb-4">

                <div class="card-header bg-success text-white">

                     Select Diamond Package

                </div>

                <div class="card-body">

                    <div class="row">

                        @foreach($packages as $package)

                        <div class="col-md-6 mb-3">

                            <label class="card p-3 text-center package-card">

                                <input
                                    type="radio"
                                    name="package_id"
                                    value="{{ $package->id }}"
                                    required>

                                <h5 class="mt-2">

                                    {{ $package->diamonds }} Diamonds

                                </h5>

                                <strong>

                                    {{ $package->package_name }}

                                </strong>

                                <div class="text-primary">

                                    ${{ number_format($package->price,2) }}

                                </div>

                            </label>

                        </div>

                        @endforeach

                    </div>

                </div>

            </div>

            <div class="card shadow mb-4">

                <div class="card-header bg-warning">

                    Payment Method

                </div>

                <div class="card-body">

                    <select
                        name="payment_method"
                        class="form-select">

                        <option>ABA</option>
                        <option>ACLEDA</option>
                        <option>Wing Bank</option>
                        <option>TrueMoney</option>
                        <option>KHQR</option>

                    </select>

                </div>

            </div>

            <button
                 class="btn btn-primary btn-lg w-100 shadow">

                BUY NOW

            </button>

        </form>

    </div>

</div>

@endsection
