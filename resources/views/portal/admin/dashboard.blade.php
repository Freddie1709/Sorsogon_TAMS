@extends('layouts.portal')

@section('title', 'Overview - TAMS')

@section('main-content')

    @section('page-title')
    <div class="page-title d-flex align-items-center">
        <i class='bx bxs-category-alt icon'></i>
        <h5>Overview</h5>
    </div>
    @endsection

    <div class="row">
        <div class="col-xl-4">
            <a href="{{ route('establishments') }}">
                <div class="card hotel-card dash-card">
                    <div class="card-body">
                        <div>
                            <i class='bx bxs-building-house dash-icon'></i>
                        </div>
                        <div class="form-row">
                            <h3>{{ $countEstablishments }}</h3>
                            <p>Establishments</p>
                        </div>
                        {{-- <canvas id="myChart"></canvas> --}}
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-2">
            <a href="{{ route('tourists') }}">
                <div class="card hotel-card dash-card arrival">
                    <div class="card-body">
                        <div>
                            <i class='bx bxs-group dash-icon'></i>
                        </div>
                        <div class="form-row">
                            <h3>{{ $countDaily }}</h3>
                            <p>Daily Arrivals</p>
                        </div>
                    </div>
                </div>
            </a>
            <a href="{{ route('reports') }}">
                <div class="card hotel-card dash-card arrival mt-3">
                    <div class="card-body">
                        <div>
                            <i class='bx bxs-group dash-icon'></i>
                        </div>
                        <div class="form-row">
                            <h3>{{ $countMonthly }}</h3>
                            <p>Monthly Arrivals</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3">
            <a href="{{ route('events') }}">
                <div class="card hotel-card dash-card dash-event">
                    <div class="card-body">
                        <div class="cover" style="background-image: linear-gradient(180deg, rgba(2,0,36,0) 30%, rgba(255, 255, 255,1) 100%), url('{{ asset('images/events.jpg') }}')"></div>
                        <i class='bx bxs-calendar-event dash-icon'></i>
                        <div class="content">
                            <h3>{{ $countEvents }}</h3>
                            <p>Total Events</p>
                        </div>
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
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3">
            <a href="{{ route('hotspots') }}">
                <div class="card hotel-card dash-card dash-event">
                    <div class="card-body">
                        <div class="cover" style="background-image: linear-gradient(180deg, rgba(2,0,36,0) 30%, rgba(255, 255, 255,1) 100%), url('{{ asset('images/hotspot.webp') }}')"></div>
                        <i class='bx bxs-map dash-icon'></i>
                        <div class="content">
                            <h3>{{ $countHotpots }}</h3>
                            <p>Total Tourist Spots</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    @section('page-scripts')

    <script>
        const ctx = document.getElementById('myChart').getContext('2d');

        const myChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ["Africa", "Asia", "Europe", "Latin America", "North America"],
                datasets: [{
                    label: "Population (millions)",
                    backgroundColor: ["#3e95cd", "#8e5ea2","#3cba9f","#e8c3b9","#c45850"],
                    data: [2478,5267,734,784,433]
                }]
            },
            options: {
                title: {
                    display: true,
                    text: 'Predicted world population (millions) in 2050'
                },
                legend: {
                    position: 'bottom'
                }
            }
        });
        
    </script>

    @endsection

@endsection