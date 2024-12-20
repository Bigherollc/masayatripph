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
                    <form action="/cart/place-order" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group">
                                    <label for="firstName">First Name</label>
                                    <input type="text" class="form-control" name="firstName" id="firstName">
                                </div>
                                <div class="form-group">
                                    <label for="lastName">Last Name</label>
                                    <input type="text" class="form-control" name="lastName" id="lastName">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" name="email" id="email">
                                </div>
                                <div class="form-group">
                                    <label for="mobileNo">Mobile Number</label>
                                    <input type="text" class="form-control" name="mobileNo" id="mobileNo" value="+639123456789">
                                </div>
                            </div><br>
                            <div class="row">
                                <div class="col-10 col-md mb-3 mb-md-0 d-none d-md-block"></div>
                                <div class="col my-auto text-end"></div>
                                <div class="col-12 col-sm-4 my-auto text-end">
                                    <button type="submit" class="btn btn-sm btn-success fw-bold w-100">PLACE ORDER</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection