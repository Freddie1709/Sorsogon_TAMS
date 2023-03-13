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
                                <h3>{{ $countByYear }}</h3>
                                <p>Total Tourist</p>
                            </div>
                        </div>
                        <h3>{{ $yearNow }}</h3>
                    </div>
                    <canvas id="myChart" class="mt-3"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="filter-container">
                <div class="form-row row">
                    <div class="col-xl-12">
                        <label for="">Year</label>
                        <select name="" class="form-select form-control" id="">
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
                        <select name="" class="form-select form-control" id="">
                            <option value=""></option>
                            <option value="">January</option>
                            <option value="">February</option>
                            <option value="">March</option>
                            <option value="">April</option>
                            <option value="">May</option>
                            <option value="">June</option>
                            <option value="">July</option>
                            <option value="">August</option>
                            <option value="">September</option>
                            <option value="">October</option>
                            <option value="">November</option>
                            <option value="">December</option>
                        </select>
                    </div>
                </div>
                <div class="form-row row">
                    <div class="col-xl-12">
                        <button type="submit" class="btn btn-form">
                            <i class='bx bx-filter btn-icon'></i>
                            Filter
                        </button>
                    </div>
                </div>
                <div class="form-row">
                    <button type="submit" class="btn btn-print">
                        <i class='bx bx-printer btn-icon'></i>
                        Monthly Report
                    </button>
                </div>
                <div class="form-row">
                    <button type="submit" class="btn btn-print">
                        <i class='bx bx-printer btn-icon'></i>
                        Annual Report
                    </button>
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
                                    <i class='bx bxs-calendar'></i>
                                    Reports
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('region') }}">
                                    <i class='bx bxs-map'></i>
                                    By Region
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('type') }}">
                                    <i class='bx bxs-group'></i>
                                    By Type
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

        var data = JSON.parse(`<?php echo $touristDomestic['chart_data']; ?>`);
        var fdata = JSON.parse(`<?php echo $touristForeign['chart_data']; ?>`);

        const myChart = new Chart(ctx, {
            type: 'line',
             data: {
                labels: data.label,
                datasets: [{
                    label: 'Domestic',
                    data: data.data,
                    backgroundColor: [
                        '#012d6b'
                    ],
                    borderColor: [
                        '#012d6b'
                    ],
                    borderWidth: 2,
                    tension: 0.4
                },
                {
                    label: 'Foreign',
                    data: fdata.data,
                    backgroundColor: [
                        '#d4415a'
                    ],
                    borderColor: [
                        '#d4415a'
                    ],
                    borderWidth: 2,
                    tension: 0.4
                }
                ]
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