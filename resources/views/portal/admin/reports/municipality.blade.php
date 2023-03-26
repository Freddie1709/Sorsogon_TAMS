@extends('layouts.portal')

@section('title', 'Tourists - TAMS')
    
@section('main-content')
    @section('page-title')
        <div class="page-title d-flex align-items-center">
            <i class='bx bxs-report icon'></i>
            <h5>Reports</h5>
        </div>
    @endsection
    
    <div class="row">
        <div class="col-xl-9">
            <div class="card table-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between reports-header">
                        <div class="d-flex align-items-center">
                            <i class="bx bxs-group"></i>
                            <div>
                                <h3 id="countByYear">{{ $countByYear }}</h3>
                                <p>Total Tourist</p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <h3 id="txt_month"></h3>
                            <h3 class="ms-2" id="txt_year">{{ $yearNow }}</h3>
                        </div>
                    </div>
                    <canvas id="myChart" class="ownerChart" class="mt-3"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="filter-container">
                {{-- <div class="form-row row">
                    <div class="col-xl-12">
                        <label for="">hotel</label>
                        <select name="hotel" id="hotel" class="form-select form-control" id="">
                            <option value=""></option>
                            @foreach ($hotels as $hotel)
                                <option value="{{ $hotel->id }}">{{ $hotel->hotel_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div> --}}
                <div class="form-row row">
                    <div class="col-xl-12">
                        <label for="">Year</label>
                        <select name="year" id="year" class="form-select form-control" id="">
                            @foreach ($years as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-row row">
                    <div class="col-xl-12">
                        <label for="">Month</label>
                        <select name="month" id="month" class="form-select form-control" id="">
                            <option value=""></option>
                            <option value="January">January</option>
                            <option value="February">February</option>
                            <option value="March">March</option>
                            <option value="April">April</option>
                            <option value="May">May</option>
                            <option value="June">June</option>
                            <option value="July">July</option>
                            <option value="August">August</option>
                            <option value="September">September</option>
                            <option value="October">October</option>
                            <option value="November">November</option>
                            <option value="December">December</option>
                        </select>
                    </div>
                </div>
                <div class="form-row row">
                    <div class="col-xl-12">
                        <label for="">Municipalities</label>
                        <select name="municipality" id="municipality" class="form-select form-control" id="">
                            <option value=""></option>
                            @foreach ($municipalities as $municipality)
                                <option value="{{ $municipality }}">{{ $municipality }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-row row">
                    <div class="col-xl-12">
                        <button type="button" class="btn btn-form" id="btn_generate">
                            <i class='bx bx-filter btn-icon'></i>
                            Filter
                        </button>
                    </div>
                </div>
                @if (Auth::user()->hasRole('superAdmin'))
                    <div class="form-row">
                        <button type="submit" class="btn btn-print">
                            <i class='bx bx-printer btn-icon'></i>
                            DOT Report
                        </button>
                    </div>
                @endif
                {{-- <div class="form-row">
                    <a href="{{ route('municipality.reports') }}" type="button" class="btn btn-print">
                        <i class='bx bxs-report btn-icon'></i>
                        Municipalities
                    </a>
                </div> --}}
                <div class="form-row">
                    <div class="dropdown">
                        <a class="btn dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class='bx bxs-chart'></i>
                            Data Presentation
                        </a>
                      
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            <li>
                                <a class="dropdown-item" href="{{ route('owner.reports') }}">
                                    {{-- <i class='bx bxs-calendar'></i> --}}
                                    Reports
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('owner.reports.region') }}">
                                    {{-- <i class='bx bxs-map'></i> --}}
                                    By Region
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('owner.reports.type') }}">
                                    {{-- <i class='bx bxs-group'></i> --}}
                                    By Type
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('owner.reports.age') }}">
                                    {{-- <i class='bx bxs-group'></i> --}}
                                    By Age
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('page-scripts')

    <script>
        const ctx = document.getElementById('myChart').getContext('2d');

        var data = JSON.parse(`<?php echo $touristData['chart_data']; ?>`);

        const myChart = new Chart(ctx, {
            type: 'line',
             data: {
                labels: data.label,
                datasets: [{
                    label: 'Tourists',
                    data: data.data,
                    backgroundColor: [
                        '#012d6b'
                    ],
                    borderColor: [
                        '#012d6b'
                    ],
                    borderWidth: 2,
                    tension: 0.4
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

    <script>

        $(document).ready(function(){

            $('#btn_generate').on('click', function(){
                
                var year = $('#year').val();
                var month = $('#month').val();
                var municipality = $('#municipality').val();


                $.ajax({

                    type: "GET",
                    url: "/tams/reports/municipality/filter",
                    data: {
                        'year':year,
                        'month':month,
                        'municipality':municipality,
                    },
                    dataType: 'json',
                    success: function (response){
                        console.log(response.data);

                        $('.ownerChart').css('display', 'block');

                        myChart.data.labels = response.data.label;
                        myChart.data.datasets[0].data = response.data.data;
                        myChart.update();

                        $('#countByYear').html(response.countByYear);
                        $('#txt_month').html(response.month);
                        $('#txt_year').html(response.year);

                    },
                    error: function(error){
                        console.log(error);
                    }

                });

            });

        });

    </script>

    @endsection

@endsection