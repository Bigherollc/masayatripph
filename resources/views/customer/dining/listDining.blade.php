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
    @include('customer.components.comingSoon')

    <section class="d-none trending pt-2">

        <div class="container">
            {{-- Search --}}
            <div class="border shadow-sm rounded bg-white px-4 py-5">
                <div class="row align-items-end g-2">
                    <div class="col-md-6 h-100 px-1">
                        <label for="location">Location</label>
                        <input id="location" class="form-control customSelect customInput rounded" list="datalistOptions" id="" placeholder="eg: Manila">
                        <datalist id="datalistOptions">
                            <option value="San Francisco">
                            <option value="New York">
                            <option value="Seattle">
                            <option value="Los Angeles">
                            <option value="Chicago">
                        </datalist>
                    </div>
                    {{-- <div class="col-md-3 h-100 px-1">
                        <label for="date">Availability</label>
                        <input type="text" class="customInput " id="date" required
                            placeholder="Select date">
                    </div> --}}
                    <div class="col-md-3 h-100 px-1">
                        <label for="sortby">Sorted by</label>
                        <div class="click-menu w-100 d-flex align-items-center justify-content-between">
                            <div class="sortby d-flex align-items-center justify-content-between w-100 ">
                                <select class="niceSelect customInput" name="sortBy" id="sortBy">
                                    <option value="">Recomendation</option>
                                    <option value="">Lowest price</option>
                                    <option value="">Most booked</option>
                                    <option value="">Recently added</option>
                                    <option value="">Top Rated</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 h-100 px-1">
                        <div class="d-flex align-items-end h-100">
                            <button type="button" class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center rounded" style="height: 56.1px " onclick="search()">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>

                                <div class="">Search</div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4 g-3">
                <div class="col-sm-12 col-md-4 col-lg-3 px-2">
                    <div class="relative trend-item rounded border box-shadow">
                        <a href="">
                            <div class="trend-image position-relative">
                                <img src="https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" style="height: 200px;" alt="image"
                                    class=" img-fluid">
                                <div class="color-overlay">
                                </div>
                            </div>
                        </a>
                        {{-- <button class="position-absolute top-0 end-0 m-2 bg-theme rounded-circle text-white"
                            style="width: 2rem; height: 2rem; display: flex; align-items: center; justify-content: center;cursor: pointer;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6" width="18">
                                <path
                                    d="m11.645 20.91-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z" />
                            </svg>
                        </button> --}}
                        <div class="trend-content p-3 position-relative">

                            <small class="theme ">Dining |
                                Philippines</small>
                            <div class="d-flex">
                                <a class="text-truncate w-100 fs-5 " style="font-weight:550;" href="">
                                    Din Tai Fung Xiaolongbao
                                </a>
                            </div>

                            <div class="tooltip-main d-flex align-items-center gap-1 mb-3">
                                <div class="rating">
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                </div>

                                <div style="font-size:12px">
                                    (2000+)</div>
                                <div class="tooltip-content-auto border">
                                    No review yet
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <div class="custom-sm-card">
                                    Valid for 21 days
                                </div>
                            </div>

                            <div class="d-flex flex-column gap-1">
                                <small style="font-size:12px">From</small>
                                <div class="tooltip-main">
                                    <div class="fs-6 lh-1 fw-bold theme">
                                        ₱ 170.00 / 1000pts</div>
                                    <div class="tooltip-content border">
                                        Use <b>1000</b> Masaya points to book this restaurant!
                                        <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>.
                                    </div>
                                </div>
                            </div>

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

            minDate: "today",
            dateFormat: "D M d",
            onChange: function(selectedDates, dateStr, instance) {

                console.log("Selected date:", selectedDates[0]);
            }
        });
    </script>



@endsection
