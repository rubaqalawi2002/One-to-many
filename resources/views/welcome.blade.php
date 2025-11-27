   <!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>App</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #272C49;
            color: white;
        }

        .hero {
            text-align: center;
            padding: 100px 20px;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: bold;
        }

        .hero p {
            font-size: 18px;
            color: #d3d3d3;
            margin-top: 10px;
        }

        .card-box {
            background: #32395F;
            border-radius: 12px;
            padding: 25px;
            color: white;
            transition: 0.3s;
        }

        .card-box:hover {
            transform: translateY(-5px);
            background: #3a4270;
        }

        .icon-big {
            font-size: 45px;
            margin-bottom: 15px;

        }
    </style>
</head>

<body>





<!-- HERO SECTION -->
<section class="hero ">
    <h1>Welcome to My App</h1>
    <p>Simple, Fast, and Secure Authentication System built with Laravel.</p>

    @guest
        <div class="mt-4">
            <a href="{{ route('login.show') }}"class="btn btn-outline-light btn-sm me-2">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
            <a href="{{ route('register.show') }}" class="btn btn-outline-light btn-sm me-2">
                <i class="bi bi-person-plus"></i> Register
            </a>
        </div>
    @endguest
</section>


<!-- FEATURES SECTION -->
<div class="container mt-5">

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card-box text-center">
                <i class="bi bi-shield-lock icon-big"></i>
                <h4>Secure Login</h4>
                <p>Advanced Laravel authentication with full security and protection.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box text-center">
                <i class="bi bi-speedometer2 icon-big"></i>
                <h4>Fast Performance</h4>
                <p>Clean and optimized code for the best user experience.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box text-center">
                <i class="bi bi-people icon-big"></i>
                <h4>User Friendly</h4>
                <p>Simple UI that makes the experience smooth and enjoyable.</p>
            </div>
        </div>

    </div>

</div>

</body>
</html>

