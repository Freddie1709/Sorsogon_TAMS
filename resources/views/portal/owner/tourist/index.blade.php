@extends('layouts.portal')

@section('title', 'Tourists - TAMS')
    
@section('main-content')
    @section('page-title')
        <div class="page-title d-flex align-items-center">
            <i class='bx bxs-plane-land icon'></i>
            <h5>Arrived Tourists</h5>
        </div>
    @endsection
    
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
                <table class="table page-table" style="width: 100%">
                    <thead>
                        <th>Action</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Nationality</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Purpose</th>
                        <th>Check in</th>
                        <th>Check out</th>
                        <th>Days stayed</th>
                    </thead>
                    <tbody>
                        @foreach ($tourists as $tourist)
                            <tr>
                                <td>
                                    <button data-tippy-content="Add new event" data-tippy-arrow="false"  data-bs-toggle="modal" data-bs-target="#checkOut" data-id="{{ $tourist->id }}" type="button" class="btn-table btn-checkOut">
                                        <i class='bx bxs-log-out'></i>
                                    </button>
                                </td>
                                <td>{{ $tourist->name }}</td>
                                <td>{{ $tourist->age }}</td>
                                <td>{{ $tourist->country }}</td>
                                <td>{{ $tourist->email }}</td>
                                <td>{{ $tourist->phone_no }}</td>
                                <td>{{ $tourist->purpose }}</td>
                                <td>{{ $tourist->check_in }} | {{ $tourist->check_in_time }}</td>
                                <td>{{ $tourist->check_out }} | {{ $tourist->check_out_time }}</td>
                                <td>{{ $tourist->days }}</td>
                            </tr>
                        @endforeach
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
            <form action="{{ route('add.tourists') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-row">
                        <label for="">Hotel</label>
                        <select name="hotel" id="hotel" class="form-control form-select">
                            <option value="">Select Hotel</option>
                            @foreach ($establishments as $establishment)
                                <option value="{{ $establishment->id }}" data-municipality="{{ $establishment->municipality }}">{{ $establishment->hotel_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-row">
                        <label for="">Name</label>
                        <input type="text" name="name" id="" class="form-control" placeholder="">
                        <input type="hidden" name="municipality" id="municipality" class="form-control" placeholder="">
                    </div>
                    <div class="form-row">
                        <label for="">Type</label>
                        <div class="radio-wpr form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="Domestic">
                                <label class="form-check-label" for="Domestic">
                                  Domestic
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="Foreign">
                                <label class="form-check-label" for="Foreign">
                                  Foreign
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="form-row row">
                        <div class="col-xl-6">
                            <label for="">Country of Origin</label>
                            <select name="country" id="country" class="form-control form-select">
                                <option value="">Select country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->country }}" data-continent="{{ $country->continent }}">{{ $country->country }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-6">
                            <label for="">Continent</label>
                            <input type="text" name="continent" id="continent" class="form-control" placeholder="" readonly>
                        </div>
                    </div>
                    <div class="form-row row other_country">
                        <div class="col-xl-12">
                            <label for="">Please input country of origin</label>
                            <input type="text" name="other_country" id="" class="form-control" placeholder="">
                        </div>
                    </div>
                    <div class="form-row row">
                        <div class="col-xl-6">
                            <label for="">Email</label>
                            <input type="email" name="email" id="" class="form-control" placeholder="">
                        </div>
                        <div class="col-xl-6">
                            <label for="">Phone Number</label>
                            <input type="text" name="phone_no" id="" class="form-control" placeholder="">
                        </div>
                    </div>
                    <div class="form-row row">
                        <div class="col-xl-6">
                            <label for="">Age</label>
                            <input type="text" name="age" id="" class="form-control" placeholder="">
                        </div>
                        <div class="col-xl-6">
                            <label for="">Purpose</label>
                            <input type="text" name="purpose" id="" class="form-control" placeholder="">
                        </div>
                    </div>
                    <div class="form-row row">
                        <div class="col-xl-6">
                            <label for="">Check in</label>
                            <div class="form-row">
                                <input type="date" name="check_in" id="" class="form-control">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <label for="">Check in time</label>
                            <div class="form-row">
                                <input type="time" name="check_in_time" id="" class="form-control">
                            </div>
                        </div>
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

    <div class="modal fade" id="checkOut" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                <div class="modal-title" id="exampleModalLabel">
                    <i class='bx bxs-log-out'></i>
                    Check out
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('checkout.tourists') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="form-row row">
                            <div class="col-xl-6">
                                <label for="">Check out</label>
                                <div class="form-row">
                                    <input type="date" name="check_out" id="" class="form-control">
                                    <input type="hidden" name="ref_check_in" id="ref_check_in" class="form-control">
                                    <input type="hidden" name="ref_check_in_time" id="ref_check_in_time" class="form-control">
                                    <input type="hidden" name="ref_id" id="ref_id" class="form-control">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <label for="">Check out time</label>
                                <div class="form-row">
                                    <input type="time" name="check_out_time" id="" class="form-control">
                                </div>
                            </div>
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

    @section('page-scripts')
        
        <script>

            $(document).ready(function(){

                $('.other_country').hide();
                
                $('#country').on('change', function(){

                    var continent = $(this).find(':selected').data('continent');

                    $('#continent').val(continent);

                    if(continent === 'Others and Unspecified') {
                        $('.other_country').show();
                    } else {
                        $('.other_country').hide();
                    }

                });

                $('#hotel').on('change', function(){

                    var municipality = $(this).find(':selected').data('municipality');

                    $('#municipality').val(municipality);

                });

                $('.btn-checkOut').on('click', function(){

                    var id = $(this).data('id');

                    $.ajax({

                        type: "GET",
                        url: "/get-tourist-data/" + id,
                        dataType: 'json',
                        success: function (response){
                            console.log(response.checkin);

                            $('#ref_check_in').val(response.checkin);
                            $('#ref_check_in_time').val(response.checkin_time);
                            $('#ref_id').val(response.t_id);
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