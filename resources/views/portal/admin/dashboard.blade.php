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
            <a href="{{ route('establishments') }}" class="dash-link">
                <div class="card hotel-card dash-card">
                    <div class="card-body">
                        <div>
                            <i class='bx bxs-building-house dash-icon'></i>
                        </div>
                        <div class="form-row">
                            <h3>{{ $countEstablishments }}</h3>
                            <p>Establishments</p>
                        </div>
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-2">
            <a href="{{ route('tourists') }}" class="dash-link">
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
            <a href="{{ route('reports') }}" class="dash-link">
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
            <a href="{{ route('events') }}" class="dash-link">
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
            <a href="{{ route('hotspots') }}" class="dash-link">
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
                labels: ["Accredited", "Non-Accredited"],
                datasets: [{
                    label: "Establishments",
                    backgroundColor: ["#d4415a", "#012d6b"],
                    data: [2478,5267]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
    </script>

    @endsection

@endsection