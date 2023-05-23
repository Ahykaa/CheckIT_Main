<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>BrokCheck System</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap Icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet" type="text/css" />
        <!-- SimpleLightbox plugin CSS-->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
        
        <!-- Fonts -->
        <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Custom styles for this template-->
        <link href="{{ asset('css/styles2.css') }}" rel="stylesheet">
        <link href="{{ asset('css/welcome.css') }}" rel="stylesheet">

        <!-- Styles -->
        <style>
            
        </style>

        <style>
            body {
                font-family: 'Nunito', sans-serif;
            }
        </style>
    </head>
    <body class="antialiased">
        <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="/">BrokCheck System</a>
                <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto my-2 my-lg-0">
                        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>
                    <div class="collapse navbar-collapse" id="navbarResponsive">@if (Route::has('login'))
                    <ul class="navbar-nav ms-auto">
                        @auth
                        <li class="nav-item"><a class="nav-link" a href="{{ url('/') }}">Home</a></li>
                        @else
                        <li class="nav-item"><a class="nav-link" a href="{{ route('login') }}">Log In</a></li>
                            @if (Route::has('register'))
                                <li class="nav-item"><a class="nav-link" a href="{{ route('register') }}">Register</a></li>
                            @endif
                        @endauth
                    </ul>
                    @endif
                    </div>
                        
                        
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Masthead-->
        <header class="masthead">
            <div class="container px-4 px-lg-5 h-100">
                <div class="row gx-4 gx-lg-5 h-100 align-items-center justify-content-center text-center">
                    <div class="col-lg-8 align-self-end">
                        <h1 class="text-white font-weight-bold">BROKCHECK SYSTEM</h1>
                    </div>
                    <div class="col-lg-8 align-self-baseline">
                        <p class="text-white-75 mb-5">Attendance and Fines Management System for Brokenshire College Supreme Student Council (BCSSC)</p>
                    </div>
                </div>
            </div>
        </header>
        </section>
        <!-- About-->
        <section class="page-section bg-gradient-primary" id="about">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h2 class="text-white mt-0">About BrokCheck System!</h2>
                        <hr class="divider divider-light" />
                        <p class="text-white mb-4">Introducing BrokCheck System, a fines management system designed to process of managing and tracking fines for the Brokenshire College Supreme Student Council. BrokeCheck System controls advanced technology and intelligent automation to simplify and enhance fine management of the BCSSC. With its user-friendly interface and features, BrokCheck System enable the user to efficiently handle fine issuance, payment tracking, and reporting. The system automates the generation of fine notices and offers real-time tracking and analytics for effective monitoring and compliance. With BrokCheck, the BSCSS can minimize errors, improve transparency, and ensure timely fine collection, ultimately enhancing operational efficiency and financial compliance. Say goodbye to the complexities of fines management with BrokCheck, your reliable solution for effortless fine tracking.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Contact-->
        <section class="page-section" id="contact">
            <div class="container px-4 px-lg-5">
                <h2 class="text-center mt-0">Brockenshire College Supreme Student Council</h2>
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-lg-3 col-md-6 text-center">
                        <div class="mt-5">
                            <div class="mb-2"><i class="bi bi-facebook fs-1 text-success"></i></div>
                            <h3 class="h4 mb-2">Facebook</h3>
                            <p class="text-muted mb-0">Brokenshire College Supreme Student Council</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 text-center">
                        <div class="mt-5">
                            <div class="mb-2"><i class="bi bi-envelope fs-1 text-success"></i></div>
                            <h3 class="h4 mb-2">Email</h3>
                            <p class="text-muted mb-0">bcsscouncil07@gmail.com</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 text-center">
                        <div class="mt-5">
                            <div class="mb-2"><i class="bi bi-telephone-fill fs-1 text-success"></i></div>
                            <h3 class="h4 mb-2">Telephone</h3>
                            <p class="text-muted mb-0">09*********</p>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>
        <!-- Footer-->
        <footer class="bg-light py-5">
            <div class="container px-4 px-lg-5"><div class="small text-center text-muted">Copyright &copy; 2023 - 3rd Year BSIT</div></div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- SimpleLightbox plugin JS-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    </body>
</html>
