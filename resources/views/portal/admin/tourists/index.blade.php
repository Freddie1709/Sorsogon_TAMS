@extends('layouts.portal')

@section('title', 'Tourists - TAMS')
    
@section('main-content')
    @section('page-title')
        <div class="page-title d-flex align-items-center">
            <i class='bx bxs-group icon'></i>
            <h5>Tourists</h5>
        </div>
    @endsection
    
    <div class="d-flex">
        <div class="filter-wrp">
            <p>Sort by check in date</p>
            <div class="d-flex">
                <input type="date" class="form-control">
                <button class="btn-filter">
                    <i class='bx bx-filter'></i>
                    Filter
                </button>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="card table-card">
            <div class="card-body">
                <table class="table page-table" style="width: 100%">
                    <thead>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Nationality</th>
                        <th>Hotel</th>
                        <th>Check in</th>
                        <th>Check out</th>
                        <th>Days stayed</th>
                    </thead>
                    <tbody>
                        <tr>
                            <td>John Doe</td>
                            <td>28</td>
                            <td>American</td>
                            <td>Stardust</td>
                            <td>Feb. 1, 2023</td>
                            <td>Feb. 3, 2023</td>
                            <td>3 Days</td>
                        </tr>
                        <tr>
                            <td>Juan Dela Cruz</td>
                            <td>28</td>
                            <td>Filipino</td>
                            <td>Recidencia Del Hamor</td>
                            <td>Feb. 1, 2023</td>
                            <td>Feb. 3, 2023</td>
                            <td>3 Days</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection