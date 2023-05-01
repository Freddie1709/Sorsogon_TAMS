@extends('layouts.portal')

@section('title', 'Establishments - TAMS')
    
@section('main-content')
    @section('page-title')
        <div class="page-title d-flex align-items-center">
            <i class='bx bxs-building-house icon'></i>
            <h5>Establishments</h5>
        </div>
    @endsection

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
                            <table class="table" style="width: 100%">
                                <thead>
                                    <th>Action</th>
                                    <th>Name</th>
                                    <th>Address</th>
                                    {{-- <th>Contact Person</th>
                                    <th>Contact No.</th>
                                    <th>Position</th> --}}
                                    <th>Rooms</th>
                                </thead>
                                <tbody>
                                    @foreach ($acc_establishments as $acc_establishment)
                                        <tr>
                                            <td class="td-action d-flex align-items-center gap-2">
                                                <button data-tippy-content="Add new event" data-tippy-arrow="false"  data-bs-toggle="modal" data-bs-target="#exampleModal" data-id="{{ $acc_establishment->id }}" type="button" class="btn-table show-tourists">
                                                    <i class='bx bx-group'></i>
                                                </button>
                                                <button data-tippy-content="Verified" data-tippy-arrow="false" data-bs-toggle="modal" data-bs-target="#infoModal" data-id="{{ $acc_establishment->id }}" type="button" class="btn-table show-info">
                                                    <i class='bx bx-window-open'></i>
                                                </button>
                                                
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    {{ $acc_establishment->hotel_name }}
                                                    @if ($acc_establishment->verified == 1)
                                                        <i class='bx bxs-check-circle dash-icon' style="color: #06a94d; margin-top: -2px;"></i>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="td-address">{{ $acc_establishment->address }}, {{ $acc_establishment->municipality }}, {{ $acc_establishment->province }}</td>
                                            {{-- <td>{{ $acc_establishment->owner->name }}</td> --}}
                                            {{-- <td>{{ $acc_establishment->owner->contact_no }}</td>
                                            <td>{{ $acc_establishment->owner->position }}</td> --}}
                                            <td class="td-rooms">{{ $acc_establishment->rooms }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="row mt-5">
                                {!! $acc_establishments->withQueryString()->links('pagination::bootstrap-5') !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Npn Accredited Tab --}}

            <div class="tab-pane fade show" id="nonacc" role="tabpanel" aria-labelledby="nonacc-tab">
                <div class="col-lg-12">
                    <div class="card table-card">
                        <div class="card-body">
                            <table class="table" style="width: 100%">
                                <thead>
                                    <th>Action</th>
                                    <th>Name</th>
                                    <th>Address</th>
                                    {{-- <th>Contact Person</th>
                                    <th>Contact No.</th>
                                    <th>Position</th> --}}
                                    <th>Rooms</th>
                                </thead>
                                <tbody>
                                    @foreach ($non_acc_establishments as $non_acc_establishment)
                                        <tr>
                                            <td class="td-action d-flex align-items-center gap-2">
                                                <button data-tippy-content="Add new event" data-tippy-arrow="false"  data-bs-toggle="modal" data-bs-target="#exampleModal" data-id="{{ $non_acc_establishment->id }}" type="button" class="btn-table show-tourists">
                                                    <i class='bx bx-group'></i>
                                                </button>
                                                <button data-tippy-content="Verified" data-tippy-arrow="false"  data-bs-toggle="modal" data-bs-target="#infoModal" data-id="{{ $non_acc_establishment->id }} type="button" class="btn-table show-info">
                                                    <i class='bx bx-window-open'></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    {{ $non_acc_establishment->hotel_name }}
                                                    @if ($non_acc_establishment->verified == 1)
                                                        <i class='bx bxs-check-circle dash-icon' style="color: #06a94d; margin-top: -2px;"></i>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="td-address">{{ $non_acc_establishment->address }}, {{ $non_acc_establishment->municipality }}, {{ $non_acc_establishment->province }}</td>
                                            {{-- <td>{{ $non_acc_establishment->owner->name }}</td>
                                            <td>{{ $non_acc_establishment->owner->contact_no }}</td>
                                            <td>{{ $non_acc_establishment->owner->position }}</td> --}}
                                            <td class="td-rooms">{{ $non_acc_establishment->rooms }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="row mt-5">
                                {!! $non_acc_establishments->withQueryString()->links('pagination::bootstrap-5') !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title" id="exampleModalLabel">
                        <i class='bx bxs-group'></i>
                        Tourists
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table" style="width: 100%">
                        <thead>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Nationality</th>
                            <th>Purpose</th>
                            <th>Check in</th>
                            <th>Check out</th>
                            <th>Days stayed</th>
                        </thead>
                        <tbody class="tourists-tbl">
                            
                        </tbody>
                    </table>
                </div>
                {{-- <div class="modal-footer">
                    <button type="submit" class="btn btn-save">
                        <i class='bx bxs-save'></i>
                        Save
                    </button>
                </div> --}}
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title" id="exampleModalLabel">
                        <i class='bx bxs-info-circle'></i>
                        Information
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h2 id="hotel_name"></h2>
                    <span class="">
                        <i class='bx bx-map' ></i>
                        <span id="hotel_address"></span>, <span id="hotel_municipality"></span>, <span id="hotel_province"></span> 
                    </span>
                    <br>
                    <span class="">
                        <i class='bx bx-bed' ></i>
                        <span id="hotel_room"></span>
                    </span>
                    <div class="mt-3">
                        <span class="">
                            <i class='bx bx-user' ></i>
                            <span id="hotel_owner"></span>, <span id="hotel_owner_position"></span>
                        </span>
                        <br>
                        <span class="">
                            <i class='bx bx-phone' ></i>
                            <span id="hotel_owner_contact"></span>
                        </span>
                    </div>
                    <div class="mt-3">
                        <p id="hotel_desc"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="" type="submit" class="btn btn-save" id="btn_approve">
                        <i class='bx bx-check'></i>
                        Approve
                    </a>
                </div>
            </div>
        </div>
    </div>

    @section('page-scripts')
        
        <script>

            $(document).ready(function(){
                
                $(document).on('shown.bs.modal', function (e) {
                    $.fn.dataTable.tables( {visible: true, api: true} ).columns.adjust();
                });

                $('.show-info').on('click', function(){

                    var id = $(this).data('id');

                    $.ajax({

                        type: "GET",
                        url: "/establishments/get-info/" + id,
                        dataType: 'json',
                        success: function (response){
                            // console.log(response.owner.name);

                            $('#hotel_name').html(response.data.hotel_name);
                            $('#hotel_address').html(response.data.address);
                            $('#hotel_municipality').html(response.data.municipality);
                            $('#hotel_province').html(response.data.province);
                            $('#hotel_room').html(response.data.rooms);
                            // $('#hotel_owner').html(response.owner.name);
                            // $('#hotel_owner_position').html(response.owner.position);
                            // $('#hotel_owner_contact').html(response.owner.contact_no);
                            $('#hotel_desc').html(response.data.desc);

                            var path = '/establishments/verify/' + response.data.id;

                            $("#btn_approve").attr("href", path);

                            if(response.data.verified === "1"){
                                $('#btn_approve').hide();
                            } else {
                                $('#btn_approve').show();
                            }
                        },
                        error: function(error){
                            console.log(error);
                        }

                    });

                });

                $('.show-tourists').on('click', function(){

                    var id = $(this).data('id');

                    $.ajax({

                        type: "GET",
                        url: "/establishments/get-tourists/" + id,
                        dataType: 'json',
                        success: function (response){
                            var tr = '';

                            $.each(response.data, function(index, row){

                                tr += '<tr><td>'+ row.name +'</td><td>'+ row.age +'</td><td>'+ row.nationality +'</td><td>'+ row.purpose +'</td><td>'+ row.check_in +' | '+ row.check_in_time +'</td><td>'+ row.check_out +' | '+ row.check_out_time +'</td><td>'+ row.days +'</td></tr>'
                            });

                            $('.tourists-tbl').html(tr);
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