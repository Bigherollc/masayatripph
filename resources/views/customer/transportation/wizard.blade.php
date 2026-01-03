@extends('customer.components.layout')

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
            'transport_booking' => __('messages.transport_booking'),
            'booking_number' => __('messages.booking_number'),
            'trip_details' => __('messages.trip_details'),
            'service_type' => __('messages.service_type'),
            'payment_summary' => __('messages.payment_summary'),
            'total_paid' => __('messages.total_paid'),
            'contact_information' => __('messages.contact_information'),
            'car_hire' => __('messages.car_hire'),
            'secure_booking' => __('messages.secure_booking'),
            'base_fare' => __('messages.base_fare'),
            'booking_summary' => __('messages.booking_summary'),
            'estimated_total' => __('messages.estimated_total'),
            'please_select' => __('messages.please_select'),
            'full_name' => __('messages.full_name'),
            'upload_documents' => __('messages.upload_documents'),
            'booking_confirmed' => __('messages.booking_confirmed'),
            'thank_you_booking' => __('messages.thank_you_booking'),
            'continue_booking' => __('messages.continue_booking'),
            'select_vehicle' => __('messages.select_vehicle'),
            'your_details' => __('messages.your_details'),
            'payment' => __('messages.payment'),
            'confirmation' => __('messages.confirmation'),
            'pickup_location' => __('messages.pickup_location'),
            'dropoff_location' => __('messages.dropoff_location'),
            'pickup_date' => __('messages.pickup_date'),
            'pickup_time' => __('messages.pickup_time'),
            'passengers' => __('messages.passengers'),
            'available_vehicles' => __('messages.available_vehicles'),
            'seats' => __('messages.seats'),
            'luggage' => __('messages.luggage'),
            'select_this_vehicle' => __('messages.select_this_vehicle'),
            'guest_information' => __('messages.guest_information'),
            'special_requests' => __('messages.special_requests'),
            'optional' => __('messages.optional'),
            'agree_terms' => __('messages.agree_terms'),
            'terms_of_service' => __('messages.terms_of_service'),
            'privacy_policy' => __('messages.privacy_policy'),
            'proceed_to_payment' => __('messages.proceed_to_payment'),
            'back' => __('messages.back'),
            'next' => __('messages.next'),
            'processing' => __('messages.processing'),
            'select_payment_method' => __('messages.select_payment_method'),
            'pay_now' => __('messages.pay_now'),
            'view_booking' => __('messages.view_booking'),
            'book_another' => __('messages.book_another'),
            'no_vehicles_available' => __('messages.no_vehicles_available'),
            'email' => __('messages.email'),
            'phone_number' => __('messages.phone_number'),
            'first_name' => __('messages.first_name'),
            'last_name' => __('messages.last_name'),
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
