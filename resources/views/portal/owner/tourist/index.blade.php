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
                                <td class="td-action">
                                    @if ($tourist->checked_out == 0)
                                        <button data-tippy-content="Add new event" data-tippy-arrow="false"  data-bs-toggle="modal" data-bs-target="#checkOut" data-id="{{ $tourist->id }}" type="button" class="btn-table btn-checkOut">
                                            <i class='bx bxs-log-out'></i>
                                        </button>
                                    @endif
                                </td>
                                <td>{{ $tourist->name }}</td>
                                <td>{{ $tourist->age }} years old</td>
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
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                <div class="modal-title" id="exampleModalLabel">
                    <i class='bx bxs-user-plus'></i>
                    Add Tourist
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="" id="grad1">
                        <div class="row justify-content-center mt-0">
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-center">
                                <div class="card px-0  mb-3">
                                    <h2><strong>Add a new hotel</strong></h2>
                                    <p>Fill all form field to go to next step</p>
                                    <div class="row">
                                        <div class="col-md-12 mx-0">
                                            <form id="msform" action="{{ route('add.tourists') }}" method="post" enctype="multipart/form-data">
                                                @csrf
                                                <!-- progressbar -->
                                                <ul id="progressbar" class="progress_hotel">
                                                    <li class="active" id="account"><strong>General Info</strong></li>
                                                    <li id="personal"><strong>Images</strong></li>
                                                    <li id="payment"><strong>Location</strong></li>
                                                    <li id="confirm"><strong>Description</strong></li>
                                                </ul>
                                                <!-- fieldsets -->
                                                <fieldset>
                                                    <div class="form-card">
                                                        {{-- <h2 class="fs-title">Account Information</h2> --}}
                                                        <div class="form-row">
                                                            <label for="">Hotel Name</label>
                                                            <input type="text" name="hotel_name" id="hotel_name" class="form-control" placeholder="" required>
                                                            <input type="hidden" name="owner_id" id="" class="form-control" placeholder=""
                                                                value="{{ Auth::user()->id }}">
                                                        </div>
                                                        <div class="form-row row">
                                                            <div class="col-xl-6">
                                                                <label for="">Established Date</label>
                                                                <input type="date" name="est_date" id="est_date" class="form-control" placeholder="" required>
                                                            </div>
                                                            <div class="col-xl-6">
                                                                <label for="">No. of Rooms</label>
                                                                <input type="text" name="rooms" id="rooms" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        {{-- <div class="form-row">
                                                            <label for="">License No. (Optional)</label>
                                                            <input type="text" name="license_no" id="" class="form-control" placeholder="">
                                                        </div> --}}
                                                        <div class="form-row">
                                                            <label for="">Status</label>
                                                            <div class="radio-wpr form-row">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="status" id="acc"
                                                                        value="Accredited" required>
                                                                    <label class="form-check-label" for="acc">
                                                                        Accredited
                                                                    </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="status" id="non_acc"
                                                                        value="Non-Accredited" required>
                                                                    <label class="form-check-label" for="non_acc">
                                                                        Non-Accredited
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="next action-button">Next Step</button>
                                                </fieldset>
                                                <fieldset>
                                                    <div class="form-card">
                                                        {{-- <h2 class="fs-title">Personal Information</h2> --}}
                                                        <div class="form-row">
                                                            <label for="">Logo</label>
                                                            <input type="file" name="logo" id="" class="form-control">
                                                        </div>
                                                    </div>
                                                    <button type="button" class="previous action-button-previous">Previous</button>
                                                    <button type="button" class="next action-button">Next Step</button>
                                                </fieldset>
                                                <fieldset>
                                                    <div class="form-card">
                                                        {{-- <h2 class="fs-title">Payment Information</h2> --}}
                                                        <div class="form-row">
                                                            <label for="">Address</label>
                                                            <input type="text" name="address" id="address" class="form-control" placeholder="" required>
                                                        </div>
                                                        <div class="form-row row">
                                                            <div class="col-xl-6">
                                                                <label for="">Municipality</label>
                                                                <select name="municipality" class="form-control form-select" id="municipality" required>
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
                                                                <input type="text" name="province" id="" class="form-control" value="Sorsogon"
                                                                    readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="previous action-button-previous">Previous</button>
                                                    <button type="button" class="next action-button">Next Step</button>
                
                                                </fieldset>
                                                <fieldset>
                                                    <div class="form-card">
                                                        <div class="form-row">
                                                            {{-- <label for=""></label> --}}
                                                            <textarea name="desc" id="" cols="30" rows="10" class="form-control"></textarea>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="previous action-button-previous">Previous</button>
                                                    <button type="submit" class="action-button save">Save</button>
                                                </fieldset>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-xl-12"> --}}
                        {{-- <div class="form-row">
                            <label for="">Hotel</label>
                            <select name="hotel" id="hotel" class="form-control form-select" required>
                                <option value="">Select Hotel</option>
                                @foreach ($establishments as $establishment)
                                    <option value="{{ $establishment->id }}" data-municipality="{{ $establishment->municipality }}" data-owner="{{ $establishment->owner_id }}">{{ $establishment->hotel_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-row">
                            <label for="">Name</label>
                            <input type="text" name="name" id="" class="form-control" placeholder="">
                            <input type="hidden" name="municipality" id="municipality" class="form-control" placeholder="">
                            <input type="hidden" name="owner_id" id="owner_id" value="{{ Auth::user()->id }}" class="form-control" placeholder="">
                        </div>
                        <div class="form-row row">
                            <div class="col-xl-6">
                                <label for="">Type</label>
                                <select name="type" id="type" class="form-control form-select">
                                    <option value="">Select Type</option>
                                    <option value="Domestic">Domestic</option>
                                    <option value="Foreign">Foreign</option>
                                </select>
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
                                <label for="">ID</label>
                                <select name="id_type" id="id_type" class="form-control form-select">
                                    <option value="">Select ID</option>
                                    <option value="Passport">Passport</option>
                                    <option value="e-Card / UMID">e-Card / UMID</option>
                                    <option value="Employee’s ID / Office Id">Employee’s ID / Office Id</option>
                                    <option value="Driver’s License">Driver’s License</option>
                                    <option value="Professional Regulation Commission (PRC) ID">Professional Regulation Commission (PRC) ID</option>
                                    <option value="Senior Citizen ID">Senior Citizen ID</option>
                                    <option value="SSS ID">SSS ID </option>
                                    <option value="COMELEC / Voter’s ID / COMELEC Registration Form">COMELEC / Voter’s ID / COMELEC Registration Form</option>
                                    <option value="Philippine Identification (PhilID) ">Philippine Identification (PhilID) </option>
                                    <option value="Integrated Bar of the Philippines (IBP) ID ">Integrated Bar of the Philippines (IBP) ID </option>
                                    <option value="BIR (TIN)">BIR (TIN)</option>
                                    <option value="Pag-ibig ID">Pag-ibig ID</option>
                                    <option value="Person’s With Disability (PWD) ID">Person’s With Disability (PWD) ID</option>
                                    <option value="Philippine Postal ID">Philippine Postal ID</option>
                                    <option value="Phil-health ID">Phil-health ID</option>
                                    <option value="Other valid government-issued IDs or 
                                    Documents with picture and signature">Other valid government-issued IDs or 
                                        Documents with picture and signature</option>
                                </select>
                            </div>
                            <div class="col-xl-6">
                                <label for="">ID Number</label>
                                <input type="text" name="id_number" id="" class="form-control" placeholder="">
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
                                <select name="age" id="age" class="form-control form-select">
                                    <option value="">Select age</option>
                                    <option value="0-10">0-10</option>
                                    <option value="11-17">11-17</option>
                                    <option value="18-30">18-30</option>
                                    <option value="31-45">31-45</option>
                                    <option value="45-59">45-59</option>
                                    <option value="60 above">60 above</option>
                                </select>
                            </div>
                            <div class="col-xl-6">
                                <label for="">Purpose</label>
                                <select name="purpose" id="purpose" class="form-control form-select">
                                    <option value="">Select purpose</option>
                                    <option value="Leizure">Leizure</option>
                                    <option value="Business">Business</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row row other_purpose">
                            <div class="col-xl-12">
                                <label for="">Please input purpose</label>
                                <input type="text" name="other_purpose" id="" class="form-control" placeholder="">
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
                        <div class="form-row row">
                            <div class="col-xl-6">
                                <div class="d-flex align-items-center" style="height: 100%;">
                                    <h5><strong>Companions</strong></h5>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="d-flex justify-content-end">
                                    <button data-tippy-content="Add new event" onclick="buttonClick()" data-tippy-arrow="false"  type="button" class="btn-table" id="add_companion">
                                        <i class='bx bx-list-plus'></i>
                                    </button>
                                    <input type="hidden" name="" id="ref_no" value="0">
                                </div>
                            </div>
                        </div> --}}
                        {{-- <div id="companion_forms"> --}}
                            {{-- <div>
                                <div class="form-row row">
                                    <div class="col-xl-6">
                                        <label for="">Type</label>
                                        <select name="companion_type[]" id="companion_type" class="form-control form-select">
                                            <option value="">Select Type</option>
                                            <option value="Domestic">Domestic</option>
                                            <option value="Foreign">Foreign</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row row">
                                    <div class="col-xl-6">
                                        <label for="">Country of Origin</label>
                                        <select name="companion_country[]" id="companion_country" class="form-control form-select">
                                            <option value="">Select country</option>
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->country }}" data-continent="{{ $country->continent }}">{{ $country->country }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-6">
                                        <label for="">Continent</label>
                                        <input type="text" name="companion_continent[]" id="companion_continent" class="form-control" placeholder="" readonly>
                                    </div>
                                </div>
                                <div class="form-row row companion_other_country">
                                    <div class="col-xl-12">
                                        <label for="">Please input country of origin</label>
                                        <input type="text" name="companion_other_country[]" id="" class="form-control" placeholder="">
                                    </div>
                                </div>
                                <div class="form-row row">
                                    <div class="col-xl-6">
                                        <label for="">Age</label>
                                        <select name="companion_age[]" id="companion_age" class="form-control form-select">
                                            <option value="">Select age</option>
                                            <option value="0-10">0-10</option>
                                            <option value="11-17">11-17</option>
                                            <option value="18-30">18-30</option>
                                            <option value="31-45">31-45</option>
                                            <option value="45-59">45-59</option>
                                            <option value="60 above">60 above</option>
                                        </select>
                                    </div>
                                    <div class="col-xl-6">
                                        <label for="">ID</label>
                                        <select name="companion_id_type[]" id="companion_id_type" class="form-control form-select">
                                            <option value="">Select ID</option>
                                            <option value="Passport">Passport</option>
                                            <option value="e-Card / UMID">e-Card / UMID</option>
                                            <option value="Employee’s ID / Office Id">Employee’s ID / Office Id</option>
                                            <option value="Driver’s License">Driver’s License</option>
                                            <option value="Professional Regulation Commission (PRC) ID">Professional Regulation Commission (PRC) ID</option>
                                            <option value="Senior Citizen ID">Senior Citizen ID</option>
                                            <option value="SSS ID">SSS ID </option>
                                            <option value="COMELEC / Voter’s ID / COMELEC Registration Form">COMELEC / Voter’s ID / COMELEC Registration Form</option>
                                            <option value="Philippine Identification (PhilID) ">Philippine Identification (PhilID) </option>
                                            <option value="Integrated Bar of the Philippines (IBP) ID ">Integrated Bar of the Philippines (IBP) ID </option>
                                            <option value="BIR (TIN)">BIR (TIN)</option>
                                            <option value="Pag-ibig ID">Pag-ibig ID</option>
                                            <option value="Person’s With Disability (PWD) ID">Person’s With Disability (PWD) ID</option>
                                            <option value="Philippine Postal ID">Philippine Postal ID</option>
                                            <option value="Phil-health ID">Phil-health ID</option>
                                            <option value="Other valid government-issued IDs or 
                                            Documents with picture and signature">Other valid government-issued IDs or 
                                                Documents with picture and signature</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row row">
                                    <div class="col-xl-6">
                                        <label for="">ID Number</label>
                                        <input type="text" name="companion_id_number[]" id="" class="form-control" placeholder="">
                                    </div>
                                </div>
                            </div> --}}
                        {{-- </div>
                    </div>
                </div> --}}
                {{-- <div class="modal-footer">
                    <button type="submit" class="btn btn-save">
                        <i class='bx bxs-save'></i>
                        Save
                    </button>
                </div> --}}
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
            var i = 0;
            function buttonClick() {
                document.getElementById('ref_no').value = ++i;
            }
        
        </script>
        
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

                $('#purpose').on('change', function(){

                    var purpose = $(this).val();

                    if(purpose === 'Other') {
                        $('.other_purpose').css('display', 'block');
                    } else {
                        $('.other_purpose').css('display', 'none');
                    }

                });

                // $('#companion_country').on('change', function(){

                //     var continent = $(this).find(':selected').data('continent');

                //     $('#companion_continent').val(continent);

                //     if(continent === 'Others and Unspecified') {
                //         $('.companion_other_country').css('display', 'block');
                //     } else {
                //         $('.companion_other_country').css('display', 'none');
                //     }

                // });

                $('#companion_forms').on('change', '.companion_country', function(e) {
                    e.preventDefault();

                    var continent = $(this).find(':selected').data('continent');
                    var ref_no = $('#ref_no').val();

                    $('#companion_continent' + ref_no).val(continent);

                    if(continent === 'Others and Unspecified') {
                        $('#companion_other_country' + ref_no).css('display', 'block');
                    } else {
                        $('#companion_other_country' + ref_no).css('display', 'none');
                    }

                });

                $('#hotel').on('change', function(){

                    var municipality = $(this).find(':selected').data('municipality');
                    var owner_id = $(this).find(':selected').data('owner');

                    $('#municipality').val(municipality);
                    $('#owner_id').val(owner_id);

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

                $('#add_companion').on('click', function(e) {
                    var ref_no = $('#ref_no').val();

                    $('#companion_forms').append('<div> <hr> <div class="form-row row"> <div class="col-xl-6"> <label for="">Type</label> <select name="companion_type[]" id="companion_type" class="form-control form-select"> <option value="">Select Type</option> <option value="Domestic">Domestic</option> <option value="Foreign">Foreign</option> </select><input type="hidden" name="is_companion[]" value="1"></div><div class="col-xl-6"> <div class="d-flex justify-content-end align-items-center" style="height: 100%;"> <button data-tippy-content="Add new event" data-tippy-arrow="false" type="button" class="btn-table remove_field"> <i class="bx bx-x"></i> </button> </div></div></div><div class="form-row row"> <div class="col-xl-6"> <label for="">Country of Origin</label> <select name="companion_country[]" id="companion_country" class="form-control form-select companion_country"> <option value="">Select country</option> @foreach ($countries as $country) <option value="{{$country->country}}" data-continent="{{$country->continent}}">{{$country->country}}</option> @endforeach </select> </div><div class="col-xl-6"> <label for="">Continent</label> <input type="text" name="companion_continent[]" id="companion_continent'+ ref_no +'" class="form-control" placeholder="" readonly> </div></div><div class="form-row row companion_other_country" id="companion_other_country'+ ref_no +'"> <div class="col-xl-12"> <label for="">Please input country of origin</label> <input type="text" name="companion_other_country[]" id="txt_companion_other_country'+ ref_no +'" class="form-control" placeholder=""> </div></div><div class="form-row row"> <div class="col-xl-6"> <label for="">Age</label>{{-- <input type="text" name="age" id="" class="form-control" placeholder=""> --}}<select name="companion_age[]" id="companion_age" class="form-control form-select"> <option value="">Select age</option> <option value="0-10">0-10</option> <option value="11-17">11-17</option> <option value="18-30">18-30</option> <option value="31-45">31-45</option> <option value="45-59">45-59</option> <option value="60 above">60 above</option> </select> </div><div class="col-xl-6"> <label for="">ID</label> <select name="companion_id_type[]" id="companion_id_type" class="form-control form-select"> <option value="">Select ID</option> <option value="Passport">Passport</option> <option value="e-Card / UMID">e-Card / UMID</option> <option value="Employee’s ID / Office Id">Employee’s ID / Office Id</option> <option value="Driver’s License">Driver’s License</option> <option value="Professional Regulation Commission (PRC) ID">Professional Regulation Commission (PRC) ID</option> <option value="Senior Citizen ID">Senior Citizen ID</option> <option value="SSS ID">SSS ID </option> <option value="COMELEC / Voter’s ID / COMELEC Registration Form">COMELEC / Voter’s ID / COMELEC Registration Form</option> <option value="Philippine Identification (PhilID) ">Philippine Identification (PhilID) </option> <option value="Integrated Bar of the Philippines (IBP) ID ">Integrated Bar of the Philippines (IBP) ID </option> <option value="BIR (TIN)">BIR (TIN)</option> <option value="Pag-ibig ID">Pag-ibig ID</option> <option value="Person’s With Disability (PWD) ID">Person’s With Disability (PWD) ID</option> <option value="Philippine Postal ID">Philippine Postal ID</option> <option value="Phil-health ID">Phil-health ID</option> <option value="Other valid government-issued IDs or Documents with picture and signature">Other valid government-issued IDs or Documents with picture and signature</option> </select> </div></div><div class="form-row row"> <div class="col-xl-6"> <label for="">ID Number</label> <input type="text" name="companion_id_number[]" id="" class="form-control" placeholder=""> </div></div></div>');
                });

                $('#companion_forms').on('click', '.remove_field', function(e) {
                    e.preventDefault();
                    let row_item = $(this).parent().parent().parent().parent();
                    $(row_item).remove();
                })
            });

        </script>

    @endsection

@endsection