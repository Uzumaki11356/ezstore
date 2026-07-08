@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header">

<h3>Admin Login</h3>

</div>

<div class="card-body">

@if(session('error'))

<div class="alert alert-danger">

{{ session('error') }}

</div>

@endif

<form method="POST"

action="/admin/login">

@csrf

<div class="mb-3">

<label>Username</label>

<input

type="text"

name="username"

class="form-control">

</div>

<div class="mb-3">

<label>Password</label>

<input

type="password"

name="password"

class="form-control">

</div>

<button

class="btn btn-primary w-100">

LOGIN

</button>

</form>

</div>

</div>

</div>

</div>

@endsection
