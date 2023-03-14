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
                <div class="card hotel-card">
                    <div class="card-body">
                        <div>
                            <i class='bx bxs-building-house dash-icon'></i>
                        </div>
                        <div class="form-row">
                            <h3>0</h3>
                            <p>Establishments</p>
                        </div>
                        {{-- <canvas id="myChart"></canvas> --}}
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-2">
            <a href="{{ route('tourists') }}">
                <div class="card hotel-card">
                    <div class="card-body">
                        <div>
                            <i class='bx bxs-group dash-icon'></i>
                        </div>
                        <div class="form-row">
                            <h3>0</h3>
                            <p>Daily Arrivals</p>
                        </div>
                    </div>
                </div>
            </a>
            <a href="{{ route('reports') }}">
                <div class="card hotel-card mt-3">
                    <div class="card-body">
                        <div>
                            <i class='bx bxs-group dash-icon'></i>
                        </div>
                        <div class="form-row">
                            <h3>0</h3>
                            <p>Monthly Arrivals</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3">
            <a href="{{ route('events') }}">
                <div class="card hotel-card">
                    <div class="card-body">
                        <div>
                            <i class='bx bxs-calendar-event dash-icon'></i>
                        </div>
                        <div class="form-row">
                            <h3>0</h3>
                            <p>Events</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3">
            <a href="{{ route('hotspots') }}">
                <div class="card hotel-card">
                    <div class="card-body">
                        <div>
                            <i class='bx bxs-map dash-icon'></i>
                        </div>
                        <div class="form-row">
                            <h3>0</h3>
                            <p>Tourist Spots</p>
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