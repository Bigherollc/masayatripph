@extends('layout')
@inject('masaya', 'App\Services\MasayaServices')

@section('title', 'Masaya Trip - Restaurant Dashboard')
{{-- ... --}}
@section('content')
    @php
        $translations = [
            'enter_code_manually' => $masaya->translateVue('Enter Code Manually'),
            'voucher_code' => $masaya->translateVue('Voucher Code'),
            'enter_voucher_code' => $masaya->translateVue('Enter voucher code'),
            'cancel' => $masaya->translateVue('Cancel'),
            'apply_code' => $masaya->translateVue('APPLY CODE'),
            'scanning_qr' => $masaya->translateVue('Scanning QR...'),
            'scan_voucher_qr' => $masaya->translateVue('Scan Voucher QR'),
            'voucher_preview' => $masaya->translateVue('Voucher Preview'),
            'discount' => $masaya->translateVue('Discount'),
            'expiry_date' => $masaya->translateVue('Expiry Date'),
            'redeem' => $masaya->translateVue('REDEEM'),
            'logged_in_user' => $masaya->translateVue('Logged in user'),
            'logout' => $masaya->translateVue('Logout'),
        ];
    @endphp
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <div id="dining-app">
                    <partner :data="{{ json_encode($data) }}" :translations='@json($translations)'></partner>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-dining')
@endsection
