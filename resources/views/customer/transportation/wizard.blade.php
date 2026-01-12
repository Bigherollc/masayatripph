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

            // New keys for ServiceSelection
            'error_pickup_location_required' => $masaya->translate('Pickup location is required'),
            'error_dropoff_location_required' => $masaya->translate('Drop-off location is required'),
            'error_date_required' => $masaya->translate('Date is required'),
            'error_time_required' => $masaya->translate('Time is required'),
            'error_duration_required' => $masaya->translate('Duration is required'),
            'where_do_you' => $masaya->translate('Where do you'),
            'want_to_go' => $masaya->translate('want to go?'),
            'enter_route_details' => $masaya->translate(
                'Enter your route and pickup time to get the best ride options.',
            ),
            'enter_pickup_rental' => $masaya->translate('Enter your pickup location and rental duration.'),
            'enter_pickup_address' => $masaya->translate('Enter pickup address'),
            'dropoff_destination' => $masaya->translate('Drop-off Destination'),
            'enter_destination' => $masaya->translate('Enter destination'),
            'schedule' => $masaya->translate('Schedule'),
            'date' => $masaya->translate('Date'),
            'time' => $masaya->translate('Time'),
            'duration' => $masaya->translate('Duration'),
            'half_day' => $masaya->translate('Half Day'),
            'daily' => $masaya->translate('Daily'),
            'half_day_unit' => $masaya->translate('half-day'),
            'day_unit' => $masaya->translate('day'),
            'map_preview_unavailable' => $masaya->translate('Map preview not available'),
            'enter_addresses_above' => $masaya->translate('Please enter addresses above'),

            // New keys for PaymentStep
            'error_full_name_required' => $masaya->translate('Full name is required'),
            'error_email_required' => $masaya->translate('Email is required'),
            'error_invalid_email' => $masaya->translate('Please enter a valid email'),
            'error_phone_required' => $masaya->translate('Phone number is required'),
            'error_booking_creation_failed' => $masaya->translate('Failed to create booking'),
            'error_booking_failed_retry' => $masaya->translate('Failed to create booking. Please try again.'),
            'error_payment_verification_failed' => $masaya->translate('Payment verification failed'),
            'error_payment_failed' => $masaya->translate('Payment failed'),
            'error_load_payment_form' => $masaya->translate(
                'Failed to load payment form. Please refresh and try again.',
            ),
            'error_select_payment_method' => $masaya->translate('Please select a payment method'),
            'error_payment_confirmation_failed' => $masaya->translate('Failed to confirm payment'),
            'error_booking_process_failed' => $masaya->translate('Failed to process booking. Please try again.'),
            'secure_payment' => $masaya->translate('Secure Payment'),
            'choose_payment_method' => $masaya->translate('Choose your payment method to complete the booking.'),
            'full_name' => $masaya->translate('Full Name'),
            'payment_method' => $masaya->translate('Payment Method'),
            'loading_payment_methods' => $masaya->translate('Loading payment methods...'),
            'creating_booking' => $masaya->translate('Creating booking...'),
            'loading_payment_form' => $masaya->translate('Loading payment form...'),
            'special_requests_optional' => $masaya->translate('Special Requests (Optional)'),
            'any_special_requirements' => $masaya->translate('Any special requirements for your trip...'),
            'ssl_encrypted' => $masaya->translate('SSL ENCRYPTED'),
            'confirm_and_pay' => $masaya->translate('Confirm and Pay'),
            'agree_to_terms_prefix_button' => $masaya->translate('By clicking the button above, you agree to our'),
            'agree_to_terms_prefix_payment' => $masaya->translate('By completing payment, you agree to our'),
            'terms_of_service' => $masaya->translate('Terms of Service'),
            'privacy_policy' => $masaya->translate('Privacy Policy'),
            'pickup' => $masaya->translate('Pickup'),
            'dropoff' => $masaya->translate('Drop-off'),
            'base_fare' => $masaya->translate('Base Fare'),
            'taxes_and_fees' => $masaya->translate('Taxes & Fees'),
            'total' => $masaya->translate('Total'),
            'need_help' => $masaya->translate('Need help?'),
            'contact_support_team' => $masaya->translate('Contact our 24/7 support team'),
            'chat_with_support' => $masaya->translate('Chat with Support'),
            'back_to_vehicle_selection' => $masaya->translate('Back to Vehicle Selection'),

            // New keys for VehicleSelection
            'error_loading_vehicles_retry' => $masaya->translate(
                'Failed to load available vehicles. Please try again.',
            ),
            'finding_available_vehicles' => $masaya->translate('Finding available vehicles...'),
            'error_loading_vehicles' => $masaya->translate('Error Loading Vehicles'),
            'try_again' => $masaya->translate('Try Again'),
            'choose_your' => $masaya->translate('Choose your'),
            'ride' => $masaya->translate('ride'),
            'select_premium_fleet' => $masaya->translate('Select from our premium fleet of vehicles'),
            'all_vehicles' => $masaya->translate('All Vehicles'),
            'no_vehicles_available' => $masaya->translate('No vehicles available for this service'),
            'passengers' => $masaya->translate('passengers'),
            'bags' => $masaya->translate('bags'),
            'or' => $masaya->translate('or'),
            'points' => $masaya->translate('Points'),
            'selected' => $masaya->translate('Selected'),
            'booking_summary' => $masaya->translate('Booking Summary'),
            'service' => $masaya->translate('Service'),
            'car_hire' => $masaya->translate('Car Hire'),
            'not_set' => $masaya->translate('Not set'),
            'duration_label' => $masaya->translate('Duration:'),
            'hour_unit' => $masaya->translate('hour(s)'),
            'estimated_total' => $masaya->translate('Estimated Total'),
            'continue_to_payment' => $masaya->translate('Continue to Payment'),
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
