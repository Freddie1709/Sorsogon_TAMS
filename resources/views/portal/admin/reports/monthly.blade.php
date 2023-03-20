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
                    <div class="d-flex justify-content-between reports-header mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bx bxs-group"></i>
                            <div>
                                <h3 id="countByYear">{{ $count }}</h3>
                                <p>Total Tourist</p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <h3 id="txt_month">{{ $monthNow }}</h3>
                            <h3 class="ms-2" id="txt_year">{{ $yearNow }}</h3>
                        </div>
                    </div>
                    <table class="table page-table" style="width: 100%">
                        <thead>
                            <th>Country</th>
                            <th>No. of arrivals</th>
                        </thead>
                        <tbody>
                            @foreach ($touristData as $data)
                                <tr>
                                    <td>{{ $data->regions }}</td>
                                    <td>{{ $data->count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="filter-container">
                {{-- <div class="form-row row">
                    <div class="col-xl-12">
                        <label for="">Year</label>
                        <select name="year" id="year" class="form-select form-control" id="">
                            <option value=""></option>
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
                        <button type="button" class="btn btn-form" id="btn_generate">
                            <i class='bx bx-filter btn-icon'></i>
                            Filter
                        </button>
                    </div>
                </div> --}}
                {{-- <div class="form-row">
                    <button type="submit" class="btn btn-print">
                        <i class='bx bx-printer btn-icon'></i>
                        DOT Report
                    </button>
                </div> --}}
                <div class="form-row">
                    <button type="submit" class="btn btn-print">
                        <i class='bx bx-printer btn-icon'></i>
                        Print
                    </button>
                </div>
                <div class="form-row">
                    <a href="{{ route('monthly.region') }}" type="button" class="btn btn-print">
                        <i class='bx bx-printer btn-icon'></i>
                        By Region
                    </a>
                </div>
                <div class="form-row">
                    <div class="dropdown">
                        <a class="btn dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class='bx bxs-chart'></i>
                            Data Presentation
                        </a>
                      
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            <li>
                                <a class="dropdown-item" href="{{ route('reports') }}">
                                    {{-- <i class='bx bxs-calendar'></i> --}}
                                    Reports
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('region') }}">
                                    {{-- <i class='bx bxs-map'></i> --}}
                                    By Region
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('type') }}">
                                    {{-- <i class='bx bxs-group'></i> --}}
                                    By Type
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('age') }}">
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

    {{-- <script>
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


                $.ajax({

                    type: "GET",
                    url: "/reports/filter",
                    data: {
                        'year':year,
                        'month':month
                    },
                    dataType: 'json',
                    success: function (response){
                        console.log(response.data);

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

    </script> --}}

    @endsection

@endsection