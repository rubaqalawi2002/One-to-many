<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">
    <title>dashboard</title>
</head>



<style>
    .btnn {
        background-color: #13173C;
        color: white;
        border-radius: 8px;
        padding: 10px 10px;
        font-size: 13px;

        text-decoration: none;
        color: inherit;
    }
</style>

<body>
    <div class="container-fluid" style="background-color:#272C49;">
        <div class="row">
            <div class="col-12 col-md-2" style="background-color: #13173C; color:white; min-height: 100vh;">
                <!-- شعار -->
                <div class="mt-2 ms-2 d-flex align-items-center "
                    style="color: #7C6FFB; font-size: 22px; width: 200px;">
                    <i class="bi bi-shield-fill" style="color: #7C6FFB;"></i>
                    <span class="ms-3">My App</span>
                    {{-- <i class="bi bi-globe" style="color: #7C6FFB;"></i> --}}
                </div>

                <!-- Dashboard -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:18px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-house-door"></i></div>
                    <div class="col-10 col-md-8">Dashboard</div>
                </div>

                <!-- Analytics -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:13px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-record"></i></div>
                    <div class="col-10 col-md-8">
                        <a href="{{ route('teachers.index') }}" style="text-decoration: none; color:white;">teachers</a>
                    </div>
                </div>

                <!-- Commerce / Calendar -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:13px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-record"></i></div>
                    <div class="col-10 col-md-8">
                        Commerce
                        {{-- <a href="{{ route('Invoice') }}" style="text-decoration: none; color:white;"> Calendar</a> --}}
                    </div>
                </div>

                <!-- APPS Title -->
                <div class="ms-3 mt-4" style="color: white; font-weight:600;font-size:16px;">APPS</div>

                <!-- Users -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-chat-square-text"></i></div>
                    <div class="col-10 col-md-8">
                        <a href="{{ route('students.index') }}" style="text-decoration: none; color:white;">students</a>
                    </div>
                </div>

                <!-- Chart -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-chat-left"></i></div>
                    <div class="col-10 col-md-8">
                        <a href="" style="text-decoration: none; color:white;">Chart</a>
                    </div>
                </div>

                <!-- Reports -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-envelope"></i></div>
                    <div class="col-10 col-md-8">
                        <a href="" style="text-decoration: none; color:white;">Reports</a>
                    </div>
                </div>

                <!-- Management -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-calendar2-minus"></i></div>
                    <div class="col-10 col-md-8">
                        <a href="" style="text-decoration: none; color:white;">Management</a>
                    </div>
                </div>

                <!-- UI ELEMENTS Title -->
                <div class="ms-3 mt-4" style="color: white; font-weight:600;font-size:15px;">UI ELEMENTS</div>

                <!-- Calendar -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-columns-gap"></i></div>
                    <div class="col-8 col-md-8">
                        <a href="" style="text-decoration: none; color:white;">Calendar</a>
                    </div>
                    <div class="col-2 d-none d-md-block"><i class="bi bi-chevron-right" style="font-size:10px;"></i>
                    </div>
                </div>

                <!-- Color -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-paint-bucket"></i></div>
                    <div class="col-10 col-md-8">Color</div>
                </div>

                <!-- Card -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-credit-card"></i></div>
                    <div class="col-8 col-md-8">Card</div>
                    <div class="col-2 d-none d-md-block"><i class="bi bi-chevron-right" style="font-size:10px;"></i>
                    </div>
                </div>

                <!-- Table -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-table"></i></div>
                    <div class="col-10 col-md-8">Table</div>
                </div>

                <!-- Components -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-bag-plus"></i></div>
                    <div class="col-8 col-md-8">Components</div>
                    <div class="col-2 d-none d-md-block"><i class="bi bi-chevron-right" style="font-size:10px;"></i>
                    </div>
                </div>

                <!-- FORMS Title -->
                <div class="ms-3 mt-4" style="color: white; font-weight:600;font-size:16px;">FORMS</div>

                <!-- Form Elements -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-textarea-resize"></i></div>
                    <div class="col-8 col-md-8">Form Elements</div>
                    <div class="col-2 d-none d-md-block"><i class="bi bi-chevron-right" style="font-size:10px;"></i>
                    </div>
                </div>

                <!-- Form layout -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-wallet"></i></div>
                    <div class="col-10 col-md-8">Form layout</div>
                </div>

                <!-- Form Wizard -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-translate"></i></div>
                    <div class="col-10 col-md-8">Form Wizard</div>
                </div>

                <!-- Settings -->
                <div class="row align-items-center mt-3 ms-1" style="color: white; font-size:14px; font-weight:500;">
                    <div class="col-2 col-md-1"><i class="bi bi-gear-fill"></i></div>
                    <div class="col-10 col-md-8">
                        <a href="" style="text-decoration: none; color:white;">Settings</a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-10 mt-2" style="color:white;">

                <nav class="navbar navbar-expand-lg navbar-light" style="background-color:#13173C;">
                    <div class="container-fluid">

                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="#" style="color: white;">
                                        <i class="bi bi-bag-check"></i></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page" href="#"
                                        style="color: white;"><i class="bi bi-chat-left-text"></i></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#" style="color: white;"><i
                                            class="bi bi-envelope"></i></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#" style="color: white;"><i
                                            class="bi bi-calendar2-check"></i></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#" style="color: white;">
                                        <i class="bi bi-speedometer"></i></a>
                                </li>
                            </ul>
                            <ul class="navbar-nav ms-auto d-flex align-items-center">
                                <!-- علم + نص اللغة -->
                                <li class="nav-item me-3">
                                    <a class="nav-link d-flex align-items-center" href="#"
                                        style="color: white;">
                                        <img src="https://flagcdn.com/us.svg" alt="USA Flag" width="25"
                                            height="18" style="border-radius: 3px; margin-right: 5px;">
                                        English
                                    </a>
                                </li>

                                <!-- أيقونة الجرس مع رقم الإشعار -->
                                <li class="nav-item position-relative me-3">
                                    <a class="nav-link" href="#" style="color: white; position: relative;">
                                        <i class="bi bi-bell" style="font-size: 20px;"></i>
                                        <span class="badge rounded-pill"
                                            style="
          background-color: #1A237E;
          co\lor: white;
          font-size: 10px;
          position: absolute;
          top: 0;
          right: 0;
          transform: translate(40%, -40%);">
                                            3
                                        </span>
                                    </a>
                                </li>

                                <!-- أيقونة البحث -->
                                <li class="nav-item me-3">
                                    <a class="nav-link" href="#" style="color: white;">
                                        <i class="bi bi-search"></i>
                                    </a>
                                </li>

                                <!-- اسم المستخدم وحالته -->
                                <li class="nav-item d-flex flex-column me-2"
                                    style="color: white; font-size: 16px; line-height: 1.2;">
                                    <h1 style="font-size:15px; font-weight:700"> {{ auth()->user()->name??'' }}</h1>


                                    <span style="font-size: 14px;">available</span>
                                </li>

                                <!-- صورة المستخدم -->
                                <li class="nav-item">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="btnn">Logout</button>
                                    </form>

                                </li>


                            </ul>

                        </div>
                    </div>
                </nav>
                <div class="container-fluid">
                    @yield('content')
                </div>

            </div>


        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    @yield('script')

</body>

</html>
