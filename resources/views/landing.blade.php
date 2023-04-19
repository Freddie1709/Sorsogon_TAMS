@extends('layouts.landing')

@section('content')
    <div class="hero-banner">
        <div class="content">
            <div class="row">
                <div class="col-xl-4 left-pane d-flex align-items-center" style="">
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
                <div class="col-xl-8 right-pane" style="">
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
    </div>

    <div class="section-explore">
        <div class="content">
            <div class="section-explore2">
                <h2 class="section-heading">Explore</h2>
                <p class="">A toe of land with a striking volcanic topography and some little-known beaches, lakes, hot springs and waterfalls. The province is best known to tourists for the chance to snorkel with whale sharks off the coast near Donsol, but it’s also a great area for activities such as hiking and caving.</p>
            </div>
            <div class="row">
                <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 map-column" style="">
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
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 d-flex align-items-end prov-details" style="">
                    <div class="details details-province">
                        <h2 class="">The Province of Sorsogon</h2>
                        <p class="">Officially the Province of Sorsogon (Bikol: Probinsya kan Sorsogon; Waray: Probinsya han Sorsogon; Tagalog: Lalawigan ng Sorsogon), is a province in the Philippines located in the Bicol Region. It is the southernmost province in Luzon and is subdivided into fourteen municipalities (towns) and one city. Its capital is Sorsogon City (formerly the towns of Sorsogon and Bacon) and borders the province of Albay to the north.</p>
                    </div>

                    <div class="details-muni details-sorsogon animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-castilla animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-pilar animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-donsol animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-prieto-diaz animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-gubat animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-barcelona animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-bulusan animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-sta-magdalena animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-matnog animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-bulan animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-irosin animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-magallanes animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-juban animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

                    <div class="details-muni details-casiguran animate__animated animate__fadeInUp">
                        <div class="row">
                            <div class="d-flex justify-content-end">
                                <i class="bx bx-x details-close"></i>
                            </div>
                        </div>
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

            $('.details-close').on('click', function(){
                $('.details-province').css('display', 'block');
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-sorsogon').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'block');
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });
            $('.pin-donsol').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'block');
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-pilar').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'block');
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-castilla').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'block');
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-prieto-diaz').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'block');
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-gubat').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'block');
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });
            
            $('.pin-barcelona').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'block');
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-bulusan').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'block');
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-sta-magdalena').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'block');
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-matnog').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'block');
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-irosin').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'block');
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-bulan').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'block');
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-casiguran').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'block');
            });

            $('.pin-juban').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'none');;
                $('.details-juban').css('display', 'block');
                $('.details-casiguran').css('display', 'none');;
            });

            $('.pin-magallanes').on('click', function(){
                $('.details-province').css('display', 'none');;
                $('.details-sorsogon').css('display', 'none');;
                $('.details-castilla').css('display', 'none');;
                $('.details-pilar').css('display', 'none');;
                $('.details-donsol').css('display', 'none');;
                $('.details-prieto-diaz').css('display', 'none');;
                $('.details-gubat').css('display', 'none');;
                $('.details-barcelona').css('display', 'none');;
                $('.details-bulusan').css('display', 'none');;
                $('.details-sta-magdalena').css('display', 'none');;
                $('.details-matnog').css('display', 'none');;
                $('.details-bulan').css('display', 'none');;
                $('.details-irosin').css('display', 'none');;
                $('.details-magallanes').css('display', 'block');
                $('.details-juban').css('display', 'none');;
                $('.details-casiguran').css('display', 'none');;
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