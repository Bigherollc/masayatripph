@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')

@section('title', 'Masaya Trip - Book Transport')

@section('customPageCSS')
    <style>
        /* Tailwind prefix reset to avoid conflicts with Bootstrap */
        .transport-wizard-container {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* Hide header and footer for full wizard experience */
        .wizard-fullscreen .header-nav,
        .wizard-fullscreen footer {
            display: none;
        }

        /* Custom scrollbar */
        .transport-wizard-container::-webkit-scrollbar {
            width: 6px;
        }

        .transport-wizard-container::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .transport-wizard-container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .transport-wizard-container::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
    </style>
@endsection

@section('content')
    @php
        $translations = [
            'transport_booking' => $masaya->translate('Transport Booking'),
            'booking_number' => $masaya->translate('Booking Number'),
            'trip_details' => $masaya->translate('Trip Details'),
            'service_type' => $masaya->translate('Service Type'),
            'payment_summary' => $masaya->translate('Payment Summary'),
            'total_paid' => $masaya->translate('Total Paid'),
            'contact_information' => $masaya->translate('Contact Information'),
            'car_hire' => $masaya->translate('Car Hire'),
            'secure_booking' => $masaya->translate('Secure Booking'),
            'base_fare' => $masaya->translate('Base Fare'),
            'booking_summary' => $masaya->translate('Booking Summary'),
            'estimated_total' => $masaya->translate('Estimated Total'),
            'please_select' => $masaya->translate('Please Select'),
            'full_name' => $masaya->translate('Full Name'),
            'upload_documents' => $masaya->translate('Upload Documents'),
            'booking_confirmed' => $masaya->translate('Booking Confirmed'),
            'thank_you_booking' => $masaya->translate('Thank You Booking'),
            'continue_booking' => $masaya->translate('Continue Booking'),
            'select_vehicle' => $masaya->translate('Select Vehicle'),
            'your_details' => $masaya->translate('Your Details'),
            'payment' => $masaya->translate('Payment'),
            'confirmation' => $masaya->translate('Confirmation'),
            'pickup_location' => $masaya->translate('Pickup Location'),
            'dropoff_location' => $masaya->translate('Dropoff Location'),
            'pickup_date' => $masaya->translate('Pickup Date'),
            'pickup_time' => $masaya->translate('Pickup Time'),
            'passengers' => $masaya->translate('Passengers'),
            'available_vehicles' => $masaya->translate('Available Vehicles'),
            'seats' => $masaya->translate('Seats'),
            'luggage' => $masaya->translate('Luggage'),
            'select_this_vehicle' => $masaya->translate('Select This Vehicle'),
            'guest_information' => $masaya->translate('Guest Information'),
            'special_requests' => $masaya->translate('Special Requests'),
            'optional' => $masaya->translate('Optional'),
            'agree_terms' => $masaya->translate('Agree Terms'),
            'terms_of_service' => $masaya->translate('Terms of Service'),
            'privacy_policy' => $masaya->translate('Privacy Policy'),
            'proceed_to_payment' => $masaya->translate('Proceed to Payment'),
            'back' => $masaya->translate('Back'),
            'next' => $masaya->translate('Next'),
            'processing' => $masaya->translate('Processing'),
            'select_payment_method' => $masaya->translate('Select Payment Method'),
            'pay_now' => $masaya->translate('Pay Now'),
            'view_booking' => $masaya->translate('View Booking'),
            'book_another' => $masaya->translate('Book Another'),
            'no_vehicles_available' => $masaya->translate('No Vehicles Available'),
            'email' => $masaya->translate('Email'),
            'phone_number' => $masaya->translate('Phone Number'),
            'first_name' => $masaya->translate('First Name'),
            'last_name' => $masaya->translate('Last Name'),
            // New keys for wizard steps
            'step_your_details' => $masaya->translate('Your Details'),
            'step_service_location' => $masaya->translate('Service & Location'),
            'step_select_vehicle' => $masaya->translate('Select Vehicle'),
            'step_payment' => $masaya->translate('Payment'),

            // New keys for CustomerInfo
            'lets_get_you' => $masaya->translate("Let's get you"),
            'moving' => $masaya->translate('moving'),
            'enter_details_ride_experience' => $masaya->translate(
                'Enter your details to start your premium ride experience.',
            ),
            'pickup_drop' => $masaya->translate('Pickup & Drop'),
            'point_to_point_service' => $masaya->translate('Point-to-point transfer service'),
            'hire_with_driver' => $masaya->translate('Hire with driver by the hour'),
            'continue_to_destination' => $masaya->translate('Continue to Destination'),
            'agree_to_terms_prefix' => $masaya->translate('By continuing, you agree to our'),
            'terms' => $masaya->translate('Terms'),
            'and' => $masaya->translate('and'),
            'premium' => $masaya->translate('PREMIUM'),
            'ride_experience' => $masaya->translate('RIDE EXPERIENCE'),
            'premium_comfort' => $masaya->translate('Premium comfort, every mile.'),
            'experience_difference' => $masaya->translate(
                'Experience the difference with our top-rated drivers and luxury fleet.',
            ),
        ];
    @endphp
    <div id="transport-wizard-root" class="transport-wizard-container" data-auth="{{ auth()->check() ? 'true' : 'false' }}"
        data-user="{{ auth()->check() ? json_encode(['id' => auth()->id(), 'name' => auth()->user()->firstName . ' ' . auth()->user()->lastName, 'email' => auth()->user()->email, 'phone' => auth()->user()->mobileNo ?? '']) : 'null' }}"
        data-translations="{{ json_encode($translations) }}"></div>
@endsection

@section('customPageJS')
    @viteReactRefresh
    @vite(['resources/js/React/TransportWizard/index.jsx'], 'build-root')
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
