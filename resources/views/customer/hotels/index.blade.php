@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Hotel Rooms')

@section('customPageCSS')
    <style>
        .description {
            display: -webkit-box;
            overflow : hidden;
            text-overflow: ellipsis;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical; 
            height: 50px;
        }
        span.fa-star
        {
            display: inline-block;
            color: gray;
        }
        span.checked
        {
            display: inline-block;
            color:#ffbc00
        }
        #hotelDetails>.fa-star
        {
            display: inline-block;
            color: gray;
            font-size: 30px;
        }
        #hotelDetails>.checked{
            display: inline-block;
            font-size: 30px;
            color:#ffbc00
        }

    </style>
@endsection

@section('content')
<!-- BreadCrumb Starts -->  
<section class="breadcrumb-main pb-20 pt-14" style="background-image: url(/customer/images/bg/bg1.jpg);">
    <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url(/customer/images/shape8.png);"></div>
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center">
                <h1 class="mb-3">@if($rooms['hotel']!=null) {{ $rooms['hotel']['hotelName'] }} @else {{ $masaya->translate('Hotels') }} @endif</h1>
                <nav aria-label="breadcrumb" class="d-block">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">{{ $masaya->translate('Home') }}</a></li>
                        @if ($rooms['hotel']!=null)
                        <li class="breadcrumb-item active" aria-current="page">{{$rooms['hotel']['hotelName']}}</li>
                        @else
                        <li class="breadcrumb-item active" aria-current="page"> {{ $masaya->translate('Hotels') }}</li>
                        @endif
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="dot-overlay"></div>
</section>
<section class="about-us p-0">
    <div class="container">
        <div class="about-image-box">
            <div class="row d-flex align-items-center justify-content-between">
                <div class="col-lg-12 mb-4 pe-lg-4">
                   <!-- form main starts -->
                    <div class="form-main">
                        <div class="section-shape section-shape1 top-0" style="background-image: url(images/shape8.png);"></div>
                        <div class="container">
                            <div class="row align-items-center form-content rounded position-relative ms-5 me-5">
                                <div class="col-lg-2 p-0">
                                    <h4 class="form-title1 text-center p-4 py-5 white bg-theme mb-0 rounded-start d-lg-flex align-items-center"><i class="icon-location-pin fs-1 me-1"></i> {{ $masaya->translate('Find Places') }}</h4>
                                </div>
                                <div class="col-lg-10 px-4">
                                    <form action="/search" method="POST" id="searchForm">
                                    @csrf
                                    <div class="form-content-in d-lg-flex align-items-center">
                                        <div class="form-group me-2">
                                            <div class="input-box">
                                                <select class="niceSelect" name="searchType">
                                                    <option value="hotel">{{ $masaya->translate('Hotel') }}</option>
                                                    <option value="tours">{{ $masaya->translate('Tours') }}</option>
                                                </select>
                                            </div>                            
                                        </div>
                                        <div class="form-group me-2">
                                            <input type="text" list="hotels" name="hotelName" id="hotelName" placeholder="{{ $masaya->translate('Search Hotels') }}">
                                            <datalist id="hotels">
                                                @inject('masaya', 'App\Services\MasayaServices')
                                                @foreach ($masaya->hotels() as $hotel)
                                                    <option value="{{ $hotel['hotelName'] }}">{{ $hotel['address'] }} {{ $hotel['city'] }}, {{ $hotel['country'] }}</option>
                                                @endforeach
                                            </datalist>
                                        </div>
                                        <div class="form-group mb-0 text-center">
                                            <button type="submit" class="nir-btn w-100" onclick="search()"><i class="fa fa-search mr-2"></i> {{ $masaya->translate('Search Now') }}</button>
                                        </div>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-overlay"></div>
</section>
<!-- BreadCrumb Ends --> 
@if ($hotelId!=null)
<div class="gallery pb-0 pt-6">
    <div class="container">
        <div class="section-title mb-6 text-center w-100 mx-auto">
            <h4 class="mb-1 theme1">{{ $rooms['hotel']['hotelName'] }}</h4>
            <h2 class="mb-1">{{ $rooms['hotel']['hotelName'] }} <span class="theme">{{ $masaya->translate('Gallery') }}</span></h2>
            <p>{{ $masaya->translate('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.') }}</p>
        </div>
        <div class="row blog-main">
            @php $ctr = 0; @endphp
            @foreach ($rooms['hotel']['hotel_image'] as $image)
                <div class="row">
                {{-- @if($ctr == 0)
                <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12 mansonry-item">
                    <div class="gallery-item mb-4 rounded overflow-hidden">
                        <div class="gallery-image">
                            <img src="{{ Storage::url($image['imagePath']) }}" alt="image" style="height: 330px">
                            <div class="overlay"></div>
                        </div>
                    </div>
                </div> --}}
                @if ($ctr <= 7)
                    <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12 mansonry-item">
                        <div class="gallery-item mb-4 rounded overflow-hidden">
                            <div class="gallery-image">
                                <img src="{{ Storage::url($image['imagePath']) }}" alt="image" style="height: 150px">
                                <div class="overlay"></div>
                            </div>
                            @if ($ctr == 6)
                            <div class="gallery-content">
                                <h5 class="white text-center position-absolute bottom-0 pb-4 left-50 mb-0 w-100">{{ $masaya->translate('See more photos') }}</h5>
                                <ul>
                                    <li><a href="images/trending/trending6.jpg" data-lightbox="gallery" data-title="Title"><i class="fa fa-eye"></i></a></li>
                                    {{-- <li><a href="#"><i class="fa fa-link"></i></a></li> --}}
                                </ul>
                            </div>
                            @endif
                        </div>
                    </div>
                @endif
                </div>
                @php $ctr++; @endphp
            @endforeach
        </div> 
    </div>
</div>
<section class="about-us pt-6">
    <div class="container">
        <div class="about-image-box">
            <div class="row d-flex align-items-center justify-content-between">
                <div class="col-lg-12 ps-4">
                    <div class="about-content text-center text-lg-start">
                        <h4 class="theme d-inline-block mb-0">{{ $masaya->translate('Get To Know Us') }}</h4>
                        <div class="rating" id="hotelDetails">
                            <h2 class="border-b mb-2 pb-1">{{ $rooms['hotel']['hotelName'] }}</h2>
                            <span class="fa fa-star @if($rooms['hotel']['starRating'] >= 1) {{ "checked" }} @endif"></span>
                            <span class="fa fa-star @if($rooms['hotel']['starRating'] >= 2) {{ "checked" }} @endif"></span>
                            <span class="fa fa-star @if($rooms['hotel']['starRating'] >= 3) {{ "checked" }} @endif"></span>
                            <span class="fa fa-star @if($rooms['hotel']['starRating'] >= 4) {{ "checked" }} @endif"></span>
                            <span class="fa fa-star @if($rooms['hotel']['starRating'] >= 5) {{ "checked" }} @endif"></span>
                        </div>
                        <h5 class="border-b mb-2 pb-1">{{ $rooms['hotel']['address'] }} {{ $rooms['hotel']['city'] }}, {{ $rooms['hotel']['country'] }}</h5>
                        <p class="border-b mb-2 pb-2">{{ $rooms['hotel']['description'] }}</p>
                    </div>
                    <div class="about-listing">
                        <ul class="d-flex justify-content-between">
                            @php $ctr = 0; @endphp
                            @foreach ($rooms['hotel']['hotel_facility'] as $facility)
                                @if ($ctr <= 2 && $facility['isHighlight'] == 1)   
                                    <li>{{ $facility['facility']['facility'] }}</li>
                                    {{-- <li><i class="{{$facility['facility']['icon']}} theme"></i>  {{ $facility['facility']['facility'] }}</li> --}}
                                @endif
                                @php $ctr++; @endphp
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row d-flex align-items-center justify-content-between py-10">
                <div class="col-lg-12">
                    <div class="counter-main w-100 float-start z-index3 position-relative">
                        <div class="counter p-4 pb-0 box-shadow bg-white rounded mt-minus">
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-6 mb-4">
                                    <div class="counter-item border-end pe-4">
                                        <div class="counter-content">
                                            <h2 class="value mb-0 theme">20,000</h2>
                                            <span class="m-0">{{ $masaya->translate('Monthly Sales') }}</span>
                                        </div>
                                    </div>    
                                </div>

                                <div class="col-lg-4 col-md-4 col-sm-6 mb-4">
                                    <div class="counter-item border-end pe-4">
                                        <div class="counter-content">
                                            <h2 class="value mb-0 theme">{{ $hotelRoomCount }}</h2>
                                            <span class="m-0">{{ $masaya->translate('Rooms') }}</span>
                                        </div>
                                    </div>    
                                </div>

                                <div class="col-lg-4 col-md-4 col-sm-6 mb-4">
                                    <div class="counter-item border-end pe-4">
                                        <div class="counter-content">
                                            <h2 class="value mb-0 theme">850</h2>
                                            <span class="m-0">{{ $masaya->translate('Happy Customers') }}</span>
                                        </div>
                                    </div>    
                                </div>
                            </div>
                        </div> 
                    </div>
                    <!-- End Counter -->
                </div>
            </div>
        </div>
    </div>
    <div class="white-overlay"></div>
</section>
@endif
<!-- top Destination starts -->
<section class="trending pt-6 pb-0 bg-lgrey">
    <div class="container">
        <div class="section-title mb-6 text-center w-100 mx-auto">
           @if ($rooms['hotel']!=null)
            <h4 class="mb-1 theme1">{{ $masaya->translate('What we offer') }}</h4>
            <h2 class="mb-1">{{ $rooms['hotel']['hotelName'] }} <span class="theme">{{ $masaya->translate('Rooms') }}</span></h2>
            <p>{{ $masaya->translate('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.') }}</p>
           @endif
        </div>
        <div class="list-results d-flex align-items-center justify-content-between">
            <div class="list-results-sort">
                <p class="m-0">{{ $masaya->translate('Showing') }} 1-@if($count > 9) {{ "9" }} @else {{ $count }} @endif {{ $masaya->translate('of') }} {{ $count }} {{ $masaya->translate('results') }}</p>
            </div>
            <div class="click-menu d-flex align-items-center justify-content-between">
                {{-- <div class="change-list me-2"><a href="tour-list.html"><i class="fa fa-bars rounded"></i></a></div>
                <div class="change-grid f-active me-2"><a href="tour-grid.html"><i class="fa fa-th rounded"></i></a></div> --}}
                @if ($rooms['hotel']!=null)
                <a href="/hotelRooms/{{ Crypt::encryptString($hotelId) }}" class="nir-btn white">{{ $masaya->translate('Clear Filter') }}</a>&nbsp;
                @else
                <a href="/hotelRooms" class="nir-btn white">{{ $masaya->translate('Clear Filter') }}</a>&nbsp;
                @endif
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

        <div class="row flex-row-reverse">
            <div class="@if($hotelId==null) {{ "col-lg-8" }} @else {{"col-lg-12"}} @endif">
                <div class="row">
                    @foreach ($rooms['rooms'] as $room)
                    <div class=" @if($hotelId==null) {{ "col-lg-6 col-md-8 " }} @else {{"col-lg-4 col-md-6"}} @endif mb-4">
                        <div class="trend-item rounded box-shadow">
                            @if ($hotelId!=null)
                                <a href="/hotelRooms/details/{{ Crypt::encryptString($room['roomTypeId']) }}">
                            @else
                                <a href="/hotelRooms/{{ Crypt::encryptString($room['hotelId']) }}">
                            @endif
                                <div class="trend-image position-relative">
                                    <img src="{{ Storage::url($room['room_type']['room_image'][0]['imagePath']) }}" alt="image" class="" style="height: 240px">
                                    <div class="color-overlay"></div>
                                </div>
                            </a>
                            <div class="trend-content p-4 pt-5 position-relative" style="heigh: 300px">
                                @if ($room['discountRateId'] > 0)
                                    <div class="trend-meta bg-theme white px-3 py-2 rounded">
                                        <div class="entry-author">
                                            {{-- <link rel="icon" type="image/png" href="/customer/images/promo-code.png" /> --}}
                                            <span class="fw-bold"> {{ $room['discount_rate']['rate'] }}% OFF</span>
                                        </div>
                                    </div>
                                @endif
                                @if ($rooms['hotel']!=null)
                                <div class="row">
                                    <div class="col-md-3 offset-md-9">
                                        <a href="">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
                                            <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15"/>
                                        </svg>
                                        </a>&nbsp;
                                        <a href="/hotelRooms/details/{{ Crypt::encryptString($room['roomTypeId']) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">
                                                <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                @endif
                                <h6 class="theme mb-1">{{ $room['hotel']['city'] }}, {{ $room['hotel']['country'] }}</h6>
                                <h3 class="theme mb-1"><i class="flaticon-location-pin"></i>{{ $room['hotel']['hotelName'] }}</h3>
                                <h5 class="mb-1"><a href="/hotelRooms/details/{{ Crypt::encryptString($room['roomTypeId']) }}">{{ $room['room_type']['type'] }}</a></h5>
                                {{-- @if ($room['room_type']['room_amenity'])
                                    @php $ctr = 0; @endphp
                                    @foreach ($room['room_type']['room_amenity'] as $amenity)
                                        @if ($ctr <= 2 && $amenity['isHighlight'] == 1)
                                            <small><i class="{{$amenity['amenity']['icon']}} theme"></i> {{$amenity['amenity']['amenity']}}</small>&nbsp;
                                        @endif
                                        @php $ctr++;@endphp
                                    @endforeach
                                    <br>
                                @else
                                <br>
                                @endif --}}
                                <small class="mb-1">{{ $room['room_type']['adultMax'] }} {{ $masaya->translate('Adults') }}</small>
                                <div class="rating-main d-flex align-items-center pb-2">
                                    @if ($rooms['hotel']!=null)
                                        <div class="rating">
                                            <span class="fa fa-star @if($rooms['hotel']['starRating'] >= 1) {{ "checked" }} @endif"></span>
                                            <span class="fa fa-star @if($rooms['hotel']['starRating'] >= 2) {{ "checked" }} @endif"></span>
                                            <span class="fa fa-star @if($rooms['hotel']['starRating'] >= 3) {{ "checked" }} @endif"></span>
                                            <span class="fa fa-star @if($rooms['hotel']['starRating'] >= 4) {{ "checked" }} @endif"></span>
                                            <span class="fa fa-star @if($rooms['hotel']['starRating'] >= 5) {{ "checked" }} @endif"></span>
                                        </div>
                                        {{-- <span class="ms-2">{{ $rooms['hotel']['starRating'] }}-Star Hotel</span> --}}
                                    @else
                                        <div class="rating">
                                            <span class="fa fa-star @if($room['hotel']['starRating'] >= 1) {{ "checked" }} @endif"></span>
                                            <span class="fa fa-star @if($room['hotel']['starRating'] >= 2) {{ "checked" }} @endif"></span>
                                            <span class="fa fa-star @if($room['hotel']['starRating'] >= 3) {{ "checked" }} @endif"></span>
                                            <span class="fa fa-star @if($room['hotel']['starRating'] >= 4) {{ "checked" }} @endif"></span>
                                            <span class="fa fa-star @if($room['hotel']['starRating'] >= 5) {{ "checked" }} @endif"></span>
                                        </div>
                                        {{-- <span class="ms-2">{{ $room['hotel']['starRating'] }}-Star Hotel</span> --}}
                                    @endif
                                </div>
                                <p class="description border-b pb-2 mb-2 overflow-hidden">{{ $room['room_type']['description'] }}</p>
                                <div class="entry-meta">
                                    <div class="entry-author d-flex align-items-center" style="height: 60px !important">
                                        @if ($room['discountRateId'] > 0)
                                        @php
                                            $discountPrice = $room['sellingPrice'] - ($room['sellingPrice'] * ($room['discount_rate']['rate']/100));
                                        @endphp
                                        <p>
                                            
                                        </p>
                                        <p class="mb-0"><span class="theme fw-bold fs-5">₱{{ number_format($discountPrice, 2, '.', ',') }} </span><br>
                                            <small><strike>₱{{ number_format($room['sellingPrice'], 2, '.', ',') }}</strike> {{ $room['discount_rate']['rate'] }}% OFF</small>
                                            | Per Stay
                                        </p>
                                        @else
                                        <p class="mb-0"><span class="theme fw-bold fs-5">{{ Session::get('currency') ? Session::get('currency') : 'PHP' }} {{ $masaya->convert($room['sellingPrice']) }}</span> | Per Stay</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            
                </div>
                @if($count > 9)
                <div class="col-lg-12">
                    <div class="text-center">
                        <a href="#" class="nir-btn">{{ $masaya->translate('Load More') }} <i class="fa fa-long-arrow-alt-right"></i></a>
                    </div>
                </div>
                @endif
            </div>


            @if ($hotelId==null)
            <div class="col-lg-4 pe-lg-4">
                <div class="sidebar-sticky">
                    @if ($rooms['hotel']!=null)
                    <form action="/hotelRooms/{{ Crypt::encryptString($rooms['hotel']['id']) }}" method="GET" id="sideSearchForm">
                    @else
                    <form action="/hotelRooms" method="GET" id="sideSearchForm">
                    @endif
                    @csrf
                        <div class="list-sidebar">
                            @if ($rooms['hotel']==null)
                            <div class="sidebar-item mb-4">
                                <h3 class="">{{ $masaya->translate('Property Type') }}</h3>
                                <ul class="sidebar-category1">
                                    @foreach ($propertyTypes['propertyTypes'] as $propertyType)
                                    <li><input type="checkbox" name="propertyType[]" onclick="submitSearch()" value=" {{ $propertyType['id'] }}" @if(!empty(Request::get('propertyType')) && in_array($propertyType['id'], Request::get('propertyType')) == 1) {{ "checked" }} @endif>  {{ $masaya->translate($propertyType['propertyType']) }} <span class="float-end">{{ $propertyType['count'] }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            {{-- <div class="sidebar-item mb-4">
                                <h3 class="">Features and Amenities</h3>
                                <ul class="sidebar-category1">
                                    @php $ctr = 0; @endphp
                                    @foreach ($amenities['amenities'] as $amenity)
                                    <li><input type="checkbox" name="amenity[]" onclick="submitSearch()" value=" {{ $amenity['id'] }}" @if(!empty(Request::get('amenity')) && in_array($amenity['id'], Request::get('amenity')) == 1) {{ "checked" }} @endif>  {{ $amenity['amenity'] }} <span class="float-end">{{ $amenity['count'] }}</span></li>
                                    @php $ctr++; @endphp
                                    @endforeach
                                </ul>
                            </div> --}}

                            @if ($rooms['hotel'] == null)
                            <div class="sidebar-item mb-4">
                                <h3 class="">{{ $masaya->translate('Facilities and Services') }}</h3>
                                <ul class="sidebar-category1">
                                    @foreach ($facilities['facilities'] as $facility)
                                    <li><input type="checkbox" name="facility[]" onclick="submitSearch()" value="{{ $facility['id'] }}" @if(!empty(Request::get('facility')) && in_array($facility['id'], Request::get('facility')) == 1) {{ "checked" }} @endif> {{ $masaya->translate($facility['facility']) }} <span class="float-end">{{ $facility['count'] }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
    <!-- top Destination ends -->
@endsection

@section('customPageJS')
    <script>
        function search()
        {
            document.getElementById('searchForm').submit()
        }

        function submitSearch()
        {
            document.getElementById('sideSearchForm').submit()
        }
    </script>
@endsection