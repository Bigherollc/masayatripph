@inject('masaya', 'App\Services\MasayaServices')
<div class="card">
    <div class="card-header">
        <h5>{{ $masaya->translate('Bookings') }}</h5>
    </div>
    <div class="card-body">
       <!-- top Destination starts -->
        <section class="trending pt-6 pb-0 bg-lgrey">
            <div class="container">
                <div class="row flex-row-reverse">
                    <div class="col-lg-8">
                        <div class="list-results d-flex align-items-center justify-content-between">
                            <div class="list-results-sort">
                                <p class="m-0">{{ $masaya->translate('Showing') }} 1-5 {{ $masaya->translate('of') }} 80 {{ $masaya->translate('results') }}</p>
                            </div>
                            <div class="click-menu d-flex align-items-center justify-content-between">
                                <div class="change-list f-active me-2"><a href="tour-list.html"><i class="fa fa-bars rounded"></i></a></div>
                                <div class="change-grid me-2"><a href="tour-grid.html"><i class="fa fa-th rounded"></i></a></div>
                                <div class="sortby d-flex align-items-center justify-content-between ml-2">
                                    <select class="niceSelect">
                                        <option value="1" >{{ $masaya->translate('Sort By') }}</option>
                                        <option value="2">{{ $masaya->translate('Average rating') }}</option>
                                        <option value="3">{{ $masaya->translate('Price: low to high') }}</option>
                                        <option value="4">{{ $masaya->translate('Price: high to low') }}</option>
                                    </select> 
                                </div>
                            </div>
                        </div>

                        <div class="destination-list">
                            <div class="trend-full bg-white rounded box-shadow overflow-hidden p-4 mb-4">
                                <div class="row">
                                    <div class="col-lg-4 col-md-3">
                                    <div class="trend-item2 rounded">
                                            <a href="tour-single.html" style="background-image: url(images/destination/destination17.jpg);"></a>
                                            <div class="color-overlay"></div>
                                        </div> 
                                    </div>
                                    <div class="col-lg-5 col-md-6">
                                        <div class="trend-content position-relative text-md-start text-center">
                                            <small>6+ Hours | Full Day Tours</small>
                                            <h3 class="mb-1"><a href="tour-single.html">Leeds Castle, Cliffs Of Dover</a></h3>
                                            <h6 class="theme mb-0"><i class="icon-location-pin"></i> Croatia</h6>
                                            <p class="mt-4 mb-0">Taking Safety Measures <br><a href="#"><span class="theme"> Free cancellation</span></a></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="trend-content text-md-end text-center">
                                            <div class="rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                            <small>200 Reviews</small>
                                            <div class="trend-price my-2">
                                                <span class="mb-0">From</span>
                                                <h3 class="mb-0">{{ Session::get('currency') ? Session::get('currency') : 'PHP' }} {{ $masaya->convert(7000.00) }}</h3>
                                                <small>Per Adult</small>
                                            </div>
                                            <a href="tour-single.html" class="nir-btn">View Detail</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="trend-full bg-white rounded box-shadow overflow-hidden p-4 mb-4">
                                <div class="row">
                                    <div class="col-lg-4 col-md-3">
                                    <div class="trend-item2 rounded">
                                            <a href="tour-single.html" style="background-image: url(images/destination/destination15.jpg);"></a>
                                            <div class="color-overlay"></div>
                                        </div> 
                                    </div>
                                    <div class="col-lg-5 col-md-6">
                                        <div class="trend-content position-relative text-md-start text-center">
                                            <small>6+ Hours | Full Day Tours</small>
                                            <h3 class="mb-1"><a href="tour-single.html">Adriatic Adventure–Zagreb To Athens</a></h3>
                                            <h6 class="theme mb-0"><i class="icon-location-pin"></i> Greece</h6>
                                            <p class="mt-4 mb-0">Taking Safety Measures <br><a href="#"><span class="theme"> Free cancellation</span></a></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="trend-content text-md-end text-center">
                                            <div class="rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                            <small>200 Reviews</small>
                                            <div class="trend-price my-2">
                                                <span class="mb-0">From</span>
                                                <h3 class="mb-0">{{ Session::get('currency') ? Session::get('currency') : 'PHP' }} {{ $masaya->convert(9000.00) }}</h3>
                                                <small>Per Adult</small>
                                            </div>
                                            <a href="tour-single.html" class="nir-btn">View Detail</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="trend-full bg-white rounded box-shadow overflow-hidden p-4 mb-4">
                                <div class="row">
                                    <div class="col-lg-4 col-md-3">
                                    <div class="trend-item2 rounded">
                                            <a href="tour-single.html" style="background-image: url(images/destination/destination11.jpg);"></a>
                                            <div class="color-overlay"></div>
                                        </div> 
                                    </div>
                                    <div class="col-lg-5 col-md-6">
                                        <div class="trend-content position-relative text-md-start text-center">
                                            <small>6+ Hours | Full Day Tours</small>
                                            <h3 class="mb-1"><a href="tour-single.html">The Spanish Riviera Cost Bay</a></h3>
                                            <h6 class="theme mb-0"><i class="icon-location-pin"></i> Spain</h6>
                                            <p class="mt-4 mb-0">Taking Safety Measures <br><a href="#"><span class="theme"> Free cancellation</span></a></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="trend-content text-md-end text-center">
                                            <div class="rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                            <small>200 Reviews</small>
                                            <div class="trend-price my-2">
                                                <span class="mb-0">From</span>
                                                <h3 class="mb-0">{{ Session::get('currency') ? Session::get('currency') : 'PHP' }} {{ $masaya->convert(9000.00) }}</h3>
                                                <small>Per Adult</small>
                                            </div>
                                            <a href="tour-single.html" class="nir-btn">View Detail</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="trend-full bg-white rounded box-shadow overflow-hidden p-4 mb-4">
                                <div class="row">
                                    <div class="col-lg-4 col-md-3">
                                    <div class="trend-item2 rounded">
                                            <a href="tour-single.html" style="background-image: url(images/destination/destination12.jpg);"></a>
                                            <div class="color-overlay"></div>
                                        </div> 
                                    </div>
                                    <div class="col-lg-5 col-md-6">
                                        <div class="trend-content position-relative text-md-start text-center">
                                            <small>6+ Hours | Full Day Tours</small>
                                            <h3 class="mb-1"><a href="tour-single.html">Adriatic Adventure–Zagreb To Athens</a></h3>
                                            <h6 class="theme mb-0"><i class="icon-location-pin"></i> Greece</h6>
                                            <p class="mt-4 mb-0">Taking Safety Measures <br><a href="#"><span class="theme"> Free cancellation</span></a></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="trend-content text-md-end text-center">
                                            <div class="rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                            <small>200 Reviews</small>
                                            <div class="trend-price my-2">
                                                <span class="mb-0">From</span>
                                                <h3 class="mb-0">{{ Session::get('currency') ? Session::get('currency') : 'PHP' }} {{ $masaya->convert(9000.00) }}</h3>
                                                <small>Per Adult</small>
                                            </div>
                                            <a href="tour-single.html" class="nir-btn">View Detail</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="trend-full bg-white rounded box-shadow overflow-hidden p-4 mb-4">
                                <div class="row">
                                    <div class="col-lg-4 col-md-3">
                                    <div class="trend-item2 rounded">
                                            <a href="tour-single.html" style="background-image: url(images/destination/destination13.jpg);"></a>
                                            <div class="color-overlay"></div>
                                        </div> 
                                    </div>
                                    <div class="col-lg-5 col-md-6">
                                        <div class="trend-content position-relative text-md-start text-center">
                                            <small>6+ Hours | Full Day Tours</small>
                                            <h3 class="mb-1"><a href="tour-single.html">Highlights scenery of Vietnam</a></h3>
                                            <h6 class="theme mb-0"><i class="icon-location-pin"></i> Vietnam</h6>
                                            <p class="mt-4 mb-0">Taking Safety Measures <br><a href="#"><span class="theme"> Free cancellation</span></a></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="trend-content text-md-end text-center">
                                            <div class="rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                            <small>200 Reviews</small>
                                            <div class="trend-price my-2">
                                                <span class="mb-0">From</span>
                                                <h3 class="mb-0">{{ Session::get('currency') ? Session::get('currency') : 'PHP' }} {{ $masaya->convert(9000.00) }}0</h3>
                                                <small>Per Adult</small>
                                            </div>
                                            <a href="tour-single.html" class="nir-btn">View Detail</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="trend-full bg-white rounded box-shadow overflow-hidden p-4 mb-4">
                                <div class="row">
                                    <div class="col-lg-4 col-md-3">
                                    <div class="trend-item2 rounded">
                                            <a href="tour-single.html" style="background-image: url(images/destination/destination10.jpg);"></a>
                                            <div class="color-overlay"></div>
                                        </div> 
                                    </div>
                                    <div class="col-lg-5 col-md-6">
                                        <div class="trend-content position-relative text-md-start text-center">
                                            <small>6+ Hours | Full Day Tours</small>
                                            <h3 class="mb-1"><a href="tour-single.html">The Spanish Riviera Cost Bay</a></h3>
                                            <h6 class="theme mb-0"><i class="icon-location-pin"></i> Spain</h6>
                                            <p class="mt-4 mb-0">Taking Safety Measures <br><a href="#"><span class="theme"> Free cancellation</span></a></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="trend-content text-md-end text-center">
                                            <div class="rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                            <small>200 Reviews</small>
                                            <div class="trend-price my-2">
                                                <span class="mb-0">From</span>
                                                <h3 class="mb-0">{{ Session::get('currency') ? Session::get('currency') : 'PHP' }} {{ $masaya->convert(9000.00) }}</h3>
                                                <small>Per Adult</small>
                                            </div>
                                            <a href="tour-single.html" class="nir-btn">View Detail</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="trend-full bg-white rounded box-shadow overflow-hidden p-4 mb-4">
                                <div class="row">
                                    <div class="col-lg-4 col-md-3">
                                    <div class="trend-item2 rounded">
                                            <a href="tour-single.html" style="background-image: url(images/destination/destination14.jpg);"></a>
                                            <div class="color-overlay"></div>
                                        </div> 
                                    </div>
                                    <div class="col-lg-5 col-md-6">
                                        <div class="trend-content position-relative text-md-start text-center">
                                            <small>6+ Hours | Full Day Tours</small>
                                            <h3 class="mb-1"><a href="tour-single.html">Empire Prestige Causeway Bay</a></h3>
                                            <h6 class="theme mb-0"><i class="icon-location-pin"></i> Egypt</h6>
                                            <p class="mt-4 mb-0">Taking Safety Measures <br><a href="#"><span class="theme"> Free cancellation</span></a></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="trend-content text-md-end text-center">
                                            <div class="rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                            <small>200 Reviews</small>
                                            <div class="trend-price my-2">
                                                <span class="mb-0">From</span>
                                                <h3 class="mb-0">{{ Session::get('currency') ? Session::get('currency') : 'PHP' }} {{ $masaya->convert(9000.00) }}</h3>
                                                <small>Per Adult</small>
                                            </div>
                                            <a href="tour-single.html" class="nir-btn">View Detail</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                <a href="#" class="nir-btn">{{ $masaya->translate('Load More') }} <i class="fa fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>  
                    </div>
                    <div class="col-lg-4 pe-lg-4">
                        <div class="sidebar-sticky">
                            <div class="list-sidebar">
                                <div class="sidebar-item mb-4">
                                    <h3 class="">{{ $masaya->translate('Categories Type') }}</h3>
                                    <ul class="sidebar-category1">
                                        <li><input type="checkbox" checked> {{ $masaya->translate('Tours') }} <span class="float-end">92</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('Attractions') }} <span class="float-end">22</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('Day Trips') }} <span class="float-end">35</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('Outdoor Activities') }} <span class="float-end">41</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('Concert & Show') }} <span class="float-end">11</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('Indoor') }} <span class="float-end">61</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('Sight Seeing') }} <span class="float-end">18</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('Travels') }} <span class="float-end">88</span></li>
                                    </ul>
                                </div>

                                <div class="sidebar-item mb-4">
                                    <h3 class="">{{ $masaya->translate('Duration Type') }}</h3>
                                    <ul class="sidebar-category1">
                                        <li><input type="checkbox" checked> {{ $masaya->translate('up to 1 hour') }} <span class="float-end">92</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('1 to 2 hour') }} <span class="float-end">22</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('2 to 4 hour') }} <span class="float-end">35</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('4 to 8 hour') }} <span class="float-end">41</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('8 hour to 1 Day') }} <span class="float-end">11</span></li>
                                        <li><input type="checkbox"> {{ $masaya->translate('1 Day to 2 Days') }} <span class="float-end">61</span></li>
                                    </ul>
                                </div>

                                <div class="sidebar-item mb-4">
                                    <h3 class="">{{ $masaya->translate('Duration Type') }}</h3>
                                    <div class="range-slider mt-0">
                                        <p class="text-start mb-2">{{ $masaya->translate('Price Range') }}</p>
                                        <div data-min="0" data-max="2000" data-unit="$" data-min-name="min_price" data-max-name="max_price" class="range-slider-ui ui-slider ui-slider-horizontal ui-widget ui-widget-content ui-corner-all" aria-disabled="false">
                                            <span class="min-value">0 $</span> 
                                            <span class="max-value">20000 $</span>
                                            <div class="ui-slider-range ui-widget-header ui-corner-all full" style="left: 0%; width: 100%;"></div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>

                                <div class="sidebar-item">
                                    <h3>{{ $masaya->translate('Related Destinations') }}</h3>
                                    <div class="sidebar-destination">
                                        <div class="row about-slider">
                                            <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                                                <div class="trend-item1">
                                                    <div class="trend-image position-relative rounded">
                                                        <img src="images/destination/destination17.jpg" alt="image">
                                                        <div class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                                            <div class="trend-content-title">
                                                                <h5 class="mb-0"><a href="tour-single.html" class="theme1">Italy</a></h5>
                                                                <h4 class="mb-0 white">Caspian Valley</h4>
                                                            </div>
                                                            <span class="white bg-theme p-1 px-2 rounded">18 Tours</span>
                                                        </div>
                                                        <div class="color-overlay"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                                                <div class="trend-item1">
                                                    <div class="trend-image position-relative rounded">
                                                        <img src="images/destination/destination14.jpg" alt="image">
                                                        <div class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                                            <div class="trend-content-title">
                                                                <h5 class="mb-0"><a href="tour-single.html" class="theme1">Tokyo</a></h5>
                                                                <h4 class="mb-0 white">Japan</h4>
                                                            </div>
                                                            <span class="white bg-theme p-1 px-2 rounded">21 Tours</span>
                                                        </div>
                                                        <div class="color-overlay"></div>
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
            </div>
        </section>
        <!-- top Destination ends -->
    </div>
</div>