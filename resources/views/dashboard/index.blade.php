@extends('layouts.app')

@section('content')

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row">

    <div class="col-md-3">

        <div class="dashboard-card bg-games shadow">

            <h5>Total Games</h5>

            <h1>{{ $games }}</h1>

        </div>

    </div>

    <div class="col-md-3">

        <div class="dashboard-card bg-package shadow">

            <h5>Total Packages</h5>

            <h1>{{ $packages }}</h1>

        </div>

    </div>

    <div class="col-md-3">

        <div class="dashboard-card bg-orders shadow">

            <h5>Total Orders</h5>

            <h1>{{ $orders }}</h1>

        </div>

    </div>

    <div class="col-md-3">

        <div class="dashboard-card bg-revenue shadow">

            <h5>Total Revenue</h5>

            <h1>${{ number_format($revenue,2) }}</h1>

        </div>

    </div>

</div>

<div class="card shadow mt-4">

    <div class="card-body">

        <h4>Ez Store Admin Panel</h4>

        <p class="text-muted">
            Manage Games, Diamond Packages and Customer Orders.
        </p>

        <div class="row mt-4">

            <div class="col-md-4">

                <a href="/admin/games" class="btn btn-primary w-100">
                    Manage Games
                </a>

            </div>

            <div class="col-md-4">

                <a href="/admin/packages" class="btn btn-success w-100">
                    Manage Packages
                </a>

            </div>

            <div class="col-md-4">

                <a href="/admin/orders" class="btn btn-danger w-100">
                    View Orders
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
