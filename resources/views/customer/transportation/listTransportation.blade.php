@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Transportation')
@section('customPageCSS')
    <style>
        .headerBg {
            position: relative;
            background-color: white;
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
            z-index: 1;
        }

        .search-container {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(5px);
            z-index: 10 !important;
            border: rgba(255, 255, 255, 0.7) 1px solid;
        }

        .custom-label {
            font-weight: 500;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .filter-container {
            display: block;
            padding-right: 2px;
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

        .card-bg-img {
            position: relative;
            width: 100%;
            height: 200px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        /* Specific to Transportation List */
        .color-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.1);
            transition: background 0.3s;
        }

        .trend-item:hover .color-overlay {
            background: rgba(0, 0, 0, 0.2);
        }

        .box-shadow {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease-in-out;
        }

        .box-shadow:hover {
            transform: translateY(-5px);
        }
    </style>
@endsection
@section('content')

    <form action="{{ route('customer.transportation.list') }}" id="searchLocation" method="GET">
        <div class="container-fluid headerBg">
            <div class="container w-100 position-absolute top-50 start-50 translate-middle p-2 ">
                <div class="search-container p-4 shadow rounded">
                    <div class="row align-items-end g-2">
                        <div class="col-md-5 h-100">
                            <label for="location" class="custom-label text-dark">{{ $masaya->translate('Location') }}</label>
                            <input id="location" class="form-control customSelect border rounded customInput"
                                name="location" placeholder="{{ $masaya->translate('Where are you going?') }}"
                                style="height: 56.1px " value="{{ Request::get('location') ?? '' }}">
                        </div>
                        <div class="col-md-4 h-100">
                            {{-- Placeholder for future date filter if needed, or keep unified design --}}
                            <label for="date" class="text-dark custom-label">{{ $masaya->translate('Date') }}</label>
                            <input type="text" class="customInput form-control" name="date" id="date"
                                placeholder="{{ $masaya->translate('Select date') }}"
                                value="{{ Request::get('date') ?? '' }}">
                        </div>
                        <div class="col-md-3 h-100">
                            <div class="d-flex align-items-end h-100">
                                <button type="submit"
                                    class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center rounded"
                                    style="height: 56.1px ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor" style="width: 1rem">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>
                                    <div class="">{{ $masaya->translate('Search') }}</div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container pt-5">
            <div class="row">
                <div class="col-md-8 col-xl-10 mb-md-0 px-1 mb-1">
                    <div class="list-results-sort">
                        <p class="m-0">
                            {{ $masaya->translate('Showing ' . $transportations->firstItem() . '-' . $transportations->lastItem() . ' of ' . $transportations->total() . ' results') }}
                        </p>
                    </div>
                </div>
                <div class="col-md-4 col-xl-2 px-1 mb-1">
                    <div class="click-menu w-100 d-flex align-items-center justify-content-between">
                        <div class="sortby d-flex align-items-center justify-content-between ml-2 w-100 ms-md-auto">
                            <select class="niceSelect form-select" name="sort" id="sort">
                                <option value="" hidden disabled selected>{{ $masaya->translate('Sort By') }}</option>
                                <option value="price_low" @if (Request::get('sort') == 'price_low') selected @endif>
                                    {{ $masaya->translate('Price: low to high') }}</option>
                                <option value="price_high" @if (Request::get('sort') == 'price_high') selected @endif>
                                    {{ $masaya->translate('Price: high to low') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row pt-4">
                {{-- Filters --}}
                <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pe-0 pe-lg-2 pt-2">
                    <div class="w-100 bg-white border p-3 rounded">
                        <button type="button" data-toggle="filter"
                            class="d-flex align-items-center justify-content-between w-100 bg-white border-0 p-0">
                            <div class="custom-font-h1 text-start" style="font-size: 20px;">
                                {{ $masaya->translate('Car Type') }}</div>
                            <svg class="filter-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" style="width: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div class="filter-container mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="car_type[]" value="sedan" class="filter-checkbox"
                                        {{ is_array(Request::get('car_type')) && in_array('sedan', Request::get('car_type')) ? 'checked' : '' }}>
                                    <small>Economy Sedan</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="car_type[]" value="suv" class="filter-checkbox"
                                        {{ is_array(Request::get('car_type')) && in_array('suv', Request::get('car_type')) ? 'checked' : '' }}>
                                    <small>SUV / Van</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="car_type[]" value="luxury" class="filter-checkbox"
                                        {{ is_array(Request::get('car_type')) && in_array('luxury', Request::get('car_type')) ? 'checked' : '' }}>
                                    <small>Luxury</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-100 bg-white border p-3 rounded">
                        <button type="button" data-toggle="filter"
                            class="d-flex align-items-center justify-content-between w-100 bg-white border-0 p-0">
                            <div class="custom-font-h1 text-start" style="font-size: 20px;">
                                {{ $masaya->translate('Rating') }}</div>
                            <svg class="filter-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" style="width: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div class="filter-container mt-2">
                            @for ($i = 5; $i >= 1; $i--)
                                <div class="d-flex gap-2 mb-1 align-items-center">
                                    <input type="checkbox" name="rating[]" value="{{ $i }}"
                                        class="mr-1 filter-checkbox">
                                    <div class="d-flex">
                                        @for ($j = 1; $j <= 5; $j++)
                                            <i class="fa{{ $j <= $i ? 's' : 'r' }} fa-star {{ $j <= $i ? 'text-warning' : 'text-muted' }}"
                                                style="font-size: 14px;"></i>
                                        @endfor
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                {{-- List Transportation --}}
                <div class="col-sm-12 col-lg-9 p-2">
                    <div class="row">
                        @forelse ($transportations as $transportation)
                            @php
                                $image =
                                    $transportation->voucher->voucherImage->where('isPrimary', 1)->first() ??
                                    $transportation->voucher->voucherImage->first();
                                $imagePath = $image
                                    ? getImageResource($image->imagePath)
                                    : asset('images/no-image-available.png');
                            @endphp
                            <div class="col-md-6 col-xl-4 p-2">
                                <div class="trend-item rounded border box-shadow h-100">
                                    <a href="{{ route('customer.transportation.show', $transportation->id) }}"
                                        class="text-decoration-none text-dark">
                                        <div class="trend-image position-relative">
                                            <div class="card-bg-img"
                                                style="background-image: url('{{ $imagePath }}')"></div>
                                            <div class="color-overlay"></div>
                                            <div class="position-absolute top-0 end-0 m-2">
                                                <div class="rounded bg-theme text-white custom-sm-card">
                                                    {{ $transportation->transportationCategory->name ?? 'Transport' }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="trend-content p-3 position-relative">
                                            <div class="d-flex mb-1">
                                                <div class="text-truncate w-100 fs-5 fw-bold theme">
                                                    {{ $transportation->startingPoint }} <i
                                                        class="fa fa-arrow-right mx-1 text-muted"
                                                        style="font-size: 14px;"></i> {{ $transportation->endPoint }}
                                                </div>
                                            </div>
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                <small class="theme text-truncate">
                                                    <span class="material-icons-outlined text-sm align-bottom"></span>
                                                    {{ $transportation->voucher->voucherName }}
                                                </small>
                                            </div>
                                            <div class="mb-2">
                                                <div class="custom-sm-card d-inline-block">
                                                    No of seats: {{ $transportation->voucher->quantity }}
                                                </div>
                                            </div>

                                            <div class="d-flex flex-column gap-1 mt-3">
                                                <small style="font-size:12px">From</small>
                                                <div class="tooltip-main">
                                                    <div class="fs-6 lh-1 fw-bold text-dark">
                                                        {{ $masaya->convert($transportation->voucher->price)->format() }}
                                                        <span class="text-muted fw-normal" style="font-size: 12px;"> /
                                                            pax</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <h4 class="text-muted text-center w-100">No transportation options found.</h4>
                            </div>
                        @endforelse
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12 d-flex justify-content-center">
                            {{ $transportations->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>


@endsection
@section('customPageJS')
    {{-- Date Range --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#date", {
            mode: "single",
            minDate: "today",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "D M d, Y",
        });
    </script>

    {{-- AJAX Functionality --}}
    <script src="{{ asset('js/transportation-list-ajax.js') }}"></script>

    // document.addEventListener('DOMContentLoaded', function() {
    // document.querySelectorAll('[data-toggle="filter"]').forEach(button => {
    // button.addEventListener('click', function() {
    // const filterContainer = this.nextElementSibling;
    // const filterIcon = this.querySelector('.filter-icon');

    // if (filterContainer.style.display === 'none' || filterContainer.style
    // .display === '') {
    // filterContainer.style.display = 'block';
    // filterIcon.style.transform = 'rotate(180deg)';
    // } else {
    // filterContainer.style.display = 'none';
    // filterIcon.style.transform = 'rotate(0deg)';
    // }
    // });
    // });
    // });
    </script>
    @if (!Auth::check())
        <style>
            #loginModal .btn-close {
                display: none !important;
            }
        </style>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var loginModalElement = document.getElementById('loginModal');
                if (loginModalElement) {
                    var loginModal = new bootstrap.Modal(loginModalElement, {
                        backdrop: 'static',
                        keyboard: false
                    });
                    loginModal.show();

                    // Prevent closing
                    loginModalElement.addEventListener('hide.bs.modal', function(e) {
                        e.preventDefault();
                    });

                    // Just in case it gets closed somehow, check and reopen
                    setInterval(function() {
                        if (!document.body.classList.contains('modal-open')) {
                            loginModal.show();
                        }
                    }, 1000);
                }
            });
        </script>
    @endif
@endsection
```
