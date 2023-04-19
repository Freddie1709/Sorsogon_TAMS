@extends('layouts.landing')

@section('content')

    <div class="hero-municipality">
        <div class="content">
            <div class="row">
                <div class="col-xl-12 section-left-pane d-flex align-items-center hero-muni-content" style="">
                    <div class="text-center">
                        <div class="d-flex justify-content-center">
                            <h2 class="">Establishments</h2>
                        </div>
                        <div class="d-flex justify-content-center">
                            <p class="">Officially the Municipality of Barcelona (Waray Sorsogon: Bungto san Barcelona; Waray: Bungto han Barcelona, Tagalog: Bayan ng Barcelona), is a 5th class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 20,987 people.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-5 justify-content-center">
                <div class="col-xl-7">
                    <div class="filter-wrp">
                        <div class="row">
                            <div class="col-xl-2">
                                <p>Filter results by:</p>
                            </div>
                            <div class="col-xl-4 d-flex align-items-center">
                                {{-- <input type="date" class="form-control"> --}}
                                <select name="" id="" class="form-select form-control">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}">{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-4 d-flex align-items-center">
                                {{-- <input type="date" class="form-control"> --}}
                                <select name="" id="" class="form-select form-control">
                                    <option value="All">All</option>
                                    @foreach ($municipalities as $municipality)
                                        <option value="{{ $municipality }}">{{ $municipality }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-2 d-flex align-items-center">
                                <button class="btn-filter">
                                    <i class='bx bx-filter'></i>
                                    Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-10 card-grid-wrp " style="">
                    <div class="row">
                        @if (!$establishments->isEmpty())
                            @foreach ($establishments as $establishment)

                                {{-- @php
                                    $date = $establishment->est_date;
                                    $est = Carbon::createFromFormat('m/d/Y', $date)->format('Y');
                                @endphp --}}

                                <div class="col-xl-3 mt-5">
                                    <div class="card hotel-card">
                                        <div class="card-body">
                                            <span class="est">Est. {{ $establishment->est_date }}</span>
                                            <h3>{{ $establishment->hotel_name }}</h3>
                                            <div class="row">
                                                <span class="location">
                                                    <i class='bx bx-map' ></i>
                                                    {{ $establishment->address }}, {{ $establishment->municipality }}, {{ $establishment->province }} 
                                                </span>
                                            </div>
                                            <div class="row">
                                                <span class="room">
                                                    <i class='bx bx-bed' ></i>
                                                    {{ $establishment->rooms }} 
                                                </span>
                                            </div>
                                            <div class="row">
                                                <div class="desc"> {!! $establishment->desc !!}</div>
                                            </div>
                                            <div class="stat d-flex align-items-center justify-content-between">
                                                <span class="status"> {{ $establishment->status }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-xl-12 d-flex align-items-center justify-content-center" style="padding: 0px 2rem;">
                                <div class="">
                                    <div class="d-flex justify-content-center">
                                        <i class='bx bxs-info-circle missing-icon'></i>
                                    </div>
                                    <h3 class="missing-text">No establishments found</h3>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="row mt-5">
                        {!! $establishments->withQueryString()->links('pagination::bootstrap-5') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    
@endsection