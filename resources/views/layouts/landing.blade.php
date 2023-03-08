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

    <style type="text/css">
        @font-face {
            font-family: BARABARA-final;
            src: url('{{ public_path('fonts/BARABARA-final.otf') }}');
        }
    </style>

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css" rel="stylesheet">

</head>

<body>

    <nav class="navigation-bar">
        <div class="navigation-container">
            <div class="navigation-logo">
                <img src="{{ asset('/images/IMDINP logo.png') }}" alt="IMDINP logo.png" class="site-logo">
            </div>
            {{-- <div class="ms-3">
                <h5 class="navigation-heading">Sorsogon Provincial Tourism</h5>
                <h5 class="navigation-subheading">Culture and Arts Office</h5>
            </div> --}}
            <ul class="navigation-links">
                <li class="link-item"><a href="">Home</a></li>
                <li class="link-item"><a href="">Establishments</a></li>
                <li class="link-item"><a href="">About</a></li>
                <li class="link-item"><a href="">Events</a></li>
                <li class="link-item">
                    <a href="{{ route('portal') }}" class="portal">
                        <i class='bx bx-user'></i>
                        Portal
                    </a>
                </li>
            </ul>
            {{-- <button class="btn-portal">
                <i class='bx bx-user'></i>
                Portal
            </button> --}}
        </div>
        <div class="affiliates-logos">
            <img src="{{ asset('/images/STCA logo.png') }}" alt="DOT logo.png">
            <img src="{{ asset('/images/SP logo.png') }}" alt="DOT logo.png">
            <img src="{{ asset('/images/DOT logo.png') }}" alt="DOT logo.png">
        </div>
    </nav>

    <div class="hero-banner">
        <div class="row">
            <div class="col-xl-7 left-pane">
                <h1 class="site-subheading">Welcome to Sorsogon</h1>
                <h1 class="site-heading">The Land of Kasanggayahan</h1>
                <p class="hero-p">A toe of land with a striking volcanic topography and some little-known beaches, lakes, hot springs and waterfalls. The province is best known to tourists for the chance to snorkel with whale sharks off the coast near Donsol, but it’s also a great area for activities such as hiking and caving.</p>
                <div class="hero-buttons">
                    <button class="btn-hero">
                        Learn More
                        <i class='bx bx-right-arrow-alt'></i>
                    </button>
                    <button class="btn-video" data-tippy-content="Play promotional video" data-tippy-arrow="false">
                        <i class='bx bx-play-circle'></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    @yield('content')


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
    </script>

</body>

</html>