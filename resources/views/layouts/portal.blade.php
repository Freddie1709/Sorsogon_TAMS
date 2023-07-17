<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- <title>TAMS | Sorsogon Tourist Arrival Management System</title> --}}
    <title>@yield('title')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/STCA logo.png') }}">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- FullCalendar -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.0/main.css" />

    {{-- Datatables --}}
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css"
        ref="https://cdn.datatables.net/fixedcolumns/4.0.0/css/fixedColumns.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css">

    {{-- Select2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    {{-- Animate CSS --}}
    <link rel="stylesheet" href="{{ asset('/css/animate.css') }}">

    <style type="text/css">
        @font-face {
            font-family: BARABARA-final;
            src: url('{{ public_path('fonts/BARABARA-final.otf') }}');
        }
    </style>

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    {{-- TinyMCE --}}
    <script src="https://cdn.tiny.cloud/1/0gi9ii1xyute0e1jx10sm5n1v3g8fqz86psea8bldtq24ojk/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>

    <script>
        tinymce.init({
            selector: 'textarea',
            content_style: "body { font-size: 14px; font-family: 'Poppins', sans-serif; }",
            plugins: [
                // 'a11ychecker','advlist','advcode','advtable','autolink','checklist','export',
                // 'lists','link','image','charmap','preview','anchor','searchreplace','visualblocks',
                // 'powerpaste','fullscreen','formatpainter','insertdatetime','media','table','help','wordcount'
                'advlist', 'autolink',
                'lists', 'link', 'image', 'charmap', 'preview', 'anchor', 'searchreplace', 'visualblocks',
                'fullscreen', 'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | casechange blocks | bold italic bullist numlist link | ' +
                'alignleft aligncenter alignright alignjustify | ' +
                'backcolor outdent indent | removeformat | a11ycheck code table help'
        });
    </script>

    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">

</head>
<body>
    
    <nav class="sidebar close" style="background-image: url('{{ asset('/images/IMDINP logo.png') }}')">
        <header>
            <div class="image-text">
                <span class="image">
                    <img src="{{ asset('/images/STCA logo.png') }}" alt="DOT logo.png" class="STCA-logo">
                </span>

                <div class="text logo-text">
                    <span class="name">TAMS</span>
                    <span class="profession">Province of Sorsogon</span>
                </div>
            </div>

            <i class='bx bx-chevron-right toggle'></i>
        </header>

        <div class="menu-bar">
            <div class="menu">

                {{-- <li class="search-box">
                    <i class='bx bx-search icon'></i>
                    <input type="text" placeholder="Search...">
                </li> --}}

                <ul class="menu-links">
                    
                    @if (Auth::user()->hasRole(['superAdmin', 'tourismOfficer']))
                        <li class="nav-link {{ request()->segment(2) == 'overview' ? 'nav-active' : '' }}"
                            data-tippy-content="Overview" data-tippy-arrow="false">
                            <a href="{{ route('overview') }}">
                                <i class='bx bxs-category-alt icon'></i>
                                <span class="text nav-text">Overview</span>
                            </a>
                        </li>

                        <li class="nav-link {{ request()->segment(2) == 'establishments' ? 'nav-active' : '' }}"
                            data-tippy-content="Establishments" data-tippy-arrow="false">
                            <a href="{{ route('establishments.accredited') }}">
                                <i class='bx bxs-building-house icon'></i>
                                <span class="text nav-text">Establishments</span>
                            </a>
                        </li>

                        <li class="nav-link {{ request()->segment(2) == 'tourists' ? 'nav-active' : '' }}"
                            data-tippy-content="Tourists" data-tippy-arrow="false">
                            <a href="{{ route('tourists') }}">
                                <i class='bx bxs-group icon'></i>
                                <span class="text nav-text">Tourists</span>
                            </a>
                        </li>

                        <li class="nav-link {{ request()->segment(2) == 'reports' ? 'nav-active' : '' }}"
                            data-tippy-content="Employees" data-tippy-arrow="false">
                            <a href="{{ route('reports') }}">
                                <i class='bx bxs-report icon'></i>
                                <span class="text nav-text">Reports</span>
                            </a>
                        </li>
                    @endif

                    @if (Auth::user()->hasRole(['hotelOwner', 'manager']))
                        <li class="nav-link {{ request()->segment(2) == 'my-hotel' ? 'nav-active' : '' }}"
                            data-tippy-content="My Hotel" data-tippy-arrow="false">
                            <a href="{{ route('my-hotel') }}">
                                <i class='bx bxs-hotel icon'></i>
                                <span class="text nav-text">Hotels</span>
                            </a>
                        </li>

                        <li class="nav-link {{ request()->segment(2) == 'arrived-tourists' ? 'nav-active' : '' }}"
                            data-tippy-content="Arrived Tourists" data-tippy-arrow="false">
                            <a href="{{ route('arrived-tourists') }}">
                                <i class='bx bxs-plane-land icon'></i>
                                <span class="text nav-text">Arrived Tourists</span>
                            </a>
                        </li>

                        <li class="nav-link {{ request()->segment(2) == 'events' ? 'nav-active' : '' }}"
                            data-tippy-content="Employees" data-tippy-arrow="false">
                            <a href="{{ route('hotel.events') }}">
                                <i class='bx bxs-calendar-event icon'></i>
                                <span class="text nav-text">Events</span>
                            </a>
                        </li>

                        <li class="nav-link {{ request()->segment(2) == 'owner-reports' ? 'nav-active' : '' }}"
                            data-tippy-content="Employees" data-tippy-arrow="false">
                            <a href="{{ route('owner.reports') }}">
                                <i class='bx bxs-report icon'></i>
                                <span class="text nav-text">Reports</span>
                            </a>
                        </li>
                    @endif

                    @if (Auth::user()->hasRole(['hotelOwner']))
                        <li class="nav-link {{ request()->segment(2) == 'arrived-tourists' ? 'nav-active' : '' }}"
                            data-tippy-content="Arrived Tourists" data-tippy-arrow="false">
                            <a href="{{ route('managers') }}">
                                <i class='bx bxs-user-pin icon'></i>
                                <span class="text nav-text">Managers</span>
                            </a>
                        </li>
                    @endif

                    <div class="sidebar-card">

                        @if (Auth::user()->hasRole('superAdmin'))
                            <li class="nav-link {{ request()->segment(2) == 'officers' ? 'nav-active' : '' }}"
                                data-tippy-content="Tourism Officers" data-tippy-arrow="false">
                                <a href="{{ route('officers') }}">
                                    <i class='bx bxs-user-circle icon'></i>
                                    <span class="text nav-text">Tourism Officers</span>
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->hasRole(['superAdmin', 'tourismOfficer']))
                            <li class="nav-link {{ request()->segment(2) == 'events' ? 'nav-active' : '' }}"
                                data-tippy-content="Employees" data-tippy-arrow="false">
                                <a href="{{ route('events') }}">
                                    <i class='bx bxs-calendar-event icon'></i>
                                    <span class="text nav-text">Events</span>
                                </a>
                            </li>

                            <li class="nav-link {{ request()->segment(2) == 'hotspots' ? 'nav-active' : '' }}"
                                data-tippy-content="Employees" data-tippy-arrow="false">
                                <a href="{{ route('hotspots') }}">
                                    <i class='bx bxs-map icon' ></i>
                                    <span class="text nav-text">Tourist Spot</span>
                                </a>
                            </li>
                        @endif

                    </div>

                </ul>
            </div>

            <div class="bottom-content">
                
            </div>
        </div>

    </nav>

    <section class="home">
        <nav>
            <div class="nav">
                <div class="container">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            {{-- <div class="search-wrapper ms-4">
                                <span class="search-input"  data-bs-toggle="modal" data-bs-target="#exampleModal">Search by NPI</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                                    stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" class="feather feather-search" viewBox="0 0 24 24">
                                    <defs></defs>
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="M21 21l-4.35-4.35"></path>
                                </svg>
                            </div> --}}
                            @yield('page-title')
                        </div>
                        <div class="time-date">
                            <div class="date-wpr">
                                <span class="date-span">
                                    <i class='bx bxs-calendar' ></i>
                                    <span id="day" class="now_day">,</span>
                                    <span id="date" class="now_date"></span>
                                </span>
                                
                            </div>
                            <div class="time-wpr">
                                <span class="time-span">
                                    <i class='bx bxs-time-five'></i>
                                    <span id="MyClockDisplay" class="now_time" onload="showTime()"></span>
                                    <span id="zone">GMT+8</span>
                                </span>
                            </div>
                        </div>
                        <div class="icon-section">
                            <i class='bx bx-bell'></i>
                            <i class='bx bx-calendar-event' id="event-btn"></i>
                            <div class="user-drp-wrp">
                                <div class="d-flex">
                                    {{-- <i class='bx bx-user icon' id="profile-pic"></i> --}}
                                    <div id="profile-pic">
                                        {{ Auth::user()->name[0] }}
                                    </div>
                                </div>
                                <i class='bx bx-chevron-down icon' id="trigger-drop"></i>
                            </div>
                        </div>

                        <div class="dropdown-card animate__animated animate__fadeInDown">
                            <li class="">
                                <span class="text nav-text">
                                    <span class="user-name">{{ Auth::user()->name }}</span>
                                    <br>
                                    <span class="user-position">
                                        @if (Auth::user()->hasRole('hotelOwner'))
                                            Hotel Owner
                                        @elseif(Auth::user()->hasRole('tourismOfficer'))
                                            Tourism Officer
                                        @else
                                            Administrator
                                        @endif
                                    </span>
                                </span>
                            </li>

                            <li class="more_options t_link"
                                data-tippy-content="More Options" data-tippy-arrow="false">
                                <a>
                                    <i class='bx bxs-cog icon'></i>
                                    <span class="text nav-text">Setting</span>

                                </a>
                            </li>

                            <li class="t_link" data-tippy-content="Logout" data-tippy-arrow="false">
                                <a href="{{ route('logout') }}">
                                    <i class='bx bxs-log-out icon'></i>
                                    <span class="text nav-text">Logout</span>
                                </a>
                            </li>
                        </div>

                        {{-- <div class="affiliates-logos">
                            <img src="{{ asset('/images/SP logo.png') }}" alt="DOT logo.png">
                            <img src="{{ asset('/images/DOT logo.png') }}" alt="DOT logo.png">
                        </div> --}}
                    </div>
                </div>
            </div>
        </nav>

        <main>
            <div class="container">
                @yield('main-content')
            </div>
        </main>
        <div class="right-sidebar">

            @php
                use App\Models\Event;

                $sidebar_event = Event::first();
                $sidebar_events = Event::all();
            @endphp
            @if ($sidebar_event)
                <div class="event-cover" style="background-image: linear-gradient(180deg, rgba(2,0,36,0) 100%, rgba(255, 255, 255,1) 100%), url('{{ asset('images/uploads/events/'. $sidebar_event->cover_photo) }}')"></div>
            @endif
            <div class="card-content-header d-flex justify-content-between align-items-center">
                <div class="event-header">
                    <i class='bx bxs-calendar-event'></i>
                    <h5>Events</h5>
                </div>
                <div class="d-flex">
                    <button data-tippy-content="Add new event" data-tippy-arrow="false"
                        type="button" class="btn-table btn-cls" id="hide-event-btn">
                        <i class='bx bx-x'></i>
                    </button>
                </div>
            </div>
            <div class="event-content">
                @if ($sidebar_event)
                    <div class="row event-now">
                        <span class="event-date">
                            <i class='bx bxs-calendar'></i>
                            <span id="date">Happening Now</span>
                        </span>
                        <h3 class="">{{ $sidebar_event->event_name }}</h3>
                        <span class="event-date">
                            <i class='bx bxs-map'></i>
                            <span id="date">{{ $sidebar_event->municipality }}</span>
                        </span>
                    </div>
                @else
                    <div class="row no-event-now">
                        <span class="event-date">
                            <i class='bx bxs-calendar'></i>
                            <span id="date">Happening Now</span>
                        </span>
                        <h3 class="">No event scheduled today</h3>
                        <span class="event-date">
                            <i class='bx bxs-map'></i>
                            <span id="date">Mar. 6 2023</span>
                        </span>
                    </div>
                @endif
                <div class="row">
                    <div id="calendar"></div>
                </div>
                <div class="d-flex align-items-center justify-content-between" style="margin-top: 40px;">
                    <div class="upcoming-events d-flex align-items-center">
                        <i class='bx bxs-calendar-event' ></i>
                        <h4>Upcoming Events</h4>
                    </div>
                    <div class="d-flex">
                        <button data-tippy-content="Add new event" data-tippy-arrow="false"
                            type="submit" class="btn-table">
                            <i class='bx bx-calendar-plus'></i>
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="event-wpr">
                        @foreach ($sidebar_events as $s_event)
                            <div class="event">
                                <div class="s_cover_photo" style="background-image: linear-gradient(90deg, rgba(2,0,36,0) 100%, rgba(255, 255, 255,1) 100%), url('{{ asset('images/uploads/events/'. $s_event->cover_photo) }}')"></div>
                                <div class="s_event-content">
                                    <h5>{{ $s_event->event_name }}</h5>
                                    <p>{{ $s_event->municipality }}</p>
                                    <span class="event-date">
                                        <i class='bx bxs-calendar' ></i>
                                        <span id="date">{{ $s_event->start_date }}</span>
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Vue.js --}}
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
    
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

    <script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>

    {{-- Tippy --}}
    <script src="https://unpkg.com/tippy.js@6"></script>

    {{-- Datatables Js --}}
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js">
    </script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js">
    </script>
    <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/fixedcolumns/4.0.0/js/dataTables.fixedColumns.min.js"></script>
    <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap5.min.js"></script>
    <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>

    {{-- FullCalendar --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.0/main.js"></script>

    {{-- Chart.js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.8.0/chart.min.js"
        integrity="sha512-sW/w8s4RWTdFFSduOTGtk4isV1+190E/GghVffMA9XczdJ2MDzSzLEubKAs5h0wzgSJOQTRYyaz73L3d6RtJSg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    {{-- Select2 --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- Local JS --}}
    <script type="javascript" src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    <script>
        $(document).ready(function(){
            //Sidebar
            const body = document.querySelector('body'),
                sidebar = body.querySelector('nav'),
                toggle = body.querySelector(".toggle"),
                searchBtn = body.querySelector(".search-box"),
                modeSwitch = body.querySelector(".toggle-switch"),
                modeText = body.querySelector(".mode-text");


            toggle.addEventListener("click", () => {
                sidebar.classList.toggle("close");
            });

            searchBtn.addEventListener("click", () => {
                sidebar.classList.remove("close");
            });

        })
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'title',
                center: '',
                right: 'prev,next'
            },
            timeFormat: 'H(:mm)',
            events: [
            {
                title: 'Juana Dela Cruz',
                start: '2023-02-10T00:00:00',
                textColor: '#fff',
                backgroundColor: '#FF6B00',
                end: '2023-02-10T24:00:00',
            },
            {
                title: 'Pedro Santiago',
                start: '2023-02-03T00:00:00',
                textColor: '#fff',
                backgroundColor: '#458ac3',
                end: '2023-02-04T24:00:00',
            }
            ]
        });

        calendar.render();

        // DataTable

        $('.page-table').DataTable({
            scrollX: true,
            deferRender: true,
            pagingType: 'full_numbers',
            "oLanguage": {
                "oPaginate": {
                    "sNext": '<i class="bx bx-chevron-right pagination-icon"></i>',
                    "sPrevious": '<i class="bx bx-chevron-left pagination-icon"></i>',
                    "sFirst": '<i class="bx bx-chevrons-left pagination-icon"></i>',
                    "sLast": '<i class="bx bx-chevrons-right pagination-icon"></i>'
                }
            }
        });

        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e){
            $($.fn.dataTable.tables(true)).DataTable()
                .columns.adjust()
                .responsive.recalc();
        }); 

        $('#event-btn').on('click', function(){
            $('.right-sidebar').css('right', '0%');
        });

        $('#hide-event-btn').on('click', function(){
            $('.right-sidebar').css('right', '-25%');
        });

        $('.user-drp-wrp').on('click', function () {
            // $('.dropdown-card').css('display', 'block');

            var $user_drp = $('.dropdown-card');

            if ($user_drp.is(':visible')) {
                // Slide away
                $user_drp.css('display', 'none');
                // $logo.show();
            } else {
                // Slide in
                $user_drp.css('display', 'block');
            }
        });

        // var calendarInit = false;

        // $('#myTab a').on('shown.bs.tab', function (e) {
        //     if($(e.target).attr('href') == '#leave' && !calendarInit) {
        //         calendar.render();
        //     }
        // });

        var dateNow = moment().format('MMM DD, YYYY');
        var day = moment().day();

        if (day === 1) {
            var output = "Mon";
        } else if (day === 2) {
            var output = "Tue";
        } else if (day === 3) {
            var output = "Wed";
        } else if (day === 4) {
            var output = "Thu";
        } else if (day === 5) {
            var output = "Fri";
        } else if (day === 6) {
            var output = "Sat";
        } else  {
            var output = "Sun";
        }

        $('.now_date').html(dateNow);
        $('.now_day').html(output);

        function showTime(){
            var date = new Date();
            var h = date.getHours(); // 0 - 23
            var m = date.getMinutes(); // 0 - 59
            var session = "AM";
            
            if(h == 0){
                h = 12;
            }
            
            if(h > 12){
                h = h - 12;
                session = "PM";
            }
            
            h = (h < 10) ? "0" + h : h;
            m = (m < 10) ? "0" + m : m;
            
            var time = h + ":" + m  + " " + session;
            document.getElementById("MyClockDisplay").innerText = time;
            document.getElementById("MyClockDisplay").textContent = time;
            
            setTimeout(showTime, 1000);
            
        }

        showTime();

    });
    </script>

    @yield('page-scripts')

</body>
</html>