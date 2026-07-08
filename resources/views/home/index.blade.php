@extends('layouts.app')

@section('content')


<!-- =========================
     EZ STORE IMAGE SLIDER
========================= -->

<div id="ezStoreCarousel"
     class="carousel slide mb-5 shadow"
     data-bs-ride="carousel">


    <!-- Indicators -->

    <div class="carousel-indicators">

        <button type="button"
        data-bs-target="#ezStoreCarousel"
        data-bs-slide-to="0"
        class="active">
        </button>


        <button type="button"
        data-bs-target="#ezStoreCarousel"
        data-bs-slide-to="1">
        </button>


        <button type="button"
        data-bs-target="#ezStoreCarousel"
        data-bs-slide-to="2">
        </button>

    </div>



    <!-- Images -->

    <div class="carousel-inner">


        <div class="carousel-item active">

            <img src="{{ asset('images/banner3.webp') }}"
                 class="d-block w-100"
                 style="height:400px; object-fit:cover;">

        </div>



        <div class="carousel-item">

            <img src="{{ asset('images/banner5.jpg') }}"
                 class="d-block w-100"
                 style="height:400px; object-fit:cover;">

        </div>



        <div class="carousel-item">

            <img src="{{ asset('images/banner6.jpeg') }}"
                 class="d-block w-100"
                 style="height:400px; object-fit:cover;">

        </div>


    </div>




    <!-- Previous Button -->

    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#ezStoreCarousel"
            data-bs-slide="prev">


        <span class="carousel-control-prev-icon">
        </span>


    </button>




    <!-- Next Button -->

    <button class="carousel-control-next"
            type="button"
            data-bs-target="#ezStoreCarousel"
            data-bs-slide="next">


        <span class="carousel-control-next-icon">
        </span>


    </button>


</div>





<!-- =========================
        POPULAR GAMES
========================= -->


<h2 class="mb-4 fw-bold">
    🔥 Popular Games
</h2>



<div class="row">


@forelse($games as $game)


<div class="col-lg-3 col-md-4 col-sm-6 mb-4">


    <div class="card game-card h-100 shadow-sm">



        @if($game->image)


        <img src="{{ asset('storage/'.$game->image) }}"
             class="card-img-top"
             style="height:220px;object-fit:cover;">



        @else



        <img src="https://placehold.co/600x400?text={{ urlencode($game->name) }}"
             class="card-img-top"
             style="height:220px;object-fit:cover;">



        @endif





        <div class="card-body d-flex flex-column">


            <h5 class="fw-bold">

                {{ $game->name }}

            </h5>



            <p class="text-muted">

                {{ $game->publisher }}

            </p>




            <a href="{{ route('topup',$game) }}"
               class="btn btn-primary mt-auto w-100">


                💎 Top Up Now


            </a>



        </div>


    </div>


</div>



@empty



<div class="col-12">


<div class="alert alert-warning">

No games available.

</div>


</div>



@endforelse


{{-- </div>






<!-- =========================
        FEATURES
========================= -->


<hr class="my-5">



<div class="row text-center">



<div class="col-md-3">


<h1>⚡</h1>

<h5>
Fast Delivery
</h5>


</div>




<div class="col-md-3">


<h1>🔒</h1>

<h5>
Secure Payment
</h5>


</div>




<div class="col-md-3">


<h1>💎</h1>

<h5>
Best Price
</h5>


</div>




<div class="col-md-3">


<h1>📞</h1>

<h5>
24/7 Support
</h5>


</div>



</div>

 --}}

@endsection
