@extends('regularUser/layout')
@section('title', 'OOZ Deals | Cart')

@section('customPageCSS')
    <style>
        .sku-item {
            font-size: 0.875em !important;
        }

        @media (min-width: 1px) { 
            .price-total{
                font-size:1.10rem;
            }
        }


        @media (min-width: 576px) { 
            .price-total{
                font-size:1.25rem;
            }
        }
    </style>
@endsection

@section('content')
    @include('regularUser/components.login')
    @include('regularUser/components.navBar')

    <div class="container-xxl my-3">
        <div class="row" style="margin-top:5%;">
            <div class="col-12">
                <div class="card w-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row text-center">
                            <a href="/cart" type="button" class="btn btn-sm btn-default col-2"><i class="fa fa-arrow-left"></i> Go Back to Cart</a>
                        </div><br>
                        <div class="row text-center h-50">
                            <h3>Payment Failed. Please try again later.</h3>
                            <img src="{{ URL::asset('/assets/images/wip.svg') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection