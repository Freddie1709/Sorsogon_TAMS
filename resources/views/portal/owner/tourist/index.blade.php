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
                                    <h2><strong>Add a new tourist</strong></h2>
                                    <p>Fill all form field to go to next step</p>
                                    <div class="row">
                                        <div class="col-md-12 mx-0">
                                            <form id="msform" action="{{ route('add.tourists') }}" method="post" enctype="multipart/form-data">
                                                @csrf
                                                <!-- progressbar -->
                                                <ul id="progressbar" class="progress_hotel">
                                                    <li class="active" id="hotel"><strong>Select Hotel</strong></li>
                                                    <li id="account"><strong>General Information</strong></li>
                                                    <li id="payment"><strong>Country of Origin</strong></li>
                                                    <li id="companion"><strong>Companion</strong></li>
                                                </ul>
                                                <!-- fieldsets -->
                                                <fieldset>
                                                    <div class="form-card">
                                                        <div class="form-row">
                                                            <label for="">Hotel</label>
                                                            <select name="hotel" id="select_hotel" class="form-control form-select" required>
                                                                <option value="">Select Hotel</option>
                                                                @foreach ($establishments as $establishment)
                                                                    <option value="{{ $establishment->id }}" data-municipality="{{ $establishment->municipality }}" data-owner="{{ $establishment->owner_id }}">{{ $establishment->hotel_name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <input type="hidden" name="municipality" id="municipality" class="form-control" placeholder="">
                                                            <input type="hidden" name="owner" id="owner_id" class="form-control" placeholder="">
                                                        </div>
                                                    </div>
                                                    <button type="button" class="next action-button">Next Step</button>
                                                </fieldset>
                                                <fieldset>
                                                    <div class="form-card">
                                                        <div class="form-row">
                                                            <label for="">Name</label>
                                                            <input type="text" name="name" id="" class="form-control" placeholder="">
                                                            <input type="hidden" name="manager" id="manager" value="{{ Auth::user()->id }}" class="form-control" placeholder="">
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
                                                    </div>
                                                    <button type="button" class="previous action-button-previous">Previous</button>
                                                    <button type="button" class="next action-button">Next Step</button>
                                                </fieldset>
                                                <fieldset>
                                                    <div class="form-card">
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
                                                    </div>
                                                    <button type="button" class="previous action-button-previous">Previous</button>
                                                    <button type="button" class="next action-button">Next Step</button>
                
                                                </fieldset>
                                                <fieldset>
                                                    <div class="form-card">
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
                                                        </div>
                                                        <div id="companion_forms">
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

                $('#companion_country').on('change', function(){

                    var continent = $(this).find(':selected').data('continent');

                    $('#companion_continent').val(continent);

                    if(continent === 'Others and Unspecified') {
                        $('.companion_other_country').css('display', 'block');
                    } else {
                        $('.companion_other_country').css('display', 'none');
                    }

                });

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

                $('#select_hotel').on('change', function(){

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

                    $('#companion_forms').append('<div> <hr> <div class="form-row row"> <div class="col-xl-6"> <label for="">Type</label> <select name="companion_type[]" id="companion_type" class="form-control form-select" required> <option value="">Select Type</option> <option value="Domestic">Domestic</option> <option value="Foreign">Foreign</option> </select><input type="hidden" name="is_companion[]" value="1"></div><div class="col-xl-6"> <div class="d-flex justify-content-end align-items-center" style="height: 100%;"> <button data-tippy-content="Add new event" data-tippy-arrow="false" type="button" class="btn-table remove_field"> <i class="bx bx-x"></i> </button> </div></div></div><div class="form-row row"> <div class="col-xl-6"> <label for="">Country of Origin</label> <select name="companion_country[]" id="companion_country" class="form-control form-select companion_country"> <option value="">Select country</option> @foreach ($countries as $country) <option value="{{$country->country}}" data-continent="{{$country->continent}}">{{$country->country}}</option> @endforeach </select> </div><div class="col-xl-6"> <label for="">Continent</label> <input type="text" name="companion_continent[]" id="companion_continent'+ ref_no +'" class="form-control" placeholder="" readonly> </div></div><div class="form-row row companion_other_country" id="companion_other_country'+ ref_no +'"> <div class="col-xl-12"> <label for="">Please input country of origin</label> <input type="text" name="companion_other_country[]" id="txt_companion_other_country'+ ref_no +'" class="form-control" placeholder=""> </div></div><div class="form-row row"> <div class="col-xl-6"> <label for="">Age</label>{{-- <input type="text" name="age" id="" class="form-control" placeholder=""> --}}<select name="companion_age[]" id="companion_age" class="form-control form-select"> <option value="">Select age</option> <option value="0-10">0-10</option> <option value="11-17">11-17</option> <option value="18-30">18-30</option> <option value="31-45">31-45</option> <option value="45-59">45-59</option> <option value="60 above">60 above</option> </select> </div><div class="col-xl-6"> <label for="">ID</label> <select name="companion_id_type[]" id="companion_id_type" class="form-control form-select"> <option value="">Select ID</option> <option value="Passport">Passport</option> <option value="e-Card / UMID">e-Card / UMID</option> <option value="Employee’s ID / Office Id">Employee’s ID / Office Id</option> <option value="Driver’s License">Driver’s License</option> <option value="Professional Regulation Commission (PRC) ID">Professional Regulation Commission (PRC) ID</option> <option value="Senior Citizen ID">Senior Citizen ID</option> <option value="SSS ID">SSS ID </option> <option value="COMELEC / Voter’s ID / COMELEC Registration Form">COMELEC / Voter’s ID / COMELEC Registration Form</option> <option value="Philippine Identification (PhilID) ">Philippine Identification (PhilID) </option> <option value="Integrated Bar of the Philippines (IBP) ID ">Integrated Bar of the Philippines (IBP) ID </option> <option value="BIR (TIN)">BIR (TIN)</option> <option value="Pag-ibig ID">Pag-ibig ID</option> <option value="Person’s With Disability (PWD) ID">Person’s With Disability (PWD) ID</option> <option value="Philippine Postal ID">Philippine Postal ID</option> <option value="Phil-health ID">Phil-health ID</option> <option value="Other valid government-issued IDs or Documents with picture and signature">Other valid government-issued IDs or Documents with picture and signature</option> </select> </div></div><div class="form-row row"> <div class="col-xl-6"> <label for="">ID Number</label> <input type="text" name="companion_id_number[]" id="" class="form-control" placeholder=""> </div></div></div>');
                });

                $('#companion_forms').on('click', '.remove_field', function(e) {
                    e.preventDefault();
                    let row_item = $(this).parent().parent().parent().parent();
                    $(row_item).remove();
                })

                var current_fs, next_fs, previous_fs; //fieldsets
                var opacity;
                
                $(".next").click(function(){
                    
                    var form = $("#msform");
                    form.validate({
                        rules: {
                            name: {
                                required: true,
                            },
                            email: {
                                required: true,
                            },
                            password: {
                                required: true,
                            },
                            contact_no: {
                                required: true,
                            },
                        },
                        messages: {
                            name: {
                                required: "Name required",
                            },
                            email: {
                                required: "Email required",
                            },
                            password: {
                                required: "Password required",
                            },
                            contact_no: {
                                required: "Contact number required",
                            },
                        }
                    });
                    if (form.valid() == true){
                        current_fs = $(this).parent();
                        next_fs = $(this).parent().next();
                        
                        //Add Class Active
                        $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
                        
                        //show the next fieldset
                        next_fs.show(); 
                        //hide the current fieldset with style
                        current_fs.animate({opacity: 0}, {
                            step: function(now) {
                                // for making fielset appear animation
                                opacity = 1 - now;
                    
                                current_fs.css({
                                    'display': 'none',
                                    'position': 'relative'
                                });
                                next_fs.css({'opacity': opacity});
                            }, 
                            duration: 600
                        });
                    }
                });
                
                $(".previous").click(function(){
                    
                    current_fs = $(this).parent();
                    previous_fs = $(this).parent().prev();
                    
                    //Remove class active
                    $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
                    
                    //show the previous fieldset
                    previous_fs.show();
                
                    //hide the current fieldset with style
                    current_fs.animate({opacity: 0}, {
                        step: function(now) {
                            // for making fielset appear animation
                            opacity = 1 - now;
                
                            current_fs.css({
                                'display': 'none',
                                'position': 'relative'
                            });
                            previous_fs.css({'opacity': opacity});
                        }, 
                        duration: 600
                    });
                });
            });

        </script>

    @endsection

@endsection