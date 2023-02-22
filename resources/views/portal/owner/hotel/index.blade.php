@extends('layouts.portal')

@section('title', 'Tourists - TAMS')
    
@section('main-content')
    <div class="row page-row">
        <div class="d-flex align-items-center">
            <i class='bx bxs-hotel icon'></i>
            <h2>My hotel</h2>
        </div>
    </div>
    {{-- <div class="d-flex align-items-center">
        <button class="btn-add" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <i class='bx bxs-user-plus'></i>
            Add Tourist
        </button>
    </div> --}}
    <div class="hotel-card-wpr">
        <div class="card hotel-card">
            <div class="card-body">
                <span class="est">Est. 2023</span>
                <h3>Recidencia Del Hamor</h3>
                <div class="row">
                    <span class="location">
                        <i class='bx bx-map' ></i>
                        Inlagadian, Casiguran, Sorsogon 
                    </span>
                </div>
                <div class="row">
                    <span class="room">
                        <i class='bx bx-bed' ></i>
                        23 
                    </span>
                </div>
                <div class="row">
                    <p class="desc">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugiat saepe beatae incidunt ea harum, modi ullam blanditiis velit, animi alias fugit deserunt itaque culpa officia eius! Ducimus aperiam delectus omnis.</p>
                </div>
                <div class="stat d-flex align-items-center justify-content-between">
                    <span class="status">Accredited</span>
                    <div class="action-wpr">
                        <button data-tippy-content="Add new event" data-tippy-arrow="false"
                            type="submit" class="btn-table">
                            <i class='bx bx-edit'></i>
                        </button>
                        <button data-tippy-content="Add new event" data-tippy-arrow="false"
                            type="submit" class="btn-table">
                            <i class='bx bx-trash'></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="no-hotel">
            <div class="text-center">
                <div class="button-wpr">
                    <button class="btn-hotel" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <i class='bx bxs-plus-circle'></i>
                    </button>
                    <h4>Add new hotel</h4>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <div class="modal-title" id="exampleModalLabel">
                <i class='bx bxs-hotel'></i>
                Add Hotel
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <input type="file" name="" id="" class="form-control">
                </div>
                <div class="form-row">
                    <input type="text" name="" id="" class="form-control" placeholder="Name">
                </div>
                <div class="form-row">
                    <input type="text" name="" id="" class="form-control" placeholder="Address">
                </div>
                <div class="form-row row">
                    <div class="col-xl-6">
                        <input type="text" name="" id="" class="form-control" placeholder="Municipality">
                    </div>
                    <div class="col-xl-6">
                        <input type="text" name="" id="" class="form-control" value="Sorsogon">
                    </div>
                </div>
                <div class="form-row row">
                    <div class="col-xl-6">
                        <input type="text" name="" id="" class="form-control" placeholder="Established date">
                    </div>
                    <div class="col-xl-6">
                        <input type="text" name="" id="" class="form-control" placeholder="No. of rooms">
                    </div>
                </div>
                <div class="form-row">
                    <input type="text" name="" id="" class="form-control" placeholder="License No. (Optional)">
                </div>
                <div class="form-row">
                    <label for="">Description</label>
                    <textarea name="" id="" cols="30" rows="10" class="form-control"></textarea>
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