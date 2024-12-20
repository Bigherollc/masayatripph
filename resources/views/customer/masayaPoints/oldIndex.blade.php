@extends('customer.components.layout')
@section('title', 'Masaya Trip - Masaya Points')
@section('customPageCSS')
    <style>
        .custom-font-h1 {
            font-weight: 600 !important;
            font-size: 32px;
            color: black !important;
        }

        .custom-font-h2 {
            font-weight: 500;
            font-size: 20px;
        }

        .custom-font-h3 {
            font-weight: 500;
            font-size: 16px;
        }

        .custom-font-h5 {
            font-weight: 500;

        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        .custom-font-h7 {
            font-size: 12px;
        }

        .discount-container {
            height: 4rem;
        }

        .coin {
            width: 22px;
            height: 22px;
            background-color: #000;
            border-radius: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }


        .breaker {
            margin: 42px 0;
        }

        .breaker span {
            position: absolute;
            width: 100%;
            height: 1px;
            background-color: #F614CD;
            z-index: 1;
        }

        .breaker div {
            background: #ffffff;
            position: absolute;

            z-index: 2;
            padding: 0 8px;
            border-right: 1px solid #F614CD;
            border-left: 1px solid #F614CD;
        }

        .custom-button {
            border: 1px solid #F614CD;
            border-radius: 10px;
            padding: 6px 12px;
            color: #F614CD;
            transition: all 0.2s ease-in-out;
        }

        .custom-button:hover {
            background: #F614CD;
            color: white;
        }

        .custom-button.active {
            background: #F614CD;
            color: white;
        }
    </style>
@endsection
@section('content')
    <section class="pt-1">
        <div class="container">
            <div class="header d-flex justify-content-between align-items-end">
                <div class="fs-2 text-dark custom-font-h5">Masaya Store</div>
                <div class="d-flex gap-1 text-dark align-items-center">
                    <div class="coin custom-font-h7 text-white p-1">M</div>
                    <div class="custom-font-h5">20,000</div>
                </div>
            </div>
            <div class="d-flex gap-2 my-3">
                <a href="#money" class="custom-button" id="moneyBtn">Money</a>
                <a href="#epicPoints" class="custom-button" id="epicPointsBtn">Epic Points</a>
            </div>

            <div class="row">
                <div class="col-sm-6 col-md-4 col-lg-3 p-2">
                    <div class="position-relative border bg-white shadow-s p-3 rounded overflow-hidden">
                        <div class="d-flex align-items-center gap-1">
                            <div class="coin custom-font-h7 text-white p-1">M</div>
                            <div class="text-dark custom-font-h5">Masaya Points</div>
                        </div>
                        <div class="position-relative discount-container">
                            <div class="fs-2 fw-bold text-dark theme">1000-3000</div>
                            {{-- Show this if points > 4000 --}}
                            {{-- <div class="position-absolute bottom-0 start-0">
                                <div class="text-dark custom-font-h5">15% Bonus</div>
                            </div> --}}
                        </div>
                        <div class="d-flex justify-content-center mb-2">
                            <img src="{{ asset('images/masayaPoints/masayaPoints.png') }}" class="img-fluid" ; style="max-height: 170px;" alt="Points">
                        </div>
                        <div class="position-absolute bottom-0 start-0 w-100">
                            <button class="w-100 py-1 custom-font-h5 bg-theme text-white">
                                <span class="moneyPrice">PHP 1,299.00</span>
                                <span class="epicPointsPrice d-none">1,200.00 EPIC POINTS</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3 p-2">
                    <div class="position-relative border bg-white shadow-s p-3 rounded overflow-hidden">
                        <div class="d-flex align-items-center gap-1">
                            <div class="coin custom-font-h7 text-white p-1">M</div>
                            <div class="text-dark custom-font-h5">Masaya Points</div>
                        </div>
                        <div class="position-relative discount-container">
                            <div class="fs-2 fw-bold text-dark theme">4000 - 10000</div>
                            {{-- Hide this if points < 4000 --}}
                            <div class="position-absolute bottom-0 start-0">
                                <div class="text-dark custom-font-h5">15% Bonus</div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center mb-2">
                            <img src="{{ asset('images/masayaPoints/masayaPoints.png') }}" class="img-fluid" ; style="max-height: 170px;" alt="Points">
                        </div>
                        <div class="position-absolute bottom-0 start-0 w-100">
                            <button class="w-100 py-1 custom-font-h5 bg-theme text-white">
                                <span class="moneyPrice">PHP 1,399.00</span>
                                <span class="epicPointsPrice d-none">1,400.00 EPIC POINTS</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            {{-- <div class="breaker position-relative d-flex flex-column align-items-center justify-content-center w-100">
                <span class="breaker"></span>
                <div class="text-center fs-5 fw-bold theme">Epic Points</div>
            </div>

            <div class="row">
                <div class="col-sm-6 col-md-4 col-lg-3 p-2">
                    <div class="position-relative border bg-white shadow-s p-3 rounded overflow-hidden">
                        <div class="d-flex align-items-center gap-1">
                            <div class="coin custom-font-h7 text-white p-1">M</div>
                            <div class="text-dark custom-font-h5">Masaya Points</div>
                        </div>
                        <div class="position-relative discount-container">
                            <div class="fs-2 fw-bold text-dark theme">1000-3000</div>
            
                        </div>
                        <div class="d-flex justify-content-center mb-2">
                            <img src="{{ asset('images/masayaPoints/masayaPoints.png') }}" class="img-fluid" ; style="max-height: 170px;" alt="Points">
                        </div>
                        <div class="position-absolute bottom-0 start-0 w-100">
                            <button class="w-100 py-1 custom-font-h5 bg-theme text-white text-uppercase">
                                1,200.00 Epic Pts
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3 p-2">
                    <div class="position-relative border bg-white shadow-s p-3 rounded overflow-hidden">
                        <div class="d-flex align-items-center gap-1">
                            <div class="coin custom-font-h7 text-white p-1">M</div>
                            <div class="text-dark custom-font-h5">Masaya Points</div>
                        </div>
                        <div class="position-relative discount-container">
                            <div class="fs-2 fw-bold text-dark theme">4000 - 10000</div>
                        
                            <div class="position-absolute bottom-0 start-0">
                                <div class="text-dark custom-font-h5">15% Bonus</div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center mb-2">
                            <img src="{{ asset('images/masayaPoints/masayaPoints.png') }}" class="img-fluid" ; style="max-height: 170px;" alt="Points">
                        </div>
                        <div class="position-absolute bottom-0 start-0 w-100">
                            <button class="w-100 py-1 custom-font-h5 bg-theme text-white text-uppercase">
                                4,800.00 Epic Pts
                            </button>
                        </div>
                    </div>
                </div>
            </div> --}}

        </div>

    </section>
@endsection

@section('customPageJS')
    <script>
        function updatePriceDisplay() {
            const moneyPrices = document.querySelectorAll('.moneyPrice');
            const epicPointsPrices = document.querySelectorAll('.epicPointsPrice');
            const hash = window.location.hash;

            document.getElementById('moneyBtn').classList.remove('active');
            document.getElementById('epicPointsBtn').classList.remove('active');

            if (hash === '#epicPoints') {
                moneyPrices.forEach(price => price.classList.add('d-none'));
                epicPointsPrices.forEach(price => price.classList.remove('d-none'));
                document.getElementById('epicPointsBtn').classList.add('active');
            } else {
                moneyPrices.forEach(price => price.classList.remove('d-none'));
                epicPointsPrices.forEach(price => price.classList.add('d-none'));
                document.getElementById('moneyBtn').classList.add('active');
            }
        }


        document.getElementById('moneyBtn').addEventListener('click', () => {
            window.location.hash = 'money';
            updatePriceDisplay();
        });

        document.getElementById('epicPointsBtn').addEventListener('click', () => {
            window.location.hash = 'epicPoints';
            updatePriceDisplay();
        });

        window.addEventListener('load', updatePriceDisplay);
        window.addEventListener('hashchange', updatePriceDisplay);
    </script>
@endsection
