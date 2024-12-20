@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Tours')

@section('content')
    @include('customer.components.comingSoon')
    <!-- BreadCrumb Starts -->
    {{-- <section class="breadcrumb-main pb-20 pt-14" style="background-image: url(/customer/images/bg/bg1.jpg);">
        <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url(/customer/images/shape8.png);"></div>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center">
                    <h1 class="mb-3">Tours</h1>
                    <nav aria-label="breadcrumb" class="d-block">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tours</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <div class="dot-overlay"></div>
    </section> --}}
    <!-- BreadCrumb Ends -->
    <!-- top Destination starts -->
    {{-- <section class="trending pt-6 pb-0 bg-lgrey">
        <div class="container">
            <div class="list-results d-flex align-items-center justify-content-between">
                <div class="list-results-sort">
<<<<<<< HEAD
<<<<<<< HEAD
<<<<<<< HEAD
<<<<<<< HEAD
                    <p class="m-0">Showing 1-@if ($travelPackages['count'] > 9)
                            {{ '9' }}
                        @else
                            {{ $travelPackages['count'] }}
                        @endif of {{ $travelPackages['count'] }} results</p>
=======
                    <p class="m-0">{{ $masaya->translate('Showing') }} 1-@if($travelPackages['count'] > 9) {{ "9" }} @else {{ $travelPackages['count'] }} @endif {{ $masaya->translate('of') }} {{ $travelPackages['count'] }} {{ $masaya->translate('results') }}</p>
>>>>>>> dc1fb51e (Language Translation and Currency Change)
=======
                    <p class="m-0">{{ $masaya->translate('Showing') }} 1-@if($travelPackages['count'] > 9) {{ "9" }} @else {{ $travelPackages['count'] }} @endif {{ $masaya->translate('of') }} {{ $travelPackages['count'] }} {{ $masaya->translate('results') }}</p>
>>>>>>> 545c03b6 (Language Translation and Currency Change)
=======
                    <p class="m-0">{{ $masaya->translate('Showing') }} 1-@if($travelPackages['count'] > 9) {{ "9" }} @else {{ $travelPackages['count'] }} @endif {{ $masaya->translate('of') }} {{ $travelPackages['count'] }} {{ $masaya->translate('results') }}</p>
>>>>>>> 4e4b9268 (Language Translation and Currency Change)
=======
                    <p class="m-0">{{ $masaya->translate('Showing') }} 1-@if($travelPackages['count'] > 9) {{ "9" }} @else {{ $travelPackages['count'] }} @endif {{ $masaya->translate('of') }} {{ $travelPackages['count'] }} {{ $masaya->translate('results') }}</p>
>>>>>>> 356aaccf6e043b15d32644579eaad5954b325914
                </div>
                <div class="click-menu d-flex align-items-center justify-content-between">

                    <div class="sortby d-flex align-items-center justify-content-between ml-2">
                        <select class="niceSelect">
                            <option value="1">Sort By</option>
                            <option value="2">Average rating</option>
                            <option value="3">Price: low to high</option>
                            <option value="4">Price: high to low</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($travelPackages['travelPackages'] as $travelPackage)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="trend-item rounded box-shadow">
                            <a href="/tour/details/{{ Crypt::encryptString($travelPackage['id']) }}">
                                <div class="trend-image position-relative">
                                    <img src="{{ Storage::url($travelPackage['image'][0]['imagePath']) }}" alt="image" class="" style="height: 300px">
                                    <div class="color-overlay"></div>
                                </div>
                            </a>
                            <div class="trend-content p-4 pt-5 position-relative">
                                <div class="trend-meta bg-theme white px-3 py-2 rounded">
                                    <div class="entry-author">
                                        <i class="icon-calendar"></i>
                                        <span class="fw-bold"> 9 Days Tours</span>
                                    </div>
                                </div>
                                <h5 class="theme mb-1"><i class="flaticon-location-pin"></i> {{ $travelPackage['country'] }}</h5>
                                <h3 class="mb-1"><a href="/tour/details/{{ Crypt::encryptString($travelPackage['id']) }}">{{ $travelPackage['city'] }}</a></h3>
                                <div class="rating-main d-flex align-items-center pb-2">
                                    <div class="rating">
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                    </div>
                                    <span class="ms-2">(12)</span>
                                </div>
                                <p class=" border-b pb-2 mb-2">{{ $travelPackage['packageDescription'] }}</p>
                                <div class="entry-meta">
                                    <div class="entry-author d-flex align-items-center">
                                        <p class="mb-0"><span class="theme fw-bold fs-5"> ₱{{ number_format($travelPackage['sellingPrice'], 2, '.', ',') }}</span> | {{ $travelPackage['noOfPax'] }} Pax
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if ($travelPackages['count'] > 9)
                    <div class="col-lg-12">
                        <div class="text-center">
                            <a href="#" class="nir-btn">Load More <i class="fa fa-long-arrow-alt-right"></i></a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section> --}}
    <!-- top Destination ends -->
@endsection
