@extends('layouts.portal')

@section('title', 'Establishments - TAMS')
    
@section('main-content')
    <div class="row page-row">
        <div class="d-flex align-items-center">
            <i class='bx bxs-building-house icon'></i>
            <h2>Establishments</h2>
        </div>
    </div>

    <div class="row">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item">
                <a class="tab active d-flex align-items-center" id="acc-tab" data-bs-toggle="tab" href="#acc"
                    role="tab" aria-controls="acc" aria-selected="false">
                    <i class='bx bxs-buildings'></i>
                    Accredited
                </a>
            </li>
            <li class="nav-item">
                <a class="tab d-flex align-items-center ms-2" id="nonacc-tab" data-bs-toggle="tab" href="#nonacc"
                    role="tab" aria-controls="nonacc" aria-selected="false">
                    <i class='bx bxs-buildings'></i>
                    Non Accredited
                </a>
            </li>
        </ul>
    </div>

    <div class="row">
        <div class="tab-content" id="myTabContent">

            {{-- Accredited Tab --}}

            <div class="tab-pane fade show active" id="acc" role="tabpanel" aria-labelledby="acc-tab">
                <div class="col-lg-12">
                    <div class="card table-card">
                        <div class="card-body">
                            <table class="table table-striped" style="width: 100%">
                                <thead>
                                    <th>Action</th>
                                    <th>Name</th>
                                    <th>Address</th>
                                    <th>Contact Info</th>
                                    <th>Contact Person</th>
                                    <th>Position</th>
                                    <th>Rooms</th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="td-action">
                                            <button data-tippy-content="Add new event" data-tippy-arrow="false"
                                                type="submit" class="btn-table">
                                                <i class='bx bx-group'></i>
                                            </button>
                                        </td>
                                        <td>Recidencia Del Hamor</td>
                                        <td class="td-address">Inlagadian, Casiguran, Sorsogon,Casiguran</td>
                                        <td>09177745349</td>
                                        <td>Lory Pifano</td>
                                        <td>General Manager</td>
                                        <td class="td-rooms">23</td>
                                    </tr>
                                    <tr>
                                        <td class="td-action">
                                            <button data-tippy-content="Add new event" data-tippy-arrow="false"
                                                type="submit" class="btn-table">
                                                <i class='bx bx-group'></i>
                                            </button>
                                        </td>
                                        <td>Vitton Beach Resort</td>
                                        <td class="td-address">Pioduran Road, Purok 7, Dancalan, Donsol, Sorsogon,Donsol</td>
                                        <td>09175444089</td>
                                        <td>Annie P. Buenaagua</td>
                                        <td>Booking Manager</td>
                                        <td class="td-rooms">46</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Npn Accredited Tab --}}

            <div class="tab-pane fade show" id="nonacc" role="tabpanel" aria-labelledby="nonacc-tab">
                <div class="col-lg-12">
                    <div class="card table-card">
                        <div class="card-body">
                            <table class="table table-striped" style="width: 100%">
                                <thead>
                                    <th>Action</th>
                                    <th>Name</th>
                                    <th>Address</th>
                                    <th>Contact Info</th>
                                    <th>Contact Person</th>
                                    <th>Position</th>
                                    <th>Rooms</th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="td-action">
                                            <button data-tippy-content="Add new event" data-tippy-arrow="false"
                                                type="submit" class="btn-table">
                                                <i class='bx bx-group'></i>
                                            </button>
                                        </td>
                                        <td>Star Dust Beach Resort II</td>
                                        <td class="td-address">Sta. Isabel, Matnog, Sorsogon,Matnog</td>
                                        <td>09173084434</td>
                                        <td>Melchor Garbida</td>
                                        <td>Caretaker</td>
                                        <td class="td-rooms">6</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection