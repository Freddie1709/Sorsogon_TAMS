@extends('layouts.auth')

@section('auth-content')
    
    <div class="page-container">
        <div class="col-xl-8">
            <div class="card auth-card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-6 left-pane" style="background-image: url('{{ asset('/images/IMDINP logo.png') }}')">
                            <img src="{{ asset('/images/STCA logo.png') }}" alt="DOT logo.png" class="logo">
                            <h5 class="auth-heading">Tourism Arrival management system</h5>
                            <span class="auth-subheading">Province of Sorsogon</span>
                        </div>
                        <div class="col-xl-6 right-pane">
                            <div class="d-flex justify-content-center">
                                <div class="text-center">
                                    <i class='bx bx-user-circle'></i>
                                    <h5 class="auth-heading">Register an account</h5>
                                    <span class="auth-subheading">Already have an account? <a href="{{ route('login') }}" class="auth-links">click here</a> to log in.</span>
                                </div>
                            </div>
                            <div class="form-container">
                                <form method="POST" action="{{ route('register') }}">
                                    @csrf
                                    <div class="form-row">
                                        <input type="text" class="form-control form-auth @error('name') is-invalid @enderror" name="name" placeholder="Name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-row">
                                        <input type="text" class="form-control form-auth @error('email') is-invalid @enderror" name="email" placeholder="Email Address" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                    </div>
                                    <div class="form-row row">
                                        <div class="col-xl-6">
                                            <input type="password" class="form-control form-auth @error('password') is-invalid @enderror" name="password" placeholder="Password" required autocomplete="current-password">
                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-xl-6">
                                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="Confirm password" required autocomplete="new-password">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <input type="text" class="form-control form-auth" name="position" placeholder="Position" value="{{ old('position') }}" required autocomplete="position">
                                    </div>
                                    <div class="form-row">
                                        <input type="text" class="form-control form-auth" name="contact_no" placeholder="Contact Number" value="{{ old('contact_no') }}" required autocomplete="cnumber">
                                    </div>
                                    <div class="row btn-row">
                                        <button type="submit" class="btn btn-form">
                                            <i class='bx bx-user-plus btn-icon'></i>
                                            Register
                                        </button>
                                    </div>
                                    <div class="affiliates-logos">
                                        <img src="{{ asset('/images/7k.png') }}" alt="DOT logo.png">
                                        <img src="{{ asset('/images/STCA logo.png') }}" alt="DOT logo.png">
                                        <img src="{{ asset('/images/SP logo.png') }}" alt="DOT logo.png">
                                        <img src="{{ asset('/images/DOT logo.png') }}" alt="DOT logo.png">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection