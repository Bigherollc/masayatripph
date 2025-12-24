@extends('masayapoints::layouts.master')
@section('title', 'Masaya Trip - Membership')
@section('head')
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-R0Z4FP89J5"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-R0Z4FP89J5');
    </script>

@endsection
@section('customPageCSS')
    <style>
        .btn:focus {
            outline: none !important;
            box-shadow: none !important;
        }

        .hero {
            position: relative;
            height: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-bottom: 60px;

        }

        .hero-gradient {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .hero-video {
            position: relative;
            height: 70vh;
            /* Full viewport height */
            width: 100%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-video video {
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .hero-carousel {
            height: 70vh;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }


        .hero-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: absolute;
            z-index: 5;
            max-width: 720px;
        }


        .customSearch label {
            font-size: 15px;

        }

        .customSearch span {
            font-size: 15px;
        }


        @media (min-width: 992px) {

            .hero {
                position: relative;
                height: 70vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                width: 100%;
                margin-bottom: 120px;

            }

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


        .destination-card-content h1 {
            font-size: 42px;
        }


        @media (max-width: 768px) {
            .destination-card {
                height: 20rem;
            }

            .destination-description {
                bottom: 5%;
            }


        }

        @media (max-width: 425px) {

            .destination-card-content h1 {
                font-size: 32px;
            }

        }


        .destination-card:hover .destination-description {
            bottom: 5%;
        }

        .destination-card:hover .destination-backdrop {
            backdrop-filter: blur(5px);
        }


        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00;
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


        #hotel-list .list-item:last-child {
            border-bottom: none !important;

        }

        .hero {
            height: 45vh;
            margin-bottom: unset;
        }

        .two-line {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 14px;
        }


        .borderless table {
            border-top-style: none;
            border-left-style: none;
            border-right-style: none;
            border-bottom-style: none;
        }

        .voucher-info-box {
            background: linear-gradient(to right, #eef2f3, #f5f7fa);
            border: 1px solid #e1e8ed;
            border-left: 5px solid #1abc9c;
            border-radius: 8px;
            padding: 20px;
            display: flex;
            align-items: flex-start;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
        }

        .voucher-info-icon {
            font-size: 24px;
            color: #1abc9c;
            margin-right: 15px;
            margin-top: -2px;
        }

        .voucher-info-text {
            color: #5a6b7c;
            font-size: 15px;
            line-height: 1.6;
        }

        .voucher-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            background: #ffffff;
            overflow: hidden;
            height: 100%;
            position: relative;
        }

        .voucher-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .qr-container {
            position: relative;
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 160px;
            height: 160px;
            border: 2px dashed #e9ecef;
        }

        .restaurant-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
            line-height: 1.2;
        }

        .discount-badge {
            display: inline-block;
            background-color: #fff0f6;
            color: #d63384;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 15px;
        }

        .btn-download {
            border-radius: 50px;
            padding: 8px 15px;
            font-weight: 500;
            transition: all 0.2s;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .btn-download:hover {
            background-color: #1abc9c;
            border-color: #1abc9c;
            color: white;
        }

        .voucher-stat {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            color: #6c757d;
            font-size: 0.95rem;
        }

        .voucher-stat i {
            width: 24px;
            text-align: center;
            margin-right: 8px;
        }
    </style>
    @vite(['resources/assets/sass/app.scss'], 'build-checkout')
@endsection
@section('content')
    {{--    <div style="height: 50vh;" class="container py-8 d-flex justify-content-center align-items-center"> --}}
    {{--        <div class="d-flex flex-column justify-content-center justify-center align-items-center align-content-center"> --}}
    {{--            <div class="d-flex flex-column justify-center"> --}}
    {{--                <img style="width: 200px; height: 200px" src="{{asset('assets/images/success.png')}}" alt="success"> --}}
    {{--            </div> --}}
    {{--            <div class="text-center mt-4"> --}}
    {{--                <h1 class="tw-text-2xl tw-font-semibold">Transaction complete</h1> --}}
    {{--                <p>We have sent you information to your email address</p> --}}
    {{--            </div> --}}
    {{--            <div class="text-center mt-4"> --}}
    {{--                <a href="{{isset($url) ? $url : '/'}}" class="btn btn-success"> --}}
    {{--                    Return Home --}}
    {{--                </a> --}}
    {{--            </div> --}}
    {{--        </div> --}}

    {{--    </div> --}}
    <div class="container ">
        <div class="row tw-mx-auto mt-8">
            <div class="col-md-6 col-offset-3">
                <div class="row">

                    @php
                        $hotelId = null;
                        if ($transaction->hotelId) {
                            $hotelId =
                                \Illuminate\Support\Facades\Crypt::encryptString($transaction->hotelId) .
                                '?destination=null%20%20%20%20%20%20%20%20%20%20%20%20&startDate=2025-03-24%20%20%20%20%20%20%20%20%20%20%20%20&endDate=2025-03-25%20%20%20%20%20%20%20%20%20%20%20%20&adults=2&children=0&rooms=1';
                        }
                    @endphp
                    <div class="col">
                        <p style="font-weight: 500" class="fs-5">Thanks {{ auth()->user()->firstName }}!</p>

                        @if ($transaction->hotelId)
                            <p class="mt-4 fs-4"><i class="fa fa-check-circle text-success mr-2"></i>Your booking in <a
                                    target="_blank" href="/hotels/{{ $hotelId }}" style="font-weight: 500"
                                    class=" text-success">confirmed</span>.</p>
                        @else
                            <p class="mt-4 fs-4"><i class="fa fa-check-circle text-success mr-2"></i>Your booking is <span
                                    class="text-success" style="font-weight: 500">confirmed</span>.</p>
                        @endif

                        <div class="voucher-info-box">
                            <div class="voucher-info-icon">
                                <i class="fa fa-info-circle"></i>
                            </div>
                            <div class="voucher-info-text">
                                <strong>How to use:</strong> We are processing the final details and will send you the
                                Official
                                Confirmation Number via email within the next 24 hours.

                            </div>
                        </div>

                        <ul class="mt-4">
                            @if ($transaction->hotelId)
                                <li><i class="fa fa-check text-success mr-2"></i> <a target="_blank"
                                        href="/hotels/{{ $hotelId }}"
                                        style="font-weight: 500">{{ $transaction->hotelName }}</a>
                                    is expecting
                                    you on <span
                                        style="font-weight: 500">{{ \Carbon\Carbon::parse($transaction->desiredDate ?? $transaction->checkIn)->format('d F') }}</span>
                                </li>
                                <li><i class="fa fa-check text-success mr-2"></i>Your <a href="#"
                                        style="font-weight: 500">payment</a>
                                    will
                                    be handed by <a target="_blank"
                                        href="/hotels/{{ $hotelId }}">{{ $transaction->hotelName }}</a>. The <a
                                        href="#" style="font-weight: 500">payment's</a> section below has more
                                    details.
                                </li>
                            @elseif($transaction->transactionType === 'Transportation')
                                <li><i class="fa fa-check text-success mr-2"></i>
                                    Your trip for <span
                                        style="font-weight: 500">{{ $transaction->transportationName }}</span>
                                    is scheduled on <span
                                        style="font-weight: 500">{{ \Carbon\Carbon::parse($transaction->transportationDate)->format('d F Y h:i A') }}</span>.
                                </li>
                            @elseif($transaction->transactionType === 'Travel Package')
                                <li><i class="fa fa-check text-success mr-2"></i>
                                    Your tour for <span style="font-weight: 500">{{ $transaction->tourName }}</span>
                                    is scheduled on <span
                                        style="font-weight: 500">{{ \Carbon\Carbon::parse($transaction->desiredDate)->format('d F Y') }}</span>.
                                </li>
                            @endif
                            {{--                    <li>Make changes to your booking or ask the property a question in just few clicks</li> --}}
                        </ul>
                    </div>
                </div>


                @if ($transaction->transactionType === 'Travel Package')
                    <div class="row mt-4">
                        <div class="col">
                            <p class="font-semibold mr-3">{{ $transaction->tourName }}</p>
                            <p class="d-flex">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" height="25">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z">
                                    </path>
                                </svg>
                                <span class="mr-3"> {{ $transaction->tourCity }}, {{ $transaction->tourCountry }}</span>
                            </p>
                        </div>
                    </div>
                @elseif ($transaction->transactionType === 'Transportation')
                    <div class="row mt-4">
                        <div class="col">
                            <p class="font-semibold mr-3">{{ $transaction->transportationName }}</p>
                            <p class="d-flex">
                                <span class="mr-3"> {{ $transaction->transportationCity }},
                                    {{ $transaction->transportationCountry }}</span>
                            </p>
                        </div>
                    </div>
                @else
                    <div class="row mt-4">
                        <div class="col">
                            <a target="_blank" href="/hotels/{{ $hotelId }}" style="font-weight: 500"
                                class="fs-5 ">{{ $transaction->hotelName }}</a>
                            <p class="">{{ $transaction->city }}, {{ $transaction->country }}</p>
                            <p class=""><span style="font-weight: 500">Phone</span> {{ $transaction->contactNumber }}
                            </p>
                            <a class="text-info"
                                href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $transaction->email }}"
                                target="_blank">Email property</a>
                        </div>
                    </div>
                @endif

                @if ($transaction->transactionType === 'Travel Package')
                    <div class="row mt-6">
                        <div style="
                            height: 400px;
                            background-color: #0a6aa1;
                            background-image: url('{{ getImageResource($transaction->tourImage) }}');
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                        "
                            class="col-md-12">
                        </div>

                    </div>
                @elseif ($transaction->transactionType === 'Transportation')
                    <div class="row mt-6">
                        <div style="
                            height: 400px;
                            background-color: #0a6aa1;
                            background-image: url('{{ getImageResource($transaction->transportationImage) }}');
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                        "
                            class="col-md-12">
                        </div>
                    </div>
                @else
                    <div class="row mt-6">
                        <div style="height: 200px; background-color: #0a6aa1; padding: 0; margin: 0;" class="col-md-6 p-0">
                            <input type="hidden" name="latitude" id="latitude" value="{{ $transaction->latitude }}"
                                class="required-field">
                            <input type="hidden" name="longitude" id="longitude" value="{{ $transaction->longitude }}"
                                class="required-field">
                            <div id="demographicMap" style="height: 100%; width: 100%;"></div>
                        </div>
                        <div style="
                            height: 200px;
                            background-color: #0a6aa1;
                            background-image: url('{{ getImageResource($transaction->image) }}');
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                        "
                            class="col-md-6">
                        </div>

                    </div>
                @endif
                @php
                    $checkIn = \Carbon\Carbon::parse($transaction->checkIn)->timezone(config('app.timezone'));
                    $checkOut = \Carbon\Carbon::parse($transaction->checkOut)->timezone(config('app.timezone'));
                    $desiredDate = \Carbon\Carbon::parse($transaction->desiredDate)->timezone(config('app.timezone'));
                    $nights = max(1, $checkIn->diffInDays($checkOut));
                @endphp
                <div class="row mt-6">
                    <div class="col">
                        {{--                        <pre> --}}
                        {{--                            {{json_encode($transaction,JSON_PRETTY_PRINT)}} --}}
                        {{--                        </pre> --}}
                        @if ($transaction->transactionType === 'Travel Package')
                            <table class="table-striped table">
                                <tr>
                                    <td><span style="font-weight: 500">Tour Date</span></td>
                                    <td class="text-right">{{ $desiredDate->format('l d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: 500">Total pax</span></td>
                                    <td class="text-right">{{ $transaction->pax }}</td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: 500">Prepayment</span></td>
                                    <td class="text-right">
                                        <small> <i>You will be charge a repayment of the total price at any
                                                time.</i></small>
                                    </td>
                                </tr>
                            </table>
                        @elseif ($transaction->transactionType === 'Transportation')
                            <table class="table-striped table">
                                <tr>
                                    <td><span style="font-weight: 500">Trip Date</span></td>
                                    <td class="text-right">
                                        {{ \Carbon\Carbon::parse($transaction->transportationDate)->format('l d F Y h:i A') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: 500">Total pax</span></td>
                                    <td class="text-right">{{ $transaction->transportationPax }}</td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: 500">Prepayment</span></td>
                                    <td class="text-right">
                                        <small> <i>You will be charge a repayment of the total price at any
                                                time.</i></small>
                                    </td>
                                </tr>
                            </table>
                        @else
                            <table class="table-striped table">
                                <tr>
                                    <td><span style="font-weight: 500">Your Reservation</span></td>
                                    <td class="text-right">{{ $nights }} night{{ $nights > 1 ? 's' : '' }}
                                        , {{ $transaction->bedConfiguration }}</td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: 500">Check-in</span></td>
                                    <td class="text-right">{{ $checkIn->format('l d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: 500">Check-out</span></td>
                                    <td class="text-right">{{ $checkOut->format('l d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td><span style="font-weight: 500">Prepayment</span></td>
                                    <td class="text-right">
                                        <small> <i>You will be charge a repayment of the total price at any
                                                time.</i></small>
                                    </td>
                                </tr>
                            </table>
                        @endif
                    </div>
                </div>
                <div class="row mt-6 mb-8">
                    @php
                        $canCancel = false;
                        $cancelUntilDate = null;
                        if (isset($cancellationPolicy) && isset($transaction->checkIn)) {
                            $checkInDate = \Carbon\Carbon::parse($transaction->checkIn);
                            $daysToCancel = $cancellationPolicy->daysToCancel ?? 0;
                            $cancelUntilDate = $checkInDate->copy()->subDays($daysToCancel);

                            if (now()->lte($cancelUntilDate->endOfDay())) {
                                $canCancel = true;
                            }
                        }
                    @endphp

                    <div class="col-12 mb-4">
                        @if (isset($cancellationPolicy))
                            <div class="alert alert-light text-dark">
                                <h5 class="font-weight-bold text-dark">Cancellation Policy</h5>
                                <p class="text-dark">
                                    {{ $cancellationPolicy->cancellationFee == 0 ? 'Free Cancellation' : $cancellationPolicy->cancellationFee . '% Cancellation Fee' }}
                                </p>
                                <p class="text-dark">
                                    {{ $cancellationPolicy->daysToCancel > 0 ? 'Cancellation is allowed ' . $cancellationPolicy->daysToCancel . ' days prior to your booked date.' : 'Cancellation is allowed until check-in.' }}
                                </p>
                                <div class="mt-2 text-dark">
                                    {!! $cancellationPolicy->policy !!}
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col text-center">
                        @if ($canCancel)
                            <a href="/checkout/cancel-booking/{{ $transaction->id }}" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to cancel this booking?');">
                                Cancel Booking
                            </a>
                            @if ($cancelUntilDate)
                                <p class="text-muted mt-2">You can cancel this booking until
                                    {{ $cancelUntilDate->format('F d, Y') }}.</p>
                            @endif
                            {{-- @else
                            <button class="btn btn-secondary" disabled>Cancel Booking Unavailable</button>
                            <p class="text-danger mt-2">* This booking is non-refundable or the cancellation period has
                                passed.</p> --}}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Event snippet for Purchase conversion page -->
    @if ($transaction->paymentMethod == 'card')
        <script>
            gtag('event', 'conversion', {
                'send_to': 'AW-17741535405/wSoYCOyr_8obEK2x6YtC',
                'value': {{ $transaction->amountPaid }},
                'currency': '{{ $transaction->currency }}',
                'transaction_id': '{{ $transaction->transactionNumber }}'
            });
        </script>
    @endif
@endsection
@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-checkout')

    <script>
        (g => {
            var h, a, k, p = "The Google Maps JavaScript API",
                c = "google",
                l = "importLibrary",
                q = "__ib__",
                m = document,
                b = window;
            b = b[c] || (b[c] = {});
            var d = b.maps || (b.maps = {}),
                r = new Set,
                e = new URLSearchParams,
                u = () => h || (h = new Promise(async (f, n) => {
                    await (a = m.createElement("script"));
                    e.set("libraries", "places"); // Add "places" library for autocomplete
                    for (k in g) e.set(k.replace(/[A-Z]/g, t => "_" + t[0].toLowerCase()), g[k]);
                    e.set("callback", "initMap");
                    a.src = `https://maps.${c}apis.com/maps/api/js?` + e;
                    d[q] = f;
                    a.onerror = () => h = n(Error(p + " could not load."));
                    a.nonce = m.querySelector("script[nonce]")?.nonce || "";
                    m.head.append(a);
                }));
            d[l] ? console.warn(p + " only loads once. Ignoring:", g) : d[l] = (f, ...n) => r.add(f) && u().then(() =>
                d[l](f, ...n))
        })({
            key: "AIzaSyD5jFSnFBZBdMJQCQPcyHwGfB5o5AHhxvI",
            v: "weekly",
        });
    </script>
    <script>
        let map;
        let marker;

        document.addEventListener("DOMContentLoaded", function() {
            initMap();

            Livewire.hook('message.processed', (message, component) => {
                initMap();
            });
        });

        async function initMap() {
            const {
                Map
            } = await google.maps.importLibrary("maps");

            let lat = parseFloat(document.getElementById("latitude").value) || 14.5995;
            let lng = parseFloat(document.getElementById("longitude").value) || 120.9842;

            map = new Map(document.getElementById("demographicMap"), {
                center: {
                    lat: lat,
                    lng: lng
                },
                zoom: 18,
                fullscreenControl: true,
                zoomControl: false,
                streetViewControl: false,
                mapTypeControl: false,
                rotateControl: false,
                tilt: 0,
                gestureHandling: "none"
            });

            marker = new google.maps.Marker({
                map: map,
                position: {
                    lat: lat,
                    lng: lng
                },
                draggable: false
            });

            google.maps.event.addListener(marker, 'dragend', function(event) {
                document.getElementById('latitude').value = event.latLng.lat();
                document.getElementById('longitude').value = event.latLng.lng();
            });

            initAutocomplete();
        }


        function initAutocomplete() {
            let inputAddress = document.getElementById('address');
            let autocomplete = new google.maps.places.Autocomplete(inputAddress);

            autocomplete.addListener('place_changed', function() {
                let place = autocomplete.getPlace();
                if (!place.geometry) {
                    return;
                }

                let lat = place.geometry.location.lat();
                let lng = place.geometry.location.lng();

                inputAddress.value = place.name;
                inputAddress.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
                // window.Livewire.dispatch('test',  place.formatted_address );

                let latInput = document.getElementById("latitude");
                let lngInput = document.getElementById("longitude");

                latInput.value = lat;
                lngInput.value = lng;

                latInput.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
                lngInput.dispatchEvent(new Event('input', {
                    bubbles: true
                }));

                place.address_components.forEach((component) => {
                    if (component.types.includes("locality")) {
                        document.getElementById("city").value = component.long_name; // City
                        document.getElementById("city").dispatchEvent(new Event('input', {
                            bubbles: true
                        }));
                    }
                    if (component.types.includes("country")) {
                        document.getElementById("country").value = component.long_name; // Country
                        document.getElementById("country").dispatchEvent(new Event('input', {
                            bubbles: true
                        }));
                    }
                })
                google.maps.event.trigger(inputAddress, 'blur');
                setTimeout(() => autocomplete.close(), 100);
                // Update map with new location
                updateMap(lat, lng);

            });
        }

        function updateMap(lat, lng) {
            let location = new google.maps.LatLng(lat, lng);
            map.setCenter(location);
            marker.setPosition(location);
        }
    </script>
@endsection
