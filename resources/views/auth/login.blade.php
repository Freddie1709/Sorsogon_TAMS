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
                                    <h5 class="auth-heading">Welcome!</h5>
                                    <span class="auth-subheading">Please sign in to your account or <a href="{{ route('register') }}" class="auth-links">click here</a> to register.</span>
                                </div>
                            </div>
                            <div class="form-container">
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="form-row">
                                        <input type="text" class="form-control form-auth @error('email') is-invalid @enderror" name="email" placeholder="Email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                        @error('username')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-row">
                                        <input type="password" class="form-control form-auth @error('password') is-invalid @enderror" name="password" placeholder="Password" required autocomplete="current-password">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="row form-row">
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                            <div class="row">
                                                <div class="remember-wrp">
                                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="remember">
                                                        {{ __('Remember Me') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                            <div class="d-flex justify-content-end">
                                                <a href="" class="auth-links">
                                                    Reset password
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row btn-row">
                                        <button type="submit" class="btn btn-form">
                                            <i class='bx bx-log-in btn-icon'></i>
                                            Login
                                        </button>
                                        <a href="{{ route('register') }}" class="btn btn-reg">
                                            <i class='bx bx-user-plus btn-icon'></i>
                                            Register
                                        </a>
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