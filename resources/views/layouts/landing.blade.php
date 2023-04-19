<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Department of Tourism | Sorsogon</title>

    <link rel="icon" type="image/png" href="{{ asset('images/IMDINP logo.png') }}">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">

    {{-- Swiper JS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />

    {{-- Animate CSS --}}
    <link rel="stylesheet" href="{{ asset('/css/animate.css') }}">

    <style type="text/css">
        @font-face {
            font-family: BARABARA-final;
            src: url('{{ public_path(' fonts/BARABARA-final.otf') }}');
        }

        @font-face {
            font-family: SARAH SCRIPT Regular;
            src: url('{{ public_path(' fonts/SARAH SCRIPT Regular.ttf') }}');
        }
    </style>

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css" rel="stylesheet">

</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('/images/officialLogo.png') }}" alt="IMDINP logo.png" class="site-logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText"
                aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                <i class='bx bx-menu'></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('landing') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing.events') }}">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('spots') }}">Spots</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing.establishments') }}">Establishments</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarScrollingDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Municipalities
                        </a>
                        <ul class="dropdown-menu animate__animated animate__fadeInDown" aria-labelledby="navbarScrollingDropdown">
                            {{-- <li><a class="dropdown-item" href="#">Action</a></li> --}}
                            <li><a class="dropdown-item" href="{{ route('sorsogon_city') }}">Sorsogon City</a></li>
                            <li><a class="dropdown-item" href="{{ route('donsol') }}">Donsol</a></li>
                            <li><a class="dropdown-item" href="{{ route('pilar') }}">Pilar</a></li>
                            <li><a class="dropdown-item" href="{{ route('castilla') }}">Castilla</a></li>
                            <li><a class="dropdown-item" href="{{ route('gubat') }}">Gubat</a></li>
                            <li><a class="dropdown-item" href="{{ route('prieto_diaz') }}">Prieto Diaz</a></li>
                            <li><a class="dropdown-item" href="{{ route('casiguran') }}">Casiguran</a></li>
                            <li><a class="dropdown-item" href="{{ route('juban') }}">Juban</a></li>
                            <li><a class="dropdown-item" href="{{ route('barcelona') }}">Barcelona</a></li>
                            <li><a class="dropdown-item" href="{{ route('bulusan') }}">Bulusan</a></li>
                            <li><a class="dropdown-item" href="{{ route('sta_magdalena') }}">Sta. Magdalena</a></li>
                            <li><a class="dropdown-item" href="{{ route('matnog') }}">Matnog</a></li>
                            <li><a class="dropdown-item" href="{{ route('bulan') }}">Bulan</a></li>
                            <li><a class="dropdown-item" href="{{ route('irosin') }}">Irosin</a></li>
                            <li><a class="dropdown-item" href="{{ route('magallanes') }}">Magallanes</a></li>
                            {{-- <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li> --}}
                        </ul>
                    </li>
                    <li class="nav-item d-flex">
                        <a class="nav-link portal" href="{{ route('portal') }}">
                            <i class='bx bx-user'></i>
                            TAMS
                        </a>
                    </li>
                </ul>
                <span class="navbar-text">
                    <div class="affiliates-logos">
                        <img src="{{ asset('/images/7k.png') }}" alt="DOT logo.png">
                        <img src="{{ asset('/images/STCA logo.png') }}" alt="DOT logo.png">
                        <img src="{{ asset('/images/SP logo.png') }}" alt="DOT logo.png">
                        <img src="{{ asset('/images/DOT logo.png') }}" alt="DOT logo.png">
                    </div>
                </span>
            </div>
        </div>
    </nav>

    {{-- <nav class="navigation-bar">
        <div class="navigation-container">
            <div class="navigation-logo">
                <img src="{{ asset('/images/officialLogo.png') }}" alt="IMDINP logo.png" class="site-logo">
            </div>
            <ul class="navigation-links">
                <li class="link-item"><a href="{{ route('landing') }}">Home</a></li>
                <li class="link-item"><a href="{{ route('about') }}">About</a></li>
                <li class="link-item"><a href="{{ route('landing.events') }}">Events</a></li>
                <li class="link-item"><a href="{{ route('spots') }}">Spots</a></li>
                <li class="link-item"><a href="{{ route('landing.establishments') }}">Establishments</a></li>
                <li class="link-item"><a href="">Municipalities</a></li>
                <li class="link-item">
                    <a href="{{ route('portal') }}" class="portal">
                        <i class='bx bx-user'></i>
                        TAMS
                    </a>
                </li>
            </ul>
        </div>
        <div class="affiliates-logos">
            <img src="{{ asset('/images/7k.png') }}" alt="DOT logo.png">
            <img src="{{ asset('/images/STCA logo.png') }}" alt="DOT logo.png">
            <img src="{{ asset('/images/SP logo.png') }}" alt="DOT logo.png">
            <img src="{{ asset('/images/DOT logo.png') }}" alt="DOT logo.png">
        </div>
    </nav> --}}

    <main>
        @yield('content')
    </main>

    <div class="promotional-wpr animate__animated animate__fadeInUp">
        <iframe class="promotional-video" src="https://www.youtube.com/embed/2_II3pJ7BDc" title="YouTube video player"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen></iframe>
        <i class='bx bxs-x-circle close'></i>
    </div>

    <footer>
        <div class="footer-wpr">
            <div class="content">
                <div class="row">
                    <div class="col-xl-3">
                        <div class="navigation-logo">
                            <img src="{{ asset('/images/officialLogo.png') }}" alt="IMDINP logo.png" class="site-logo">
                        </div>
                        <h1 class="site-heading">Beautiful</h1>
                        <h1 class="site-heading1">Sorsogon</h1>
                        <p class="hero-p">The land of Kasanggayahan a peaceful progressive, flourishing GOD-loving,
                            gender fair, responsive populace committed to principles of go governance, establishing
                            living in a harmonious environment towards a healthy and improved quality of life of
                            Sorsoganons.</p>
                        <div class="d-flex align-items-center gap-4 mt-4 footer-social-icons">
                            <i class='bx bxl-facebook-square'></i>
                            <i class='bx bxl-youtube'></i>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="row footer-links">
                            <div class="col-xl-3">
                                <h6>Navigation</h6>
                                <div class="row">
                                    <div class="col-xl-12">
                                        <ul>
                                            <li><a href="">Home</a></li>
                                            <li><a href="">About</a></li>
                                            <li><a href="">Events</a></li>
                                            <li><a href="">Spots</a></li>
                                            <li><a href="">Establishments</a></li>
                                            <li><a href="">TAMS</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-5 footer-links-muni">
                                <h6>Municipalities</h6>
                                <div class="d-flex gap-5">
                                    <ul>
                                        <li><a href="{{ route('sorsogon_city') }}">Sorsogon City</a></li>
                                        <li><a href="{{ route('donsol') }}">Donsol</a></li>
                                        <li><a href="{{ route('pilar') }}">Pilar</a></li>
                                        <li><a href="{{ route('castilla') }}">Castilla</a></li>
                                        <li><a href="{{ route('gubat') }}">Gubat</a></li>
                                        <li><a href="{{ route('prieto_diaz') }}">Prieto Diaz</a></li>
                                        <li><a href="{{ route('casiguran') }}">Casiguran</a></li>
                                        <li><a href="{{ route('juban') }}">Juban</a></li>
                                    </ul>
                                    <ul>
                                        <li><a href="{{ route('barcelona') }}">Barcelona</a></li>
                                        <li><a href="{{ route('bulusan') }}">Bulusan</a></li>
                                        <li><a href="{{ route('sta_magdalena') }}">Sta. Magdalena</a></li>
                                        <li><a href="{{ route('matnog') }}">Matnog</a></li>
                                        <li><a href="{{ route('bulan') }}">Bulan</a></li>
                                        <li><a href="{{ route('irosin') }}">Irosin</a></li>
                                        <li><a href="{{ route('magallanes') }}">Magallanes</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-xl-4 footer-links-contact">
                                <h6>Contact Information</h6>
                                <div class="row">
                                    <div class="col-xl-12">
                                        <ul>
                                            <li>
                                                <i class="bx bxs-map"></i>
                                                Sample Address, City
                                            </li>
                                            <li>
                                                <i class="bx bxs-envelope"></i>
                                                sample.email@domain.com
                                            </li>
                                            <li>
                                                <i class="bx bxs-phone"></i>
                                                0900 000 0000
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 d-flex align-items-center justify-content-center footer-links-img">
                        <div>
                            <img src="{{ asset('/images/IMFITP.png') }}" alt="" class="IMFITP">
                            <div class="affiliates-logos">
                                <img src="{{ asset('/images/7k.png') }}" alt="DOT logo.png">
                                <img src="{{ asset('/images/STCA logo.png') }}" alt="DOT logo.png">
                                <img src="{{ asset('/images/SP logo.png') }}" alt="DOT logo.png">
                                <img src="{{ asset('/images/DOT logo.png') }}" alt="DOT logo.png">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-xl-12">
                        <h6 class="copyright">Copyright 2023 <strong>Province of Sorsogon Department of Tourism
                                Office</strong>; All rights reserved.</h6>
                    </div>
                </div>
            </div>
        </div>
    </footer>


    {{-- JQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.js"
        integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
    </script>

    {{-- Swiper JS --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

    {{-- Tippy --}}
    <script src="https://unpkg.com/tippy.js@6"></script>

    {{-- Local JS --}}
    <script type="javascript" src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    <script>
        tippy('.btn-video', {
            content: 'Global content',
            theme: 'myTheme',
            animation: 'myAnimation',
            placement: 'right',
        });

        tippy('.pin', {
            content: 'Global content',
            theme: 'pinTheme',
            animation: 'pinAnimation',
        });
    </script>

    @yield('page-scripts')

</body>

</html>