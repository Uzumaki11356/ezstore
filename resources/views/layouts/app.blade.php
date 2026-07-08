<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EZ Store - Game Top Up</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>

        body{
            background:#da94b6;
            font-family:Arial,Helvetica,sans-serif;
        }

        .navbar{
            background:linear-gradient(90deg,#2a0f11,#eb25d4);
        }

        .navbar-brand{
            font-size:28px;
            font-weight:bold;
        }

        .nav-link{
            color:white !important;
            margin-left:15px;
        }

        .nav-link:hover{
            color:#d1cb1e !important;
        }

        .hero{
            background:linear-gradient(135deg,#6a0661,#d038eb);
            color:white;
            border-radius:20px;
            padding:60px;
            margin-bottom:40px;
        }

        .game-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            transition:.3s;
        }

        .game-card:hover{
            transform:translateY(-10px);
            box-shadow:0 15px 30px rgba(0,0,0,.25);
        }

        .game-card img{
            height:220px;
            object-fit:cover;
        }

        .btn-primary{
            border-radius:30px;
        }

        footer{
            margin-top:70px;
            background:#ed91ae;
            color:white;
            text-align:center;
            padding:25px;
        }

        .dashboard-card{
            border:none;
            border-radius:20px;
            color:white;
            padding:25px;
            margin-bottom:20px;
        }

        .bg-games{
            background:#2563eb;
        }

        .bg-package{
            background:#16a34a;
        }

        .bg-orders{
            background:#dc2626;
        }

        .bg-revenue{
            background:#9333ea;
        }
        .logo-text{
    font-size:28px;
    font-weight:900;

    background:linear-gradient(
        90deg,
        #00ffff,
        #2563eb,
        #9333ea,
        #ff00aa
    );

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow sticky-top">

    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="/">

    <img src="{{ asset('images/ezstore.png') }}"
         width="45"
         height="45"
         class="me-2 rounded-circle">

    <a class="navbar-brand logo-text" href="/">
    EZ Store
</a>

</a>

        <button class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#navbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbar">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       data-bs-toggle="dropdown"
                       href="#">

                        Admin

                    </a>

                    <ul class="dropdown-menu">

                        <li>
                            <a class="dropdown-item"
                               href="/admin/dashboard">
                                Dashboard
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="/admin/games">
                                Games
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="/admin/packages">
                                Packages
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="/admin/orders">
                                Orders
                            </a>
                        </li>
                        <li>

<a class="dropdown-item"

href="/admin/logout">

Logout

</a>

</li>

                    </ul>

                </li>

            </ul>

        </div>

    </div>

</nav>

<div class="container mt-4">

    @yield('content')

</div>

<footer>


    <h5>

         EZ Store

    </h5>



    <p class="mb-0">

        Fast • Secure • Trusted Game Top Up

    </p>


</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
