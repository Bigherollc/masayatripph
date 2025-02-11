@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - OTP Login')
@section('customPageCSS')
    <style>
        input::placeholder {

            opacity: 0.5;

        }

        input::-ms-input-placeholder {
            opacity: 0.5;
        }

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

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        .buttonv1:before {
            content: "";
            position: absolute;
            left: 50%;
            transform: translateX(-50%) scaleY(1) scaleX(1.25);
            top: 100%;
            width: 140%;
            height: 180%;
            background-color: rgba(0, 0, 0, 0.05);
            border-radius: 50%;
            display: block;
            transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
            z-index: -1;
        }

        .buttonv1:after {
            content: "";
            position: absolute;
            left: 55%;
            transform: translateX(-50%) scaleY(1) scaleX(1.45);
            top: 180%;
            width: 160%;
            height: 190%;
            background-color: #F614CD;
            border-radius: 50%;
            display: block;
            transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
            z-index: -1;
        }

        .buttonv1:hover {
            color: #ffffff;
            border: 1px solid #F614CD;
        }

        .buttonv1:hover:before {
            top: -35%;
            background-color: #F614CD;
            transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }

        .buttonv1:hover:after {
            top: -45%;
            background-color: #F614CD;
            transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }

        .otp-input {
            width: 40px;
            aspect-ratio: 1 / 1;
            text-align: center;
            margin-right: 10px;
            font-size: 1.5rem;
            border-color: #17233e !important;
        }
    </style>
@endsection
@section('content')

    <section class="trending pt-0">
        <div class="container d-flex justify-content-center">
            <div style="width:100%; max-width: 380px;">

                <div class="d-flex flex-column justify-content-center mt-4">
                    {{-- RESPONSE MESSAGE STARTS HERE --}}
                    @if (session('otpMessage') !== null)
                        <div class="alert alert-danger mb-5 pb-2 pt-2 px-2" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon"></i>
                            <small class="font-weight-bold">{{ session('otpMessage') }}</small>
                            <br>
                        </div>
                    @endif
                    {{-- ENDS HERE --}}
                    <div class="text-center fs-2 fw-bold text-dark">Verification Code</div>
                    <p class="text-center mb-3">We have sent the code verification to your email address.</p>
                    <form method="POST" action="/otp/{{ $id }}" class="auth-input" id="otpLogin">
                        @csrf
                        <div class="d-flex justify-content-center mb-2">
                            <input id="otp-1" type="text" maxlength="1" class="form-control otp-input" required autofocus>
                            <input id="otp-2" type="text" maxlength="1" class="form-control otp-input" required>
                            <input id="otp-3" type="text" maxlength="1" class="form-control otp-input" required>
                            <input id="otp-4" type="text" maxlength="1" class="form-control otp-input" required>
                            <input id="otp-5" type="text" maxlength="1" class="form-control otp-input" required>
                            <input id="otp-6" type="text" maxlength="1" class="form-control otp-input" required>
                        </div>


                        <input type="hidden" id="otp" name="otp" value="{{ old('otp') }}">
                        <input type="hidden" name="successRedirectUrl" id="successRedirectUrl" value="{{ $successRedirectUrl }}">
                        <div class="mt-4">
                            <button class="nir-btn-black w-100" type="submit" id="btnOtpLogin">Verify</button>
                        </div>
                    </form>
                </div>
                <div class="mt-2 text-center">
                    <form action="/resendOtp/{{ $id }}" method="POST" id="resendOtp">
                        @csrf

                        <div class=" d-block ">
                            <div class="custom-font-h6">
                                Didn't get the code?
                                <button type="submit" class="bg-transparent custom-font-h6 theme fs-bold" id="btnResend">
                                    Click to resend.
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="successRedirectUrl" id="successRedirectUrl" value="{{ $successRedirectUrl }}">
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection


@section('customPageJS')
    {{-- <script>
        document.querySelectorAll('.otp-input').forEach(function(element, index) {
            element.addEventListener('input', function() {
                if (this.value.length === 1 && index < 5) {
                    document.getElementById(`otp-${index + 2}`).focus();
                }
                combineOtp();
            });
        });

        function combineOtp() {
            let otp = '';
            for (let i = 1; i <= 6; i++) {
                otp += document.getElementById(`otp-${i}`).value;
            }
            document.getElementById('otp').value = otp;
        }

        $('#btnOtpLogin').on('click', function(event) {
            event.preventDefault();
            combineOtp();
            document.getElementById('otpLogin').submit();
        });

        $('#btnResend').on('click', function(event) {
            event.preventDefault()
            document.getElementById('resendOtp').submit()
        })
    </script> --}}
    <script>
        const otpInputs = document.querySelectorAll('.otp-input');

        otpInputs.forEach((element, index) => {
            element.addEventListener('input', function() {
                // Auto-move to the next input if a single digit is entered
                if (this.value.length === 1 && index < 5) {
                    otpInputs[index + 1].focus();
                }
                combineOtp();
            });

            // Handle paste event to auto-fill OTP fields
            element.addEventListener('paste', function(event) {
                const pastedData = event.clipboardData.getData('text').trim();

                // If pasted data length is 6, fill each input
                if (pastedData.length === 6) {
                    for (let i = 0; i < 6; i++) {
                        otpInputs[i].value = pastedData[i];
                    }
                    otpInputs[5].focus(); // Focus on the last input after pasting
                    combineOtp();
                }
                event.preventDefault();
            });
        });

        // Combine OTP function to aggregate values of all fields
        function combineOtp() {
            let otp = '';
            otpInputs.forEach(input => {
                otp += input.value;
            });
            document.getElementById('otp').value = otp;
        }

        $('#btnOtpLogin').on('click', function(event) {
            event.preventDefault();

            $(this).attr('disabled', true).text('Verifying...');

            combineOtp();
            document.getElementById('otpLogin').submit();
        });

        $('#btnResend').on('click', function(event) {
            event.preventDefault()
            document.getElementById('resendOtp').submit()
        })
    </script>
@endsection
