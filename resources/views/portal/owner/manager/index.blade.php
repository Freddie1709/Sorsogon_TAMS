@extends('layouts.portal')

@section('title', 'Tourists - TAMS')
    
@section('main-content')
    @section('page-title')
        <div class="page-title d-flex align-items-center">
            <i class='bx bxs-plane-land icon'></i>
            <h5>Arrived Tourists</h5>
        </div>
    @endsection
    
    <div class="d-flex align-items-center justify-content-end">
        <div>
            <button class="btn-add" data-bs-toggle="modal" data-bs-target="#exampleModal">
                <i class='bx bxs-user-plus'></i>
                Add Manager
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
                        <th>Email</th>
                        <th>Assigned hotel</th>
                        <th>Address</th>
                    </thead>
                    <tbody>
                        @foreach ($establishments as $establishment)
                            @php
                                $manager = $establishment->manager;
                            @endphp
                            @if ($manager != "")
                                <tr>
                                    <td class="td-action d-flex align-items-center gap-2">
                                        <button data-tippy-content="Edit" data-tippy-arrow="false" type="button" class="btn-table show-tourists">
                                            <i class='bx bx-edit'></i>
                                        </button>
                                        <button data-tippy-content="Delete" data-tippy-arrow="false"  type="button" class="btn-table show-info">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </td>
                                    <td>{{ $establishment->managers->name }}</td>
                                    <td>{{ $establishment->managers->email }}</td>
                                    <td>{{ $establishment->hotel_name }}</td>
                                    <td class="td-address">{{ $establishment->address }}, {{ $establishment->municipality }}, {{ $establishment->province }}</td>
                                </tr>
                            @endif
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
                <div class="modal-header d-flex justify-content-end">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="" id="grad1">
                        <div class="row justify-content-center mt-0">
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-center">
                                <div class="card px-0  mb-3">
                                    <h2><strong>Add a new manager</strong></h2>
                                    <p>Fill all form field to go to next step</p>
                                    <div class="row">
                                        <div class="col-md-12 mx-0">
                                            <form id="msform" action="{{ route('managers.add') }}" method="post" enctype="multipart/form-data">
                                                @csrf
                                                <!-- progressbar -->
                                                <ul id="progressbar" class="progress_manager">
                                                    <li class="active" id="man_info"><strong>Manager Info</strong></li>
                                                    <li id="hotel"><strong>Select hotel</strong></li>
                                                </ul>
                                                <!-- fieldsets -->
                                                <fieldset>
                                                    <div class="form-card">
                                                        {{-- <h2 class="fs-title">Account Information</h2> --}}
                                                        <div class="form-row">
                                                            <label for="">Name</label>
                                                            <input type="text" class="form-control form-auth @error('name') is-invalid @enderror" name="name" id="name" placeholder="" value="" required autocomplete="name" autofocus>
                                                            @error('name')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                        <div class="form-row">
                                                            <label for="">Email</label>
                                                            <input type="text" class="form-control form-auth @error('email') is-invalid @enderror" name="email" id="email" placeholder="" value="" required autocomplete="email" autofocus>
                                                            @error('email')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                        <div class="form-row row">
                                                            <div class="col-xl-6">
                                                                <label for="">Password</label>
                                                                <input type="password" class="form-control form-auth @error('password') is-invalid @enderror" name="password" id="password" placeholder="" required autocomplete="current-password">
                                                                @error('password')
                                                                    <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                            <div class="col-xl-6">
                                                                <label for="">Confirm Password</label>
                                                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="" required autocomplete="new-password">
                                                            </div>
                                                        </div>
                                                        <div class="form-row row">
                                                            <div class="col-xl-6">
                                                                <label for="">Contact No</label>
                                                                <input type="text" class="form-control form-auth" name="contact_no" id="contact_no" placeholder="" value="" required autocomplete="cnumber">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="next action-button">Next Step</button>
                                                </fieldset>
                                                <fieldset>
                                                    <div class="form-card">
                                                        <div class="form-row">
                                                            <label for="">Hotel</label>
                                                            <select name="hotel" id="hotel" class="form-control form-select" required>
                                                                <option value="">Select Hotel</option>
                                                                @foreach ($establishments as $establishment)
                                                                    <option value="{{ $establishment->id }}" data-municipality="{{ $establishment->municipality }}" data-owner="{{ $establishment->owner_id }}">{{ $establishment->hotel_name }}</option>
                                                                @endforeach
                                                            </select>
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