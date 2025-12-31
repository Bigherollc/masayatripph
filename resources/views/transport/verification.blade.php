@extends('customer.components.layout')

@section('title', 'Transport Verification')

@section('customPageCSS')
    <style>
        .verification-container {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }

        .verification-card {
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: none;
            overflow: hidden;
            background: white;
            max-width: 500px;
            width: 100%;
        }

        .verification-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }

        .verification-icon {
            font-size: 3rem;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .otp-container {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 20px 0;
        }

        .otp-input {
            width: 50px;
            height: 60px;
            font-size: 1.5rem;
            text-align: center;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.2s;
            background-color: #fcfcfc;
        }

        .otp-input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
            outline: none;
            background-color: white;
        }

        .driver-code-input {
            letter-spacing: 2px;
            font-weight: 500;
            text-align: center;
            height: 50px;
        }

        .btn-verify {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
            transition: transform 0.2s;
        }

        .btn-verify:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.4);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .status-success {
            background-color: #d1fae5;
            color: #065f46;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid p-0 verification-container">
        <div class="verification-card">
            <div class="verification-header">
                <div class="verification-icon">
                    <i class="fa-solid fa-shield-check"></i>
                </div>
                <h4 class="mb-1 text-white fw-bold">Trip Verification</h4>
                <p class="mb-0 text-white-50" style="font-size: 0.9rem;">Secure your ride with Masaya Trip</p>
            </div>

            <div class="card-body p-4 p-md-5">
                @if (session('success'))
                    <div class="text-center py-4">
                        <div class="mb-3 text-success">
                            <i class="fa-regular fa-circle-check" style="font-size: 4rem;"></i>
                        </div>
                        <h5 class="fw-bold text-success mb-3">Verified Successfully!</h5>
                        <p class="text-muted mb-4">{{ session('success') }}</p>
                        <a href="{{ url('/') }}" class="btn btn-outline-primary rounded-pill px-4">Return Home</a>
                    </div>
                @else
                    @if ($errors->any())
                        <div
                            class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4 rounded-3 text-center">
                            <i class="fa-solid fa-circle-exclamation me-1"></i>
                            @foreach ($errors->all() as $error)
                                <div class="d-block">{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    @if (isset($booking_number) && $booking_number)
                        <form action="{{ url('/transport/verification') }}" method="POST" id="verificationForm">
                            @csrf

                            {{-- Completely hidden booking number as requested --}}
                            <input type="hidden" name="booking_number" value="{{ $booking_number }}">

                            <div class="form-group mb-4">
                                <label
                                    class="form-label text-center w-100 text-muted small fw-bold text-uppercase mb-3">Enter
                                    6-Digit Verification Code</label>
                                <div class="otp-container">
                                    @for ($i = 0; $i < 6; $i++)
                                        <input type="text" class="otp-input" maxlength="1" pattern="[0-9]"
                                            inputmode="numeric" required>
                                    @endfor
                                </div>
                                <input type="hidden" name="otp" id="otpValue">
                                <div class="text-center text-muted small">
                                    Check your email for the verification code
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label for="drivers_code"
                                    class="form-label text-muted small fw-bold text-uppercase">Driver's
                                    Secret Code</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i
                                            class="fa-solid fa-user-shield text-muted"></i></span>
                                    <input type="password"
                                        class="form-control form-control-lg border-start-0 ps-0 driver-code-input"
                                        id="drivers_code" name="drivers_code" placeholder="ENTER CODE" required>
                                </div>
                            </div>

                            <button type="submit"
                                class="btn btn-primary btn-lg w-100 btn-verify text-white rounded-3 mt-2">
                                Verify Booking <i class="fa-solid fa-arrow-right ms-2"></i>
                            </button>
                        </form>
                    @else
                        {{-- Logic: If no booking reference, do not allow submit / hide form --}}
                        <div class="text-center py-5">
                            <div class="mb-3 text-warning">
                                <i class="fa-solid fa-link-slash" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Invalid Verification Link</h5>
                            <p class="text-muted mb-4 small">
                                We could not find a valid booking in your link. <br>
                                Please ensure you are accessing this page directly from your booking confirmation email.
                            </p>
                            <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-pill px-4 btn-sm">Return
                                Home</a>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.otp-input');
            const hiddenOtp = document.getElementById('otpValue');
            const form = document.getElementById('verificationForm');

            // Function to update hidden input
            function updateHiddenOtp() {
                let otp = '';
                inputs.forEach(input => {
                    otp += input.value;
                });
                hiddenOtp.value = otp;
            }

            inputs.forEach((input, index) => {
                // Handle input
                input.addEventListener('input', function(e) {
                    // Allow only numbers
                    this.value = this.value.replace(/[^0-9]/g, '');

                    if (this.value.length === 1) {
                        // Move to next input
                        if (index < inputs.length - 1) {
                            inputs[index + 1].focus();
                        }
                    }
                    updateHiddenOtp();
                });

                // Handle backspace
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && this.value.length === 0) {
                        if (index > 0) {
                            inputs[index - 1].focus();
                        }
                    }
                });

                // Handle paste
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const pastedData = e.clipboardData.getData('text').replace(/[^0-9]/g, '').slice(
                        0, 6);

                    if (pastedData) {
                        pastedData.split('').forEach((char, i) => {
                            if (index + i < inputs.length) {
                                inputs[index + i].value = char;
                            }
                        });

                        // Focus next empty or last
                        const nextIndex = Math.min(index + pastedData.length, inputs.length - 1);
                        inputs[nextIndex].focus();
                        updateHiddenOtp();
                    }
                });
            });

            // Form submission handling
            if (form) {
                // Form submission handling
                if (form) {
                    form.addEventListener('submit', function(e) {
                        updateHiddenOtp(); // Ensure latest value
                        console.log('OTP Length:', hiddenOtp.value.length);

                        if (hiddenOtp.value.length !== 6) {
                            e.preventDefault();
                            console.log('Form submission blocked: OTP incomplete');
                            // Show visual feedback
                            inputs.forEach(input => {
                                if (!input.value) input.style.borderColor = 'red';
                            });
                            // Optional: Add a shake animation or alert for clarity
                            // alert('Please enter the complete 6-digit OTP code.');
                        } else {
                            console.log('Form submitting with OTP:', hiddenOtp.value);
                            form.submit();
                        }
                    });
                }
            }
        });
    </script>
@endsection
