@extends('layouts.portal')

@section('title', 'Tourists - TAMS')
    
@section('main-content')
    @section('page-title')
        <div class="page-title d-flex align-items-center">
            <i class='bx bxs-map icon'></i>
            <h5>Tourist Spot</h5>
        </div>
    @endsection
    
    <div class="row">
        <div class="col-xl-4">
            <div class="no-hotel">
                <div class="text-center">
                    <div class="button-wpr">
                        <button class="btn-hotel" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            <i class='bx bxs-plus-circle'></i>
                        </button>
                        <h4>Add new Tourist Spot</h4>
                    </div>
                </div>
            </div>
        </div>
        @foreach ($hotspots as $hotspot)
            <div class="col-xl-4">
                <div class="card event-card">
                    <div class="card-body">
                        <div class="card-content">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="est d-flex align-items-center">
                                    <i class='bx bxs-map'></i>
                                    <span class="ms-2">{{ $hotspot->municipality }}</span>
                                </span>
                                <i class='bx bxs-copyright copyright'></i>
                            </div>
                            <h3>{{ $hotspot->name }}</h3>
                            <div class="row">
                                <span class="location">
                                    <i class='bx bx-map' ></i>
                                    {{ $hotspot->address }}, {{ $hotspot->municipality }}, {{ $hotspot->province }} 
                                </span>
                            </div>
                            {{-- <div class="row">
                                <span class="room">
                                    <i class='bx bx-calendar' ></i>
                                    {{ $event->start_date }} - {{ $event->end_date }} 
                                </span>
                            </div> --}}
                            <div class="row">
                                <div class="desc">{!! $hotspot->desc !!}</div>
                            </div>
                            <div class="stat d-flex align-items-center justify-content-between">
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
                        <div class="cover-photo" style="background-image: linear-gradient(180deg, rgba(2,0,36,0) 20%, rgba(255,255,255,1) 65%), url('{{ asset('images/uploads/hotspots/'. $hotspot->cover_photo) }}')"></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title" id="exampleModalLabel">
                        <i class='bx bxs-map'></i>
                        Add a Tourist Spot
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('add.hotspots') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-row">
                            <label for="">Cover Photo</label>
                            <input type="file" name="cover_photo" id="" class="form-control">
                        </div>
                        <div class="form-row">
                            <label for="">Name</label>
                            <input type="text" name="location_name" id="" class="form-control" placeholder="">
                        </div>
                        <div class="form-row">
                            <label for="">Address</label>
                            <input type="text" name="address" id="" class="form-control" placeholder="">
                        </div>
                        <div class="form-row row">
                            <div class="col-xl-6">
                                <label for="">Municipality</label>
                                <select name="municipality" class="form-control form-select" id="">
                                    <option value="">Select a municipality</option>
                                    <option value="Barcelona">Barcelona</option>
                                    <option value="Bulan">Bulan</option>
                                    <option value="Bulusan">Bulusan</option>
                                    <option value="Casiguran">Casiguran</option>
                                    <option value="Castilla">Castilla</option>
                                    <option value="Donsol">Donsol</option>
                                    <option value="Gubat">Gubat</option>
                                    <option value="Irosin">Irosin</option>
                                    <option value="Juban">Juban</option>
                                    <option value="Magallanes">Magallanes</option>
                                    <option value="Matnog">Matnog</option>
                                    <option value="Pilar">Pilar</option>
                                    <option value="Prieto Diaz">Prieto Diaz</option>
                                    <option value="Santa Magdalena">Santa Magdalena</option>
                                    <option value="Sorsogon City">Sorsogon City</option>
                                </select>
                            </div>
                            <div class="col-xl-6">
                                <label for="">Province</label>
                                <input type="text" name="province" id="" class="form-control" value="Sorsogon" readonly>
                            </div>
                        </div>
                        <div class="form-row">
                            <label for="">Description</label>
                            <textarea name="desc" id="" cols="30" rows="10" class="form-control"></textarea>
                        </div>
                        
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-save">
                            <i class='bx bxs-save'></i>
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection