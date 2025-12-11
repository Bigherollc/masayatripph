@extends('customer.components.layout')

@section('title', 'Masaya Trip - Dining')
@section('customPageCSS')
    <style>
        .headerBg {
            position: relative;
            background-image: url('https://wallpaper.forfun.com/fetch/f3/f33575d66100db4c3830ca1f53b1efa5.jpeg');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;

        }

        .headerBg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }


        .rating-main {
            position: relative;
            cursor: pointer;
            display: inline-block;
        }

        .tooltip-content {
            visibility: hidden;
            width: 200px;
            background-color: white;
            color: black;
            text-align: center;
            border-radius: 5px;
            font-size: 12px;
            padding: 16px;
            position: absolute;
            z-index: 1;
            text-align: start;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;

        }

        .rating-main:hover .tooltip-content {
            visibility: visible;
            opacity: 1;
        }

        .custom-truncated {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            text-overflow: ellipsis;
            white-space: normal;
        }

        .custom-font-h5 {
            font-weight: 500;
            font-size: 16px;
        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        .accordion-button:not(.collapsed) {
            background-color: transparent;
        }

        .accordion-button:hover,
        .accordion-button:focus {
            background-color: transparent;
            box-shadow: none;
        }

        .accordion-button {
            border: none;
        }

        .customInput {
            border: 1px solid #dcdcdc !important;
            height: 56.1px !important;
            display: flex;
            align-items: center;
        }

        .customInput:focus {
            border: 1px solid #F614CD !important;
            outline: none;
        }

        .transportation-icon {
            height: 1.5rem;
        }

        .filter-container {
            display: block;
            padding-right: 2px;
        }

        .custom-sm-card {
            font-size: 14px;
            background: #d7ffe2;
            color: #169100;
            padding: 1px 6px;
            border-radius: 6px;
        }
    </style>
@endsection
@section('content')
    <section class="trending pt-2">
        <div class="container">
            {{-- Search --}}
            <div class="border shadow-sm rounded bg-white px-4 py-5">
                <div class="row align-items-end g-2">
                    <div class="col-md-9 h-100 px-1">
                        <label for="location">Location</label>
                        <input id="location" name="location" value="{{ request('location') }}" class="form-control customSelect customInput rounded" list="datalistOptions" placeholder="eg: Manila">
                        {{-- Datalist can be populated dynamically later if needed --}}
                    </div>
                    {{-- <div class="col-md-5 h-100 px-1">
                        <div class="d-flex align-items-center mb-1 gap-2">
                            <label for="date" class="mb-0 lh-1">Choose Your Rental Period </label>
                            <div class="tooltip-main">
                                <svg class="theme" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    width="18">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                                </svg>
                                <div class="tooltip-content">
                                    <p>
                                        Rentals of less than 24 hours will still be counted as one whole
                                        day
                                    </p>
                                </div>
                            </div>

                        </div>
                        <input type="text" class="customInput " id="date" required
                            placeholder="Pickup Date & Time  - Drop-off Date & Time">
                    </div> --}}

                    <div class="col-md-3 h-100 px-1">
                        <div class="d-flex align-items-end h-100">
                            <form action="{{ route('customer.transportation.list') }}" method="GET" class="w-100">
                                <button type="submit" class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center rounded" style="height: 56.1px ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>
                                    <div class="ms-1">Search</div>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-8 col-lg-10 mb-md-0 p-3">
                    <div class="list-results-sort">
                        <p class="m-0">Showing {{ $transportations->firstItem() }}-{{ $transportations->lastItem() }} of {{ $transportations->total() }} results</p>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2 p-3">
                    <div class="click-menu w-100 d-flex align-items-center justify-content-between">
                        <div class="sortby d-flex align-items-center justify-content-between ml-2 w-100 ms-md-auto">
                            <select class="niceSelect customInput">
                                <option value="" {{ !request('sort') ? 'selected' : '' }}>Sort By</option>
                                {{-- <option value="rating">Average rating</option> --}}
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: low to high</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: high to low</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-3">

                {{-- Filter --}}
                <div class="col-sm-12 col-lg-3 d-flex flex-column gap-2 p-2">
                    <div class="w-100 bg-white border p-3 rounded">
                        <button data-toggle="filter" class="d-flex align-items-center justify-content-between w-100 bg-white">
                            <div class="custom-font-h1 text-start">Car Type</div>
                            <svg class="filter-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div class="filter-container mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="" onclick="" value="">
                                    <small>Luxury cars</small>
                                    <span class="ms-auto" style="font-size:14px">10</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="" onclick="" value="">
                                    <small>SUVs</small>
                                    <span class="ms-auto" style="font-size:14px">4</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-100 bg-white border p-3 rounded">
                        <button data-toggle="filter" class="d-flex align-items-center justify-content-between w-100 bg-white">
                            <div class="custom-font-h1 text-start">Seats</div>
                            <svg class="filter-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div class="filter-container mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="" onclick="" value="">
                                    <small>1-5 seats</small>
                                    <span class="ms-auto" style="font-size:14px">10</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="" onclick="" value="">
                                    <small>6-7 seats</small>
                                    <span class="ms-auto" style="font-size:14px">4</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- Transportation List --}}
                <div class="col-sm-12 col-lg-9 p-2">
                    <div class="row">
                        @forelse($transportations as $transportation)
                        <div class="col-md-6 col-lg-4 p-1">
                            <div class="trend-item rounded border box-shadow">
                                <a href="{{ route('customer.transportation.show', $transportation->id) }}">
                                    @php
                                        $image = $transportation->voucher->voucherImage->where('isPrimary', 1)->first() ?? $transportation->voucher->voucherImage->first();
                                        $imagePath = $image ? getImageResource($image->imagePath) : asset('images/no-image-available.png');
                                    @endphp
                                    <div class="position-relative" style="height: 200px; overflow: hidden;">
                                         <img src="{{ $imagePath }}"
                                            style="height: 100%; width: 100%; object-fit: cover;" alt="{{ $transportation->voucher->name }}" class="w-100 img-fluid">
                                    </div>

                                    <div class="trend-content p-3 position-relative">

                                        <small class="theme ">{{ $transportation->transportationCategory->name ?? 'Transportation' }}</small>
                                        <div class="mb-2">
                                            <div class="text-truncate w-100 fs-5 text-dark" style="font-weight:550;">
                                                {{ $transportation->voucher->name }}
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            @if($transportation->voucher->custom_inclusions)
                                                 @foreach(collect(json_decode($transportation->voucher->custom_inclusions))->take(3) as $inclusion)
                                                     <div class="custom-sm-card">
                                                         {{ $inclusion }}
                                                     </div>
                                                 @endforeach
                                            @endif
                                        </div>
                                        <div class="mb-2">
                                            {{-- Dynamic features can be added here if available in DB --}}
                                            <div class="tooltip-main d-flex align-items-center gap-1 text-dark">
                                                <small class="text-muted">{{ $transportation->startingPoint }} - {{ $transportation->endPoint }}</small>
                                            </div>
                                        </div>


                                        <div class="d-flex flex-column gap-1">
                                            <small style="font-size:12px">From</small>
                                            <div class="tooltip-main">
                                                <div class="fs-6 lh-1 fw-bold theme">
                                                    {{ session('currency') ?? 'PHP' }} {{ number_format($transportation->voucher->price, 2) }}
                                                    @if($transportation->voucher->masayaPoints)
                                                     / {{ $transportation->voucher->masayaPoints }} pts
                                                    @endif
                                                </div>

                                                @if($transportation->voucher->masayaPoints)
                                                <div class="tooltip-content border">
                                                    Use <b>{{ $transportation->voucher->masayaPoints }}</b> Masaya points to book this transportation!
                                                    <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>.
                                                </div>
                                                @endif
                                            </div>
                                        </div>

                                    </div>
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-5">
                            <h4>No transportation options found.</h4>
                        </div>
                        @endforelse
                        
                        <div class="col-12 mt-4">
                            {{ $transportations->appends(request()->input())->links('pagination::bootstrap-5') }}
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>




@endsection
@section('customPageJS')
    {{-- Date Range --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#date", {
            mode: "range",
            minDate: "today",
            enableTime: true,
            dateFormat: "D M d, Y H:i",
            time_24hr: true,
            showMonths: window.innerWidth < 768 ? 1 : 2,
            onChange: function(selectedDates, dateStr, instance) {

                console.log("Selected range:", selectedDates);
            }
        });

        function updateShowMonths() {
            let showMonthsValue = window.innerWidth < 768 ? 1 : 2;
            datepicker.set("showMonths", showMonthsValue);
        }
        window.addEventListener("resize", updateShowMonths);
    </script>

    {{-- Filter --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('[data-toggle="filter"]').forEach(button => {
                button.addEventListener('click', function() {
                    const filterContainer = this
                        .nextElementSibling;
                    const filterIcon = this.querySelector(
                        '.filter-icon');

                    if (filterContainer.style.display === 'none') {
                        filterContainer.style.display = 'block';
                        filterIcon.style.transform = 'rotate(180deg)';
                    } else {
                        filterContainer.style.display = 'block';
                        filterContainer.style.display = 'none';
                        filterIcon.style.transform = 'rotate(0deg)';
                    }
                });
            });
        });
    </script>
@endsection
