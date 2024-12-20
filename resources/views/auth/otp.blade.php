@extends('layouts.guest')
@section('title', 'OTP Login')
{{-- @section('customPageCSS') --}}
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

        .button:before {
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

        .button:after {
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

        .button:hover {
            color: #ffffff;
            border: 1px solid #F614CD;
        }

        .button:hover:before {
            top: -35%;
            background-color: #F614CD;
            transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }

        .button:hover:after {
            top: -45%;
            background-color: #F614CD;
            transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }

        .otp-input {
            width: 30px;
            aspect-ratio: 1 / 1;
            text-align: center;
            margin-right: 10px;
            font-size: 1.5rem;
        }
    </style>
{{-- @endsection --}}
@section('content')
<div class="container">
    <div class="row vh-100 ">
        <div class="col-12 align-self-center">
            <div class="auth-page">
                <div class="card auth-card shadow-lg">
                    <div class="card-body">
                        <div class="px-3">
                            <div class="auth-logo-box">
                                <a href="/" class="logo logo-admin"><img src="{{ URL::asset('images/masaya-favicon.png') }}" height="55" alt="logo" class="auth-logo"></a>
                            </div>
                            <!--end auth-logo-box-->

                            <div class="text-center auth-logo-text">
                                <h4 class="mt-0 mb-3 mt-5">Verification Code </h4>
                                <p class="text-muted mb-2">We have sent the code verification to <b>{{ $email }}</b>.</p>
                            </div>
                            <!--end auth-logo-text-->
                            @if(session('error'))
                                <div class="alert alert-danger" role="alert">
                                    {{session('error') }}
                                </div>
                            @endif
                            
                            <form method="POST" action="/adminLogin/otpLogin/{{ $id }}" class="auth-input" id="otpLogin">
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
                                <div class="mt-4">
                                    <button class="btn btn-primary w-100" type="submit" id="btnOtpLogin">Verify</button>
                                </div>
                            </form>
                            <!--end form-->
                            <div class="mt-2 text-center">
                                <form action="/adminResendOtp/{{$id}}" method="POST" id="resendOtp">
                                    @csrf
                                    <div class=" d-block ">
                                        <div class="custom-font-h6">
                                            Didn't get the code?
                                            <button type="submit" class="btn btn-default custom-font-h6 theme fs-bold" id="btnResend">
                                                Click to resend.
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!--end /div-->

                    </div>
                    <!--end card-body-->
                </div>
                <!--end card-->
            </div>
            <!--end auth-page-->
        </div>
        <!--end col-->
    </div>
    <!--end row-->
</div>

@endsection

@section('customPageJS')
    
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
        alert("resend")
        event.preventDefault()
        document.getElementById('resendOtp').submit()
    })
</script>
@endsection
