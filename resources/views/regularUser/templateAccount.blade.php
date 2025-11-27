@extends('regularUser/layoutTemplate')
@section('title', 'Diamond Hotel Manila | Template Account')


@section('customPageHeaderJS')

@endsection

@section('customPageCSS')

@endsection

@section('customBodyClass')
    body-bg
@endsection


@section('content')
    @include('regularUser/components.templateNavigation')

    <div class="container-fluid px-0 pt-md-4" style="margin-top:90px; min-height:70vh;">
        <div class="container-xl mx-auto pt-4">
            {{-- OTP Page --}}
            <div class="h-100 w-100 d-block position-relative mx-auto mb-5 pb-3">
                <div class="card card-browse-account mx-auto rounded-4 shadow-sm">
                    <div class="card-body py-5 px-4">
                        <h2 class="modal-title fw-bold lh-1" id="">Account</h2>
                        <p class="text-muted lh-sm mb-3" style="font-size:0.9em;">Manage your accounts and vouchers</p>
                        <ul class="nav nav-pills mb-3 d-flex flex-md-row flex-column mb-3" id="pills-tab" role="tablist">
                            {{-- <a href="#pills-profile"> --}}
                                <a href="#pills-profile" class="nav-item account-pill border rounded-3 me-md-2 mb-2" role="presentation">
                                    <button class="nav-link w-100 active" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Profile</button>
                                </a>
                            {{-- </a> --}}
                            {{-- <a href="#pills-voucher"> --}}
                                <a href="#pills-voucher" class="nav-item account-pill border rounded-3 me-md-2 mb-2" role="presentation">
                                    <button class="nav-link w-100" id="pills-voucher-tab" data-bs-toggle="pill" data-bs-target="#pills-voucher" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">My vouchers</button>
                                </a>
                            {{-- </a> --}}
                            {{-- <a href="#pills-favorite"> --}}
                                <a href="#pills-favorite" class="nav-item account-pill  border rounded-3 me-md-2 mb-2" role="presentation">
                                    <button class="nav-link w-100" id="pills-favorite-tab" data-bs-toggle="pill" data-bs-target="#pills-favorite" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Favorites</button>
                                </a>
                            {{-- </a> --}}
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            {{-- Account Profile --}}
                            <div class="tab-pane fade show active" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                                <form class="mx-auto">
                                    <div class="mb-3 pt-2">
                                        <div class="form-floating my-2">
                                            <input type="text" class="form-control" id="floatingInputMobileNo" placeholder="" value="+639170000000">
                                            <label for="floatingInputMobileNo">Mobile no.</label>
                                        </div>
                                        {{-- <div class="form-floating my-2">
                                            <input type="email" class="form-control" id="floatingInputEmail" placeholder="" value="johndoe@gmail.com">
                                            <label for="floatingInputEmail">Email address</label>
                                        </div>
                                        <div class="form-floating my-2">
                                            <input type="text" class="form-control" id="floatingInputFN" placeholder="" value="John">
                                            <label for="floatingInputFN">First name</label>
                                        </div>
                                        <div class="form-floating my-2">
                                            <input type="text" class="form-control" id="floatingInputLN" placeholder="" value="Doe">
                                            <label for="floatingInputLN">Last name</label>
                                        </div> 
                                        <div class="form-floating my-2">
                                            <input type="date" class="form-control" id="floatingInputMobileNo" placeholder=""  value="1980-07-22">
                                            <label for="floatingInputMobileNo">Birthdate</label>
                                        </div>
                                        <div class="form-floating">
                                            <select class="form-select" id="floatingCountry"  value="">
                                              <option>select country</option>
                                              <option value="1" selected>Philippines</option>
                                              <option value="2">Singapore</option>
                                              <option value="3">Japan</option>
                                            </select>
                                            <label for="floatingCountry">Country</label>
                                        </div>
                                        <div class="form-floating my-2">
                                            <input type="text" class="form-control" id="floatingInputCity" placeholder=""  value="Los Angeles">
                                            <label for="floatingInputCity">City</label>
                                        </div>
                                        <div class="form-floating my-2">
                                            <input type="password" class="form-control" id="floatingInputPassword" placeholder="" value="">
                                            <label for="floatingInputPassword">Password</label>
                                        </div>
                                        <div class="form-floating my-2">
                                            <input type="password" class="form-control" id="floatingInputPasswordConfirm" placeholder="">
                                            <label for="floatingInputPasswordConfirm">Retype password</label>
                                        </div> --}}
                                    </div>
                                    <button type="submit" class="btn btn-search w-100 text-white fw-bold mt-2">UPDATE</button>
                                    <p class="text-muted lh-sm mt-4 mb-0 text-center" style="font-size:0.75em;">By updating your account information, you acknowledge and agree to VMS's and 
                                        <a href="javascript:void(0);" class="text-decoration-underline text-muted">General Term of Use</a> and 
                                        <a href="javascript:void(0);" class="text-decoration-underline text-muted">Privacy Policy</a>.
                                    </p>
                                </form>
                            </div>

                            {{-- My Vouchers --}}
                            <div class="tab-pane fade" id="pills-voucher" role="tabpanel" aria-labelledby="pills-voucher-tab" tabindex="0">
                                <div class="row p-0 m-0">
                                @foreach($voucherSales as $sales)
                                @php
                                    $price = $sales['voucher']['originalPrice'] - ($sales['voucher']['originalPrice'] * ( $sales['voucher']['percentDiscount']/100))
                                @endphp
                                    <div class="col-md-4 col-sm-6 col-12 mb-3">
                                        <div class="card card-browse-vouchers mx-auto rounded-4 shadow-sm " style="color:#474747; border: solid 1px #e0e0e0 !important;">
                                            <img src={{ Storage::url($sales['voucher']['voucher_image'][0]['imagePath']) }} class="card-img-top rounded-top-4" style="height:150px !important">
                                            <div class="card-body py-2">
                                                <p class="mb-1" style="font-size:0.85rem;"> {{ date('F j, Y', strtotime($sales['purchaseDate'])) }}  &nbsp;</p>
                                                {{-- <small class="text-body-secondary">Accomodations</small> --}}
                                                <h6 class="fw-bold mt-1 voucher-view-title">{{ $sales['voucher']['voucherName'] }} </h6>
                                                <div class="d-flex d-flex justify-content-start mb-0">
                                                    <p class="mb-2 lh-0 fw-bold"> ₱ {{ number_format($price, 2, '.', '') }} &nbsp;</p>
                                                </div>

                                                @if ($sales['claimStatusId'] == $claimedStatusId)
                                                    <p class="btn btn-sm rounded-3 text-black-50 border-0 fw-bold mb-1" style="background-color:#00ff0432;"><i class="bi bi-check2"></i> Claimed</p>
                                                @else
                                                    <p class="btn btn-sm rounded-3 text-black-50 border-0 fw-bold mb-1" style="background-color:#ffcc0032;"><i class="bi bi-x"></i> Unclaimed</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-favorite" role="tabpanel" aria-labelledby="pills-favorite-tab" tabindex="0">
                                <div class="row p-0 m-0">
                                    @php $ctr = 0; @endphp
                                    @foreach($favorites['favorite'] as $favorite)
                                    @php
                                        $price = $favorite['voucher']['originalPrice'] - ($favorite['voucher']['originalPrice'] * ( $favorite['voucher']['percentDiscount']/100))
                                    @endphp
                                        <div class="col-md-4 col-sm-6 col-12 mb-3">
                                            <a href="/voucher/deals/{{Crypt::encryptString($favorite['voucherId'])}}" class="text-decoration-none {{ $favorite['voucher']['promoEnd'] < date('Y-m-d') ? 'disable-voucher':''}}">
                                                <div class="card card-browse-vouchers mx-auto rounded-4 shadow-sm " style="color:#474747; border: solid 1px #e0e0e0 !important;">
                                                    <img src={{ Storage::url($favorite['voucher']['voucher_image'][0]['imagePath']) }} class="card-img-top rounded-top-4" style="height:150px !important">
                                                    <div class="card-body py-2">
                                                        <small class="text-body-secondary">{{ $favorite['voucher']['voucher_category']['category'] }}</small>
                                                        <h6 class="fw-bold mt-1 voucher-view-title">{{ $favorite['voucher']['voucherName'] }} </h6>
                                                        <div class="d-flex d-flex justify-content-start">
                                                            <small class="mb-2 ">From &nbsp;</small>
                                                            <small class="mb-2 text-decoration-line-through">₱ {{ $favorite['voucher']['originalPrice'] }} &nbsp;</small>
                                                            <small class="mb-2 fw-bold"> ₱ {{ $price }}  &nbsp;</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('regularUser/components.templateFooter')
@endsection


@section('customPageJS')
    <script>
        $(document).ready(function(){
            $('#nav-icon, #nav-icon-overlay').click(function(){
                if ($('#nav-icon-overlay').hasClass('.open') == 1) {
                    $('#nav-icon-overlay').toggleClass('open');
                }else{}
                $('#nav-icon').toggleClass('open');
                $('.menu-overlay').toggleClass('d-none');
            });
        });
    </script>
@endsection