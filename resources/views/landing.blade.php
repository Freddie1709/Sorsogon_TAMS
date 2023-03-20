@extends('layouts.landing')

@section('content')
    <div class="hero-banner">
        <div class="row content">
            <div class="col-xl-4 left-pane d-flex align-items-center" style="position: relative; height: 100vh;">
                <div>
                    <h2 class="site-subheading">Welcome to</h2>
                    <h1 class="site-heading">Beautiful</h1>
                    <h1 class="site-heading1">Sorsogon</h1>
                    <p class="hero-p">A toe of land with a striking volcanic topography and some little-known beaches, lakes, hot springs and waterfalls. The province is best known to tourists for the chance to snorkel with whale sharks off the coast near Donsol, but it’s also a great area for activities such as hiking and caving.</p>
                    <div class="hero-buttons">
                        <button class="btn-hero">
                            Learn More
                            <i class='bx bx-right-arrow-alt'></i>
                        </button>
                        <button class="btn-video" data-tippy-content="Play promotional video" data-tippy-arrow="false">
                            <i class='bx bx-play-circle'></i>
                        </button>
                    </div>
                    <div class="d-flex align-items-center gap-4 social-icons">
                        <i class='bx bxl-facebook-square'></i>
                        <i class='bx bxl-youtube' ></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-8" style="position: relative; height: 100vh;">
                <div class="about" style="background-image: url('{{ asset('images/butanding.jpg') }}')"></div>
                <div class="hotspot" style="background-image: url('{{ asset('images/subic.webp') }}')"></div>
                <div class="event" style="background-image: url('{{ asset('images/PiliFestival.jpg') }}')"></div>
                
                <div class="shape shape1"></div>
                <div class="shape shape2"></div>
                {{-- <div class="shape shape3"></div> --}}
                <div class="shape shape4"></div>
                <div class="shape shape5"></div>
                <div class="shape shape6"></div>

                <div class="card hero-card middle-4">
                    <div class="card-body">
                        <div class="row no-event-now">
                            <span class="event-date">
                                <i class='bx bxs-calendar'></i>
                                <span id="date">Happening Now</span>
                            </span>
                            <h4 class="">No event scheduled today</h4>
                            <span class="event-date">
                                <i class='bx bxs-map'></i>
                                <span id="date">Mar. 6 2023</span>
                            </span>
    
                            <div class="hero-buttons">
                                <button class="btn-hero">
                                    View Events
                                    <i class='bx bx-right-arrow-alt'></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-explore">
        <div class="content">
            <div class="row">
                <div class="col-xl-8" style="height: 100vh; position: relative;">
                    <div class="map-wpr">
                        <img src="{{ asset('/images/sorsogon.png') }}" alt="" class="sorsogon">
                        <i class='bx bxs-map pin pin-sorsogon' data-tippy-content="Sorsogon City" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-donsol' data-tippy-content="Donsol" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-pilar' data-tippy-content="Pilar" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-castilla' data-tippy-content="Castilla" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-prieto-diaz' data-tippy-content="Prieto Diaz" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-gubat' data-tippy-content="Gubat" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-barcelona' data-tippy-content="Barcelona" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-bulusan' data-tippy-content="Bulusan" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-sta-magdalena' data-tippy-content="Sta, Magdalena" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-matnog' data-tippy-content="Matnog" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-irosin' data-tippy-content="Irosin" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-bulan' data-tippy-content="Bulan" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-casiguran' data-tippy-content="Casiguran" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-juban' data-tippy-content="Juban" data-tippy-arrow="false"></i>
                        <i class='bx bxs-map pin pin-magallanes' data-tippy-content="Magallanes" data-tippy-arrow="false"></i>
                    </div>

                    <div class="explore">
                        <h2 class="section-heading">Explore</h2>
                        <p class="">A toe of land with a striking volcanic topography and some little-known beaches, lakes, hot springs and waterfalls. The province is best known to tourists for the chance to snorkel with whale sharks off the coast near Donsol, but it’s also a great area for activities such as hiking and caving.</p>
                    </div>
                </div>
                <div class="col-xl-4 d-flex align-items-end" style="height: 80vh; position: relative;">
                    <div class="details details-province">
                        <h2 class="">The Province of Sorsogon</h2>
                        <p class="">Officially the Province of Sorsogon (Bikol: Probinsya kan Sorsogon; Waray: Probinsya han Sorsogon; Tagalog: Lalawigan ng Sorsogon), is a province in the Philippines located in the Bicol Region. It is the southernmost province in Luzon and is subdivided into fourteen municipalities (towns) and one city. Its capital is Sorsogon City (formerly the towns of Sorsogon and Bacon) and borders the province of Albay to the north.</p>
                    </div>

                    <div class="details details-sorsogon animate__animated animate__fadeInUp">
                        <h2 class="">Sorsogon City</h2>
                        <p class="">Officially the City of Sorsogon (Waray Sorsogon: Syudad san Sorsogon; Central Bikol: Siyudad nin Sorsogon; Filipino: Lungsod ng Sorsogon), is a 3rd class component city and capital of the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 182,237 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('sorsogon_city') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-castilla animate__animated animate__fadeInUp">
                        <h2 class="">Castilla</h2>
                        <p class="">Officially the Municipality of Castilla, is a 3rd class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 60,635 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('castilla') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-pilar animate__animated animate__fadeInUp">
                        <h2 class="">Pilar</h2>
                        <p class="">Officially the Municipality of Pilar, is a 1st class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 75,793 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('pilar') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-donsol animate__animated animate__fadeInUp">
                        <h2 class="">Donsol</h2>
                        <p class="">Officially the Municipality of Donsol, (Central Bikol: Banwaan kan Donsol; Tagalog: Bayan ng Donsol) is a 3rd class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 50,281 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('donsol') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-prieto-diaz animate__animated animate__fadeInUp">
                        <h2 class="">Prieto Diaz</h2>
                        <p class="">Officially the Municipality of Prieto Diaz, is a 5th class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 22,644 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('prieto_diaz') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-gubat animate__animated animate__fadeInUp">
                        <h2 class="">Gubat</h2>
                        <p class="">Officially the Municipality of Gubat (Gubatnon: Bungto san Gubat; Waray: Bungto han Gubat, Tagalog: Bayan ng Gubat), is a 2nd class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 60,294 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('gubat') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-barcelona animate__animated animate__fadeInUp">
                        <h2 class="">Barcelona</h2>
                        <p class="">Officially the Municipality of Barcelona (Waray Sorsogon: Bungto san Barcelona; Waray: Bungto han Barcelona, Tagalog: Bayan ng Barcelona), is a 5th class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 20,987 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('barcelona') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-bulusan animate__animated animate__fadeInUp">
                        <h2 class="">Bulusan</h2>
                        <p class="">A 5th class town in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 23,932 in 5,747 households.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('bulusan') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-sta-magdalena animate__animated animate__fadeInUp">
                        <h2 class="">Sta. Magdalena</h2>
                        <p class="">Officially the Municipality of Santa Magdalena (Waray Sorsogon: Bungto san Santa Magdalena; Waray: Bungto han Santa Magdalena, Tagalog: Bayan ng Santa Magdalena), is a 5th class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 17,096 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('sta_magdalena') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-matnog animate__animated animate__fadeInUp">
                        <h2 class="">Matnog</h2>
                        <p class="">Officially the Municipality of Matnog (Waray Sorsogon: Bungto san Matnog; Waray: Bungto han Matnog, Tagalog: Bayan ng Matnog), is a 3rd class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 41,989 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('matnog') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-bulan animate__animated animate__fadeInUp">
                        <h2 class="">Bulan</h2>
                        <p class="">Officially the Municipality of Bulan, is a 1st class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 105,190 people, making it the most populated town in the province.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('bulan') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-irosin animate__animated animate__fadeInUp">
                        <h2 class="">Irosin</h2>
                        <p class="">Officially the Municipality of Irosin (Waray Sorsogon: Bungto san Irosin; Waray: Bungto han Irosin, Tagalog: Bayan ng Irosin), is a 2nd class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 59,267 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('irosin') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-magallanes animate__animated animate__fadeInUp">
                        <h2 class="">Magallanes</h2>
                        <p class="">Officially the Municipality of Magallanes, is a 2nd class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 37,411 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('magallanes') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-juban animate__animated animate__fadeInUp">
                        <h2 class="">Juban</h2>
                        <p class="">Officially the Municipality of Juban, is a 4th class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 35,297 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('juban') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>

                    <div class="details details-casiguran animate__animated animate__fadeInUp">
                        <h2 class="">Casiguran</h2>
                        <p class="">Officially the Municipality of Casiguran, is a 4th class municipality in the province of Sorsogon, Philippines. According to the 2020 census, it has a population of 35,602 people.</p>
                        <div class="d-flex gap-3 mt-2">
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-building-house'></i>
                                    26 Establishments
                                </span>
                            </div>
                            <div class="date-wpr">
                                <span class="day">
                                    <i class='bx bxs-map'></i>
                                    4 Tourist Spots
                                </span>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="{{ route('casiguran') }}" type="button" class="btn-hero">
                                Explore
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('page-scripts')
        
    <script>

        $(document).ready(function(){

            $('.details-province').show();
            $('.details-sorsogon').hide();
            $('.details-castilla').hide();
            $('.details-pilar').hide();
            $('.details-donsol').hide();
            $('.details-prieto-diaz').hide();
            $('.details-gubat').hide();
            $('.details-barcelona').hide();
            $('.details-bulusan').hide();
            $('.details-sta-magdalena').hide();
            $('.details-matnog').hide();
            $('.details-bulan').hide();
            $('.details-irosin').hide();
            $('.details-magallanes').hide();
            $('.details-juban').hide();
            $('.details-casiguran').hide();

            $('.pin-sorsogon').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').show();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });
            $('.pin-donsol').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').show();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });

            $('.pin-pilar').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').show();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });

            $('.pin-castilla').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').show();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });

            $('.pin-prieto-diaz').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').show();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });

            $('.pin-gubat').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').show();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });
            
            $('.pin-barcelona').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').show();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });

            $('.pin-bulusan').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').show();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });

            $('.pin-sta-magdalena').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').show();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });

            $('.pin-matnog').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').show();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });

            $('.pin-irosin').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').show();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });

            $('.pin-bulan').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').show();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });

            $('.pin-casiguran').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').hide();
                $('.details-casiguran').show();
            });

            $('.pin-juban').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').hide();
                $('.details-juban').show();
                $('.details-casiguran').hide();
            });

            $('.pin-magallanes').on('click', function(){
                $('.details-province').hide();
                $('.details-sorsogon').hide();
                $('.details-castilla').hide();
                $('.details-pilar').hide();
                $('.details-donsol').hide();
                $('.details-prieto-diaz').hide();
                $('.details-gubat').hide();
                $('.details-barcelona').hide();
                $('.details-bulusan').hide();
                $('.details-sta-magdalena').hide();
                $('.details-matnog').hide();
                $('.details-bulan').hide();
                $('.details-irosin').hide();
                $('.details-magallanes').show();
                $('.details-juban').hide();
                $('.details-casiguran').hide();
            });

            $('.btn-video').on('click', function(){

                $('.promotional-wpr').css('display', 'flex');

            });

            $('.close').on('click', function(){

                $('.promotional-wpr').css('display', 'none');

            });

        });

    </script>

    @endsection

@endsection