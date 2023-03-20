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
                        <th>Country</th>
                        <th>Hotel</th>
                        <th>Purpose</th>
                        <th>Check in</th>
                        <th>Check out</th>
                        <th>Days stayed</th>
                    </thead>
                    <tbody>
                        @foreach ($tourists as $tourist)
                            <tr>
                                <td>{{ $tourist->name }}</td>
                                <td>{{ $tourist->age }}</td>
                                <td>{{ $tourist->country }}</td>
                                {{-- <td></td> --}}

                                @if (is_null($tourist->hotel))
                                    <td></td>
                                @else
                                    <td>{{ $tourist->establishments->hotel_name }}</td>   
                                @endif

                                <td>{{ $tourist->purpose }}</td>
                                <td>{{ $tourist->check_in }} |{{ $tourist->check_in_time }}</td>
                                <td>{{ $tourist->check_out }} | {{ $tourist->check_out_time }}</td>
                                <td>{{ $tourist->days }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection