@extends('dining::layouts.partner-layout')
@section('title', 'Masaya Trip - Restaurant Dashboard')
@section('customPageCSS')
    <style>
        .custom-font-h1 {
            font-weight: 500;
            font-size: 16px;
            color: #000000;
        }

        .custom-font-h2 {
            font-weight: 500;
            font-size: 14px;
            color: #000000;
        }

        .custom-font-h7 {
            font-weight: 400;
            font-size: 12px;
        }

        .headerBg {
            position: relative;
            background-image: url({{ asset('images/header/header1.png') }});
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;
            /* min-height: 20rem; */

        }

        .headerBg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.3);
            z-index: 1;
        }

        .custom-label {
            font-weight: 500;
        }

        .custom-zIndex-11 {
            z-index: 11 !important;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .customSearch label {
            font-size: 15px;

        }

        .customSearch span {
            font-size: 15px;
        }

        .hotel-custom-dropdown {
            position: relative;
            top: 0;
        }

        .hotel-custom-select {
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            cursor: pointer;
            transition: 0.3s;
        }


        .hotel-custom-caret {
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 6px solid black;
            transition: 0.3s;
        }

        .hotel-custom-caret-rotate {
            transform: rotate(180deg);
        }

        .hotel-custom-menu {
            background: white;
            position: absolute;
            top: 4em;
            left: 50%;
            width: 100%;
            transform: translateX(-50%);
            opacity: 0;
            display: none;
            transition: 0.2s;
            z-index: 1;
        }

        .hotel-custom-menu-open {
            display: block;
            opacity: 1;

        }

        .hotel-custom-dropdown input {
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .hotel-custom-dropdown input:focus {
            border: 0px solid;
            outline: none;

        }

        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00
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

        span.relative.z-0.inline-flex.shadow-sm.rounded-md {
            display: none;
        }

        p.text-sm.text-gray-700.leading-5 {
            display: none;
        }

        #hotel-list {
            max-height: 250px;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 999;
            padding-right: 8px;
            scrollbar-width: thin;
            scrollbar-color: #ccc transparent;
        }


        #hotel-list::-webkit-scrollbar {
            width: 8px;
        }

        #hotel-list::-webkit-scrollbar-track {
            background: transparent;
        }

        #hotel-list::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 4px;
            border: 2px solid transparent;
        }


        #hotel-list::-webkit-scrollbar-thumb:hover {
            background-color: #aaa;
        }


        .list-item {
            display: block;
        }

        .list-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        .animate__fadeIn {
            animation: fadeIn 0.3s;
        }

        .animate__fadeOut {
            animation: fadeOut 0.3s forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }

            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }

        .list-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        #hotel-list .list-item:last-child {
            border-bottom: none !important;

        }

        .wrapper {
            position: relative;
        }

        .wrapper .container {
            position: relative;
            width: 100%;
            margin-top: 30px;
        }

        input[type="range"] {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            width: 100%;
            outline: none;
            position: absolute;
            margin: auto;
            top: 0;
            bottom: 0;
            background-color: transparent;
            pointer-events: none;
        }

        /* Add consistent height to the slider track for proper alignment */
        .slider-track {
            width: 100%;
            height: 5px; /* Ensures the track has a visible height */
            position: absolute;
            margin: auto;
            top: 0;
            bottom: 0;
            left: 0;
            border-radius: 5px;
        }

        .inputText:focus {
            border-color: #f614cd;
        }

        input[type="range"]::-webkit-slider-runnable-track {
            -webkit-appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        input[type="range"]::-moz-range-track {
            -moz-appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        input[type="range"]::-ms-track {
            appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        /* Style for slider thumbs */
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            height: 16px; /* Ensures the thumb is large enough to be clickable */
            width: 16px; /* Matches the thumb's width */
            background-color: #3264fe;
            cursor: pointer;
            margin-top: -5px; /* Aligns the thumb vertically with the track */
            margin-left: -24px; /* Aligns the thumb vertically with the track */
            pointer-events: auto;
            border-radius: 50%;
        }

        input[type="range"]::-moz-range-thumb {
            -webkit-appearance: none;
            height: 16px; /* Same height as the Webkit thumb */
            width: 16px; /* Same width as the Webkit thumb */
            cursor: pointer;
            margin-left: -30px;
            border-radius: 50%;
            background-color: #3264fe;
            pointer-events: auto;
        }

        input[type="range"]::-ms-thumb {
            appearance: none;
            height: 16px; /* Matches the thumb size for consistency */
            width: 16px;
            cursor: pointer;
            border-radius: 50%;
            background-color: #3264fe;
            pointer-events: auto;
        }

        /* Active state styling for thumb */
        input[type="range"]:active::-webkit-slider-thumb {
            background-color: #ffffff;
            border: 3px solid #3264fe; /* Adds a border for better feedback on drag */
        }

        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.6); /* Semi-transparent overlay */
            z-index: 9999; /* Ensures the loader is on top */
            display: flex;
            justify-content: center;
            align-items: center;
            pointer-events: none; /* Prevent blocking interactions with page elements */
            display: none; /* Initially hide the loader */
        }

        #loader.show {
            display: flex; /* Show loader when class "show" is added */
        }

        #status-page {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3; /* Light gray border */
            border-top: 5px solid #3498db; /* Blue spinner color */
            border-radius: 50%; /* Circular shape */
            animation: spin 1s linear infinite; /* Infinite rotation animation */
        }

        .occupancy-btn {
            font-size: 15px;
            font-weight: 300;
            background-color: #fff;
            border: 1px solid #f1f1f1;
            border-radius: 10px;
            padding: 12px 20px;
            color: #777;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
    </style>
    @vite(['resources/assets/sass/app.scss'], 'build-dining')
@endsection

@section('content')
    <div id="dining-app">
        <partner></partner>
    </div>

    <!-- Voucher Percentage Modal -->
    <div class="modal fade" id="voucherModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="voucherModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content p-2">
                <div class="d-flex justify-content-end p-2">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <p class="fs-3 fw-bold text-dark text-left">Claim Voucher</p>
                    <div class="d-flex flex-row justify-content-between mb-1">
                        <div>
                            <small class="text-muted">voucher code</small>
                            <p class="fs-4 fw-bold text-dark" id="voucherCode"><span id="voucherCodeValue"></span></p>
                        </div>
                        <div>
                            <small class="text-muted">discount</small>
                            <p class="fs-4 fw-bold" id="voucherValue"><span class="badge bg-primary rounded-pill" id="voucherValuePercentage"></span></p>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group mb-2">
                        <label for="totalBill" class="text-dark mb-1">Total Bill</label>
                        <input type="text" class="form-control inputText" id="totalBill" placeholder="Enter total bill" />
                    </div>
                    <hr>
                    <div class="d-flex flex-row justify-content-between mb-1">
                        <small class="text-muted">To Pay:</small>
                        <div>
                            <span class="fs-5 text-decoration-line-through" style="font-style: italic; color: rgb(143, 137, 137);" id="bill"></span><span>  </span>
                            <span class="fs-5 fw-bold text-dark ms-2" id="finalBill"></span>
                        </div>
                    </div>
                    <div class="d-flex flex-row justify-content-between mb-1">
                        <small class="text-muted">Discount Amount:</small>
                        <p class="fs-4 fw-bold" style="color: lightcoral;" id="discountAmount"></p>
                    </div>

                    <div class="text-center mt-5">
                        <button type="button" class="nir-btn w-100" id="redeemVoucherButton">Redeem</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-dining')
@endsection
