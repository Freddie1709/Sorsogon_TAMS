@extends('layouts.portal')

@section('title', 'Tourists - TAMS')
    
@section('main-content')
    <div class="row page-row">
        <div class="d-flex align-items-center">
            <i class='bx bxs-plane-land icon'></i>
            <h2>Arrived Tourists</h2>
        </div>
    </div>
    <div class="d-flex align-items-center justify-content-between">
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
        <div>
            <button class="btn-add" data-bs-toggle="modal" data-bs-target="#exampleModal">
                <i class='bx bxs-user-plus'></i>
                Add Tourist
            </button>
        </div>
    </div>
    <div class="row">
        <div class="card table-card">
            <div class="card-body">
                <table class="table table-striped" style="width: 100%">
                    <thead>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Nationality</th>
                        <th>Purpose</th>
                        <th>Check in</th>
                        <th>Check out</th>
                        <th>Days stayed</th>
                    </thead>
                    <tbody>
                        <tr>
                            <td>John Doe</td>
                            <td>28</td>
                            <td>American</td>
                            <td>Visit</td>
                            <td>Feb. 1, 2023 | 1:00 PM</td>
                            <td>Feb. 3, 2023 | 8:00 AM</td>
                            <td>3 Days</td>
                        </tr>
                        <tr>
                            <td>Juan Dela Cruz</td>
                            <td>28</td>
                            <td>Filipino</td>
                            <td>Travel</td>
                            <td>Feb. 1, 2023 | 1:00 PM</td>
                            <td>Feb. 3, 2023 | 8:00 AM</td>
                            <td>3 Days</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <div class="modal-title" id="exampleModalLabel">
                <i class='bx bxs-user-plus'></i>
                Add Tourist
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <select name="" id="" class="form-control form-select">
                        <option value="">Select hotel</option>
                        <option value="Recidencia Del Hamor">Recidencia Del Hamor</option>
                    </select>
                </div>
                <div class="form-row">
                    <input type="text" name="" id="" class="form-control" placeholder="Name">
                </div>
                <div class="form-row">
                    <input type="text" name="" id="" class="form-control" placeholder="Nationality">
                </div>
                <div class="form-row row">
                    <div class="col-xl-6">
                        <input type="text" name="" id="" class="form-control" placeholder="Age">
                    </div>
                    <div class="col-xl-6">
                        <input type="text" name="" id="" class="form-control" placeholder="Purpose">
                    </div>
                </div>
                <div class="form-row row">
                    <div class="col-xl-6">
                        <label for="">Check in</label>
                        <div class="form-row">
                            <input type="date" name="check_in" id="" class="form-control">
                        </div>
                        <div class="form-row">
                            <input type="time" name="time_in" id="" class="form-control">
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <label for="">Check out</label>
                        <div class="form-row">
                            <input type="date" name="check_out" id="" class="form-control">
                        </div>
                        <div class="form-row">
                            <input type="time" name="time_out" id="" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-save">
                <i class='bx bxs-save'></i>
                Save
            </button>
            </div>
        </div>
        </div>
    </div>
@endsection