@extends('customer.components.layout')

@section('title', 'Masaya Trip - Destinations')
@section('content')

    <body class="bg-gray-100">
        @viteReactRefresh
        @vite('resources/js/React/Visa/index.jsx')
        <div id="app">

        </div>
        <div class="container mx-auto p-4">
            <h1 class="text-2xl font-bold mb-4">Visa Appointment Form</h1>
            <form id="visa-appointment-form" method="POST" action="{{ route('visa.appointment.step') }}">
                @csrf
                <div id="step-content">
                    <!-- Step 1: Place of Origin -->
                    @include('customer.visa.components.visa-origin-select')

                    <!-- Step 2: Nationality -->

                    <!-- Step 3: Destination -->

                    <!-- Step 4: Visa Type -->

                    <!-- Step 5: Document Type -->


                    <!-- Step 6: Instructions -->

                </div>
                <button type="submit" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Submit</button>
            </form>
        </div>
    </body>
@endsection

