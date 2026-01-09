@extends('tours::layouts.master')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Tours')
@section('customPageCSS')
    @vite(['resources/assets/sass/app.scss', 'resources/assets/js/app.js'], 'build-tours')
    {{-- {{ module_vite('build-tours', 'resources/assets/sass/app.scss') }} --}}
    {{-- @vite(['resources/assets/sass/app.scss'], 'build-tours') --}}
@endsection
@section('content')
    <section class="trending pt-0">
        <div class="container" id="app-tours">
            @php
                $translations = array_merge(
                    config('tour.tour_translations')
                        ? array_map(function ($key) {
                            return __($key);
                        }, config('tour.tour_translations'))
                        : [],
                    [
                        'tours' => $masaya->translateVue('Tours'),
                        'description' => $masaya->translateVue('Description'),
                        'itinerary' => $masaya->translateVue('Itinerary'),
                        'inclusions' => $masaya->translateVue('Inclusions'),
                        'exclusions' => $masaya->translateVue('Exclusions'),
                        'accommodation' => $masaya->translateVue('Accommodation'),
                        'transportation' => $masaya->translateVue('Transportation'),
                        'terms_conditions' => $masaya->translateVue('Terms and Conditions'),
                        'buy_voucher' => $masaya->translateVue('Buy Voucher'),
                        'dates' => $masaya->translateVue('Desired Date'),
                        'select_date' => $masaya->translateVue('Select Desired Date'),
                        'pax' => $masaya->translateVue('How Many Pax?'),
                        'maximum_pax' => $masaya->translateVue(
                            'You have reached the maximum pax, please add more voucher.',
                        ),
                        'no_voucher' => $masaya->translateVue('No. Of Vouchers'),
                        'maximum_voucher' => $masaya->translateVue('You have reached the maximum number of voucher.'),
                        'price_details' => $masaya->translateVue('Price Detail'),
                        'unit_price' => $masaya->translateVue('Unit Price'),
                        'total' => $masaya->translateVue('Total'),
                        'next' => $masaya->translateVue('Next'),
                        'voucher_expired' => $masaya->translateVue('Voucher already Expired!'),
                    ],
                );
            @endphp
            <tour-details :id="'{{ $id }}'" :authenticated="{{ auth()->check() ? 1 : 0 }}"
                :translations="{{ json_encode($translations) }}" :currency="'{{ session('currency') ?? 'PHP' }}'" />
        </div>
    </section>
@endsection
@section('customPageJS')
    {{ module_vite('build-tours', 'resources/assets/js/app.js') }}
@endsection
