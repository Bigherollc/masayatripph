@extends('tours::layouts.master')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Tours')
@section('customPageCSS')
@vite(['resources/css/app.css', 'resources/js/app.js'], 'build-tours')
{{ module_vite('build-tours', 'resources/assets/sass/app.scss') }}
@endsection
@section('content')
<section class="trending pt-4 pb-0 bg-lgrey" id="app-tours">
    @php
        $translations = [
            'checkout' => $masaya->translateVue('Checkout'),
            'non_cancelation' => $masaya->translateVue('Non-cancelation'),
            'non_cancelation_policy'  =>  $masaya->translateVue('Vouchers are non-cancellable and non-refundable. Please ensure that all details are correct before completing your purchase.'),
        ];
    @endphp
    <tour-checkout :id="'{{ $id }}'" :authenticated="{{ auth()->check() ? 1 : 0 }}" :translations="{{ json_encode($translations) }}" :currency="'{{ session('currency') ?? 'PHP' }}'" />
</section>

@include('masayapoints::partials.insufficient')

@endsection
@section('customPageJS')
{{ module_vite('build-tours', 'resources/assets/js/app.js') }}
@endsection
