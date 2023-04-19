@extends('layouts.landing')

@section('content')

    @php
        use Carbon\Carbon;
    @endphp

    <div class="hero-municipality">
        <div class="content">
            <div class="row">
                <div class="col-xl-12 section-left-pane d-flex align-items-center hero-muni-content" style="">
                    <div class="text-center">
                        <div class="d-flex justify-content-center">
                            <h2 class="">Sorsogon City</h2>
                        </div>
                        <div class="d-flex justify-content-center">
                            <p class="">Officially the City of Sorsogon (Waray Sorsogon: Syudad san Sorsogon; Central Bikol: Siyudad nin Sorsogon; Filipino: Lungsod ng Sorsogon), is a 3rd class component city and capital of the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 182,237 people.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-8 d-flex align-items-center justify-content-center" style="height: 100vh; position: relative;">
                    <iframe src="https://www.youtube.com/embed/XsO0rzp2ObY" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                    {{-- <div class="shape shape1"></div> --}}
                    <div class="shape shape2"></div>
                    {{-- <div class="shape shape3"></div> --}}
                    <div class="shape shape4"></div>
                    <div class="shape shape5"></div>
                    <div class="shape shape6"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="content">
            <div class="row">
                <div class="col-xl-12 section-left-pane mb-5 d-flex align-items-center justify-content-center" style="">
                    <div class="text-center">
                        <h2 class="">Tourist Spots</h2>
                        <div class="d-flex justify-content-center">
                            <p class="section-p">Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur adipisci quibusdam quaerat labore atque aut. Id unde atque eius distinctio, aliquam labore at natus perferendis eum? Architecto tempora possimus dignissimos.</p>
                        </div>
                    </div>
                </div>
                @if (!$hotspots->isEmpty())
                    <div class="col-xl-12 d-flex align-items-center" style="">
                        <!-- Slider main container -->
                        <div class="swiper">
                            <!-- Additional required wrapper -->
                            <div class="swiper-wrapper">
                                <!-- Slides -->
                                @foreach ($hotspots as $hotspot)
                                    <div class="swiper-slide">
                                        <div class="card event-card">
                                            <div class="card-body">
                                                <div class="card-content-header d-flex align-items-center justify-content-between">
                                                    <span class="est d-flex align-items-center">
                                                        <i class='bx bxs-map'></i>
                                                        <span class="ms-2">{{ $hotspot->municipality }}</span>
                                                    </span>
                                                    <i class='bx bxs-copyright copyright'></i>
                                                </div>
                                                <div class="card-content">
                                                    <h3>{{ $hotspot->name }}</h3>
                                                    <div class="row">
                                                        <span class="room">
                                                            <i class='bx bx-map' ></i>
                                                            {{ $hotspot->address }}, {{ $hotspot->municipality }}, {{ $hotspot->province }}
                                                        </span>
                                                    </div>
                                                    <div class="row">
                                                        <div class="desc">{!! $hotspot->desc !!}</div>
                                                    </div>
                                                </div>
                                                <div class="cover-photo" style="background-image: linear-gradient(180deg, rgba(2,0,36,0) 100%, rgba(255,255,255,1) 100%), url('{{ asset('images/uploads/hotspots/'. $hotspot->cover_photo) }}')"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <!-- If we need pagination -->
                            <div class="swiper-pagination"></div>
                        
                            <!-- If we need navigation buttons -->
                            {{-- <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div> --}}
                        
                            <!-- If we need scrollbar -->
                            {{-- <div class="swiper-scrollbar"></div> --}}
                        </div>
                    </div>
                @else
                    <div class="col-xl-12 d-flex align-items-center justify-content-center" style="padding: 0px 2rem;">
                        <div class="">
                            <div class="d-flex justify-content-center">
                                <i class='bx bxs-info-circle missing-icon'></i>
                            </div>
                            <h3 class="missing-text">No tourist spots found</h3>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="section">
        <div class="content">
            <div class="row">
                <div class="col-xl-12 section-left-pane d-flex align-items-center justify-content-center" style="">
                    <div class="text-center">
                        <h2 class="">Events</h2>
                        <div class="d-flex justify-content-center">
                            <p class="section-p">Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur adipisci quibusdam quaerat labore atque aut. Id unde atque eius distinctio, aliquam labore at natus perferendis eum? Architecto tempora possimus dignissimos.</p>
                        </div>
                    </div>
                </div>
                @if (!$events->isEmpty())
                    <div class="col-xl-12 d-flex align-items-center" style="">
                        <!-- Slider main container -->
                        <div class="swiper">
                            <!-- Additional required wrapper -->
                            <div class="swiper-wrapper">
                                <!-- Slides -->
                                @foreach ($events as $event)
                                    <div class="swiper-slide">
                                        <div class="card event-card">
                                            <div class="card-body">
                                                <div class="card-content-header d-flex align-items-center justify-content-between">
                                                    <span class="est d-flex align-items-center">
                                                        <i class='bx bxs-map'></i>
                                                        <span class="ms-2">{{ $event->municipality }}</span>
                                                    </span>
                                                    <i class='bx bxs-copyright copyright'></i>
                                                </div>
                                                <div class="card-content">
                                                    <h3>{{ $event->event_name }}</h3>
                                                    <div class="row">
                                                        <span class="room">
                                                            <i class='bx bx-calendar' ></i>
                                                            {{ $event->start_date }} - {{ $event->end_date }}
                                                        </span>
                                                    </div>
                                                    <div class="row">
                                                        <div class="desc">{!! $event->desc !!}</div>
                                                    </div>
                                                </div>
                                                <div class="cover-photo" style="background-image: linear-gradient(180deg, rgba(2,0,36,0) 100%, rgba(255,255,255,1) 100%), url('{{ asset('images/uploads/events/'. $event->cover_photo) }}')"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <!-- If we need pagination -->
                            <div class="swiper-pagination"></div>
                        
                            <!-- If we need navigation buttons -->
                            {{-- <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div> --}}
                        
                            <!-- If we need scrollbar -->
                            {{-- <div class="swiper-scrollbar"></div> --}}
                        </div>
                    </div>
                @else
                    <div class="col-xl-12 d-flex align-items-center justify-content-center" style="padding: 2rem;">
                        <div class="">
                            <div class="d-flex justify-content-center">
                                <i class='bx bxs-info-circle missing-icon'></i>
                            </div>
                            <h3 class="missing-text">No events found</h3>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="section" style="margin-bottom: 10rem">
        <div class="content">
            <div class="row">
                <div class="col-xl-12 section-left-pane mb-5 d-flex align-items-center justify-content-center" style="">
                    <div class="text-center">
                        <h2 class="">Establishment</h2>
                        <div class="d-flex justify-content-center">
                            <p class="section-p">Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur adipisci quibusdam quaerat labore atque aut. Id unde atque eius distinctio, aliquam labore at natus perferendis eum? Architecto tempora possimus dignissimos.</p>
                        </div>
                    </div>
                </div>
                @if (!$establishments->isEmpty())
                    <div class="col-xl-12 d-flex align-items-center" style="">
                        <!-- Slider main container -->
                        <div class="swiper">
                            <!-- Additional required wrapper -->
                            <div class="swiper-wrapper">
                                <!-- Slides -->
                                @foreach ($establishments as $establishment)

                                    {{-- @php
                                        $date = $establishment->est_date;
                                        $est = Carbon::createFromFormat('m/d/Y', $date)->format('Y');
                                    @endphp --}}

                                    <div class="swiper-slide">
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
                                <div class="swiper-slide">
                                    <div class="card hotel-card">
                                        <div class="card-body">
                                            <h3>See more establishments</h3>
                                            <div class="row">
                                                <span class="location">
                                                    {{-- <i class='bx bx-map' ></i> --}}
                                                    in {{ $municipality }}
                                                </span>
                                            </div>
                                            <div class="hero-buttons">
                                                <button class="btn-hero">
                                                    Explore
                                                    <i class='bx bx-right-arrow-alt'></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- If we need pagination -->
                            <div class="swiper-pagination"></div>
                        
                            <!-- If we need navigation buttons -->
                            {{-- <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div> --}}
                        
                            <!-- If we need scrollbar -->
                            {{-- <div class="swiper-scrollbar"></div> --}}
                        </div>
                    </div>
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
        </div>
    </div>

    @section('page-scripts')

        <script>
            const swiper = new Swiper('.swiper', {
                // Optional parameters
                direction: 'horizontal',
                loop: false,
                slidesPerView: 3,
                spaceBetween: 10,
                breakpoints: {
                    // when window width is >= 320px
                    320: {
                    slidesPerView: 1,
                    spaceBetween: 10
                    },
                    // when window width is >= 480px
                    480: {
                    slidesPerView: 1,
                    spaceBetween: 10
                    },
                    // when window width is >= 640px
                    640: {
                    slidesPerView: 2,
                    spaceBetween: 10
                    },
                    // when window width is >= 1024
                    1024: {
                    slidesPerView: 3,
                    spaceBetween: 10
                    }
                },

                // If we need pagination
                pagination: {
                    el: '.swiper-pagination',
                },

                // Navigation arrows
                // navigation: {
                //     nextEl: '.swiper-button-next',
                //     prevEl: '.swiper-button-prev',
                // },

                // And if we need scrollbar
                scrollbar: {
                    el: '.swiper-scrollbar',
                },
            });
        </script>
        
    @endsection

@endsection