@php
    $activeGateways = $gateway_activations->where('active_status', 1)->keyBy('method');
    $methods = $activeGateways->where('id', '>', 2)->values();
    $firstMethod = optional($methods->first())->method;
    $paymentMethods = [
        'PayPal', 'Stripe', 'PayStack', 'RazorPay', 'PayTM', 'Instamojo', 'Midtrans', 'PayUMoney',
        'JazzCash', 'Google Pay', 'FlutterWave', 'Bank', 'Bkash', 'SslCommerz', 'Mercado Pago', 'Airwallex',
        'Cash On Delivery', 'Wallet - Masaya Points',
    ];
        $excludedMethods = ['Wallet - Masaya Points', 'Cash On Delivery'];

@endphp

<div>
    <div class="col-md-12 mb-20">
        <div class="box_header_right">
            <div class="float-none pos_tab_btn justify-content-start">
                <ul class="nav nav-pills mb-3" role="tablist">
                    @foreach($paymentMethods as $method)
                        @if(isset($activeGateways[$method]))
                            <li class="nav-item mb-2">
                                <a class="nav-link rounded-pill {{ $firstMethod === $method ? 'active show' : '' }}"
                                   href="#{{ str_replace(' ', '_', strtolower($method)) }}Tab"
                                   role="tab" data-toggle="tab">
                                    {{ $method }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="col-xl-12 pt-5">
        <div class="white_box_30px mb_30">
            <div class="tab-content">
                @foreach($paymentMethods as $method)
                    @if(isset($activeGateways[$method]) && !in_array($method, $excludedMethods))
                        <div role="tabpanel" class="tab-pane fade {{ $firstMethod === $method ? 'active show' : '' }}"
                             id="{{ str_replace(' ', '_', strtolower($method)) }}Tab">
                            <div class="box_header common_table_header">
                                <div class="main-title d-md-flex">
                                    <h3 class="mb-0 mr-30 mb_xs_15px mb_sm_20px">{{ $method }} Configuration</h3>
                                    <ul class="d-flex p-0">
                                        <div class="img_logo_div">
                                            <img src="{{ $activeGateways[$method]->paymentMethodLogo ?? '' }}" alt="">
                                        </div>
                                    </ul>
                                </div>
                            </div>
                            @include("paymentgateway::components." . str_replace(' ', '_', strtolower($method)) . "_config")
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>

