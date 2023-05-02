@extends('layouts.portal')

@section('title', 'Tourists - TAMS')

@section('main-content')
@section('page-title')
<div class="page-title d-flex align-items-center">
    <i class='bx bxs-hotel icon'></i>
    <h5>My hotel</h5>
</div>
@endsection

<div class="row">
    <div class="col-xl-3">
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
    @foreach ($establishments as $establishment)

    <div class="col-xl-3 mb-5">
        <div class="card hotel-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="est">Est. {{ $establishment->est_date }}</span>

                    @if ($establishment->verified == 1)
                    <i class='bx bxs-check-circle dash-icon' style="color: #06a94d;"></i>
                    @endif

                </div>
                <h4>{{ $establishment->hotel_name }}</h4>
                <div class="row">
                    <span class="location">
                        <i class='bx bx-map'></i>
                        {{ $establishment->address }}, {{ $establishment->municipality }}, {{ $establishment->province
                        }}
                    </span>
                </div>
                <div class="row">
                    <span class="room">
                        <i class='bx bx-bed'></i>
                        {{ $establishment->rooms }}
                    </span>
                </div>
                <div class="row">
                    <div class="desc">{!! $establishment->desc !!}</div>
                </div>
                <div class="stat d-flex align-items-center justify-content-between">
                    @if ($establishment->status)
                    <span class="status">{{ $establishment->status }}</span>
                    @endif
                    {{-- <div class="action-wpr">
                        <button data-tippy-content="Add new event" data-tippy-arrow="false" type="submit"
                            class="btn-table">
                            <i class='bx bx-edit'></i>
                        </button>
                        <button data-tippy-content="Add new event" data-tippy-arrow="false" type="submit"
                            class="btn-table">
                            <i class='bx bx-trash'></i>
                        </button>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-end">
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
                                        <form id="msform" action="{{ route('add.my-hotel') }}" method="post" enctype="multipart/form-data">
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
                {{-- <button type="submit" class="btn btn-save">
                    <i class='bx bxs-save'></i>
                    Save
                </button> --}}
            </div>
        </div>
    </div>
</div>

@section('page-scripts')
<script>
    $(document).ready(function(){
    
        var current_fs, next_fs, previous_fs; //fieldsets
        var opacity;
        
        $(".next").click(function(){
            
            var form = $("#msform");
            form.validate({
                rules: {
                    hotel_name: {
                        required: true,
                    },
                    est_date: {
                        required: true,
                    },
                    rooms: {
                        required: true,
                    },
                    status: {
                        required: true,
                    },
                    non_acc: {
                        required: true,
                    },
                    address: {
                        required: true,
                    },
                    municipality: {
                        required: true,
                    },
                },
                messages: {
                    hotel_name: {
                        required: "Hotel name required",
                    },
                    est_date: {
                        required: "Established date required",
                    },
                    rooms: {
                        required: "No. of rooms required",
                    },
                    status: {
                        required: "Status required",
                    },
                    non_acc: {
                        required: "Status required",
                    },
                    address: {
                        required: "Address required",
                    },
                    municipality: {
                        required: "Municipality required",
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