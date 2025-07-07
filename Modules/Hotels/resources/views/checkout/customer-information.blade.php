@extends('hotels::layouts.master')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Hotel Checkout')

@section('customPageCSS')
     @vite(['Modules/Hotels/resources/assets/sass/app.scss'], 'build-hotel')
    {{ module_vite('build-checkout', 'resources/assets/sass/app.scss') }}
@endsection
@section('content')
    <div class="container" id="app-hotels">
        <div class="row">
            <div class="col-md-8">
                <checkout :hotel="{{ json_encode($hotel) }}" :transaction="{{ json_encode($transaction) }}" :total_rooms="{{ $noOfRooms }}" :total_adults="{{ $adults }}" :total_children="{{ $children }}" :room_type="{{ json_encode($room['room_type']) }}" :user_masaya_points="{{  !empty($profile['masaya_points']) ? $profile['masaya_points']['available_points'] : 0 }}" :masaya_points_payment="{{ $masayaPoints }}" :payment_gateways="{{ json_encode($payment_gateways) }}" >
                    <template #payment-option>
                        <div id="checkout-app">
                            <payment-checkout
                                :amount="{{ json_encode($transaction['totalPrice']) }}"
                                :masaya-amount="{{ $masayaPoints }}"
                                :currency="{{ json_encode('PHP') }}"
                                :order-id="{{ json_encode(\Illuminate\Support\Str::random(12)) }}"
                                :merchant-order-id="{{ json_encode(now()) }}"
                                :transaction-id="{{ json_encode($transaction->id ?? 0) }}"
                                :coupons="{{ json_encode(\App\Models\User::find(auth()->id())->coupons)  }}"
                            />
                        </div>
                    </template>
                </checkout>
            </div>
            <div class="col-md-4">
                @include('hotels::components.hotel-detail')
            </div>
        </div>
    </div>
@endsection


@section('customPageJS')
    @vite(['Modules/Hotels/resources/assets/js/app.js'], 'build-hotel')
    {{ module_vite('build-checkout', 'resources/assets/js/app.js') }}
@endsection

