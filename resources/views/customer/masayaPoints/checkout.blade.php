@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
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

        .iti__country-list {
            display: flex;
            flex-direction: column;
            width: 280px;
            max-height: 500px;
            overflow-y: auto;
            font-size: 12px;
        }

        .iti__country-list .iti__country {
            display: flex;
            align-items: center;
            padding: 8px 10px;
        }

        .iti__country-list .iti__country:hover {
            background-color: #f1f1f1;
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

        .form-control:focus {
            border: 1px solid #F614CD !important;
            outline: none;
            box-shadow: none !important;
        }

        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }
    </style>
@endsection
@section('content')

    <section class="trending pt-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-xl-8">
                    <div class="single-content">
                        <nav aria-label="breadcrumb" class="d-block">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/masayaPoints">{{ $masaya->translate('Store') }}</a></li>
                                <li class="breadcrumb-item active text-muted" aria-current="page">
                                    {{ $masaya->translate('Checkout') }}</li>
                            </ul>
                        </nav>




                        <div class="d-flex flex-column border mt-2 p-3 rounded shadow-sm">
                            <div class="custom-font-h2 mb-1 theme">{{ $masaya->translate('Purchase Points') }}</div>
                            {{-- <p class="custom-font-h6">
                                You Selected: 4000 - 10000 Masaya Points
                            </p> --}}

                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <div class="form-group mb-2">
                                        <label class="custom-font-h6 m-0" for="points">
                                            {{ $masaya->translate('Enter the Number of Points You Wish to Purchase') }} <span class="text-danger">*</span>
                                        </label>
                                        {{-- <input class="customInput" type="number" id="points" placeholder="" value="{{ $value }}" required step="1000"
                                            oninput="if(this.value <= '1000') this.value = 1000"> --}}
                                        <div class="d-flex gap-2">
                                            <input class="customInput" type="number" id="points" placeholder="" value="{{ $value }}" required step="1000" min="1000"
                                                oninput="if(this.value < 1000) this.value = 1000;">
                                            <button type="button" class="bg-theme text-white btn btn-decrement-points" onClick="incrementPoints(-1000)">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                                </svg>
                                            </button>
                                            <button type="button" class="bg-theme text-white btn btn-increment-points" onClick="incrementPoints(1000)">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                </svg>
                                            </button>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- Button Here --}}
                    </div>


                </div>
                <!-- sidebar starts -->
                <div class="col-lg-5 col-xl-4">
                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            <div class="border rounded mt-5 p-4 py-6 shadow-sm">
                                <div class="mb-1 text-dark custom-font-h2">{{ $masaya->translate('Price Details') }}</div>
                                <div class="d-flex justify-content-between p-1">
                                    <small class="theme" id="quantityText">{{ $masaya->translate('Quantity') }}</small>
                                    <small class="theme" id="quantity">{{ number_format($value, 2) }}</small>
                                </div>
                                <div class="d-flex justify-content-between p-1">
                                    <small class="theme" id="additional">{{ $masaya->translate('Bonus') }}</small>
                                    <small class="theme" id="bonus">0</small>
                                </div>
                                <div class="d-flex justify-content-between p-1">
                                    <small class="theme">{{ $masaya->translate('Total Points') }}</small>
                                    <small class="theme" id="totalPoints">{{ number_format($totalMasayaPoints, 2) }}</small>
                                </div>
                                @if ($mop == 'money')
                                    <div class="d-flex justify-content-between p-1" style="border-bottom:1px dashed black;">
                                        <small class="theme">{{ $masaya->translate('Unit Price') }}</small>
                                        <small class="theme">{{ $masaya->convert($masayaPoint) }}</small>
                                    </div>
                                @else
                                    <div class="d-flex justify-content-between p-1" style="border-bottom:1px dashed black;">
                                        <small class="theme">{{ $masaya->translate('Unit Price (Epic Points)') }}</small>
                                        <small class="theme">{{ $epicPointValue }} pts</small>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between p-1">
                                    <div class="custom-font-h6">{{ $masaya->translate('Total') }}</div>
                                    @if ($mop == 'money')
                                        <div class="custom-font-h2 fw-bold text-dark" id="total">{{ $masaya->convert($masayaPoint * $value) }}</div>
                                    @else
                                        <div class="custom-font-h2 fw-bold text-dark" id="totalEpic">{{ number_format($value * $epicPointValue) }} pts</div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-2">
                @if ($mop == 'money')
                    <div class="col-md-8 col-xl-8 px-1">
                        <div class="booking-term mt-3">
                            <form action="/masayaPoints/payment/paymaya" id="confirmBankPayment" method="POST">
                                @csrf
                                <div class="d-lg-flex justify-content-between align-items-center">
                                    <div class="gap-1 form-group mb-2 custom-font-h6">
                                        <input type="checkbox" id="tnc" required {{ old('tnc') == 'on' ? 'checked' : '' }}>{{ $masaya->translate(' By continuing, you agree to the') }} <a
                                            class="theme fw-bold" href="/terms-and-conditions"
                                            target="_blank">{{ $masaya->translate('Terms and
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Conditions.') }}</a><br>
                                        <small id="tncError" hidden style="color: red">{{ $masaya->translate('Agree to Terms and Conditions first.') }}</small>
                                    </div>
                                    <input type="hidden" name="masayaPoints" value="{{ $value }}" class="masaya-points">
                                    <input type="hidden" name="tid" value="{{ $tid }}">
                                    <input type="hidden" name="type" value="{{ $type }}">
                                    <button type="submit" id="btnBankPayment" class="nir-btn" style="max-width:20rem; width:100%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                                        </svg>
                                        {{ $masaya->translate('Pay using Debit / Credit Card') }}
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                @else
                    <div class="col-md-8 col-xl-8 px-1">
                        <div class="booking-term p-3 mt-3">
                            <form action="/masayaPoints/payment/epicPoints/{{ $tid }}" id="confirmEpicPointsPayment" method="GET">
                                @csrf
                                <div class="d-lg-flex justify-content-between align-items-center">
                                    <div class="gap-1 form-group mb-2 w-75 custom-font-h6">
                                        <input type="checkbox" id="tnc" name="tnc" required {{ old('tnc') == 'on' ? 'checked' : '' }}>
                                        {{ $masaya->translate('By continuing, you agree to the') }}<a class="theme fw-bold" href="/terms-and-conditions"
                                            target="_blank">{{ $masaya->translate('Terms and
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Conditions.') }}</a><br>
                                        <small id="tncError" hidden style="color: red">{{ $masaya->translate('Agree to Terms and Conditions first.') }}</small>
                                    </div>
                                    <input type="hidden" name="masayaPoints" value="{{ $value }}" class="masaya-points">
                                    <input type="hidden" name="tid" value="{{ $tid }}">
                                    <input type="hidden" name="type" value="{{ $type }}">
                                    <button type="submit" id="btnEpicPoints" class="nir-btn" style="max-width:20rem; width:100%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m21 7.5-2.25-1.313M21 7.5v2.25m0-2.25-2.25 1.313M3 7.5l2.25-1.313M3 7.5l2.25 1.313M3 7.5v2.25m9 3 2.25-1.313M12 12.75l-2.25-1.313M12 12.75V15m0 6.75 2.25-1.313M12 21.75V19.5m0 2.25-2.25-1.313m0-16.875L12 2.25l2.25 1.313M21 14.25v2.25l-2.25 1.313m-13.5 0L3 16.5v-2.25" />
                                        </svg>
                                        {{ $masaya->translate('Pay with Epic Points') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
            {{-- </div> --}}
    </section>
@endsection

@section('customPageJS')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script>
        function incrementPoints(amount) {
            var input = document.getElementById('points');
            var currentValue = parseInt(input.value) || 1000;
            var newValue = currentValue + amount;
            if (newValue >= 1000) {
                input.value = newValue;
                $('#points').trigger('change');
            }
        }
    </script>
    <script>
        $('#points').on('keydown', function() {
            return false;
        })
        $('#points').on('change', function() {
            var value = parseFloat('<?php echo $masayaPoint; ?>')
            var points = parseFloat($('#points').val())
            var total = (points * value)
            var mop = "<?php echo $mop; ?>"
            var epicPointValue = parseFloat('<?php echo $epicPointValue; ?>')

            $('.masaya-points').val(points)
            var quantity = points
            if (points >= 4000 && points <= 10000) {
                var bonus = points * 15 / 100
                var totalPoints = bonus + points
                $('#additional').html('Bonus (15% more)')
                $('#bonus').html(bonus.toLocaleString())
                $('#totalPoints').html(totalPoints.toLocaleString())
            } else if (points > 10000) {
                var bonus = points * 25 / 100
                var totalPoints = bonus + points
                $('#additional').html('Bonus (25% more)')
                $('#bonus').html(bonus.toLocaleString())
                $('#totalPoints').html(totalPoints.toLocaleString())
            } else {
                $('#quantityText').html('Quantity')
                $('#additional').html('Bonus')
                $('#bonus').html('0')
                $('#totalPoints').html(points.toLocaleString())
            }
            $('#quantity').html(points.toLocaleString())

            if (mop == 'money') {
                $.ajax({
                    type: 'GET',
                    url: '/masayaPoints/convert/' + total,
                    success: function(data) {
                        $('#subtotal').html(data)
                        $('#total').html(data)
                    }
                });
            } else {
                var totalEpic = points * epicPointValue;
                $('#totalEpic').html(totalEpic.toLocaleString() + ' pts')
            }
        })
        $('#btnBankPayment').on('click', function(event) {
            event.preventDefault()
            var tnc = document.getElementById('tnc').checked
            if (!tnc) {
                $('#tncError').attr('hidden', false)
            } else {
                document.getElementById('confirmBankPayment').submit()
            }
        })
        $('#btnEpicPoints').on('click', function(event) {
            event.preventDefault()
            var tnc = document.getElementById('tnc').checked
            if (!tnc) {
                $('#tncError').attr('hidden', false)
            } else {
                document.getElementById('confirmEpicPointsPayment').submit()
            }
        })
    </script>
@endsection
