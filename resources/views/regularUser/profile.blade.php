@extends('regularUser/layout')
@section('title', 'OOZ Deals | Account')

@section('customPageHeaderJS')
    <!-- Tempus Dominus Styles -->
    <link href="{{asset('js/datetimepicker/css/tempus-dominus.min.css') }}" rel="stylesheet" crossorigin="anonymous">

    <!-- Tempus Dominus JavaScript -->
    <script src="{{asset('js/datetimepicker/js/tempus-dominus.min.js') }}"></script>
@endsection

@section('customPageCSS')
    <style>
        .sku-item {
            font-size: 0.875em !important;
        }

        @media (min-width: 1px) { 
            .price-total{
                font-size:1.10rem;
            }

            #nav-tab > .nav-link {
                font-size:0.9rem
            }
        }

        @media (min-width: 576px) { 
            .price-total{
                font-size:1.25rem;
            }

            #nav-tab > .nav-link {
                font-size:1rem
            }
        }

        .tab-pane{
            outline: none;
            box-shadow: none;
        }
        .disable-voucher{
            pointer-events: none;
            opacity: 50%;
        }
    </style>
@endsection

@section('content')
    @include('regularUser/components.login')
    @include('regularUser/components.navBar')

    <div class="container-xxl my-3">
        <div class="row" style="margin-top:5%;">
            <div class="col-12">
                <div class="card w-100 border-0 shadow-sm bg-light bg-gradient">
                    <div class="card-body" id="navTab-Parent">
                        <p class="h2 pb-0 mb-4 mt-2"> 
                            <i class="bi bi-person-circle"></i> Profile
                        </p>

                        <nav>
                            <div class="nav nav-tabs fw-bold" id="nav-tab" role="tablist">
                                <a href="#nav-account" class="nav-link active px-2 px-sm-3" id="nav-account-tab" data-bs-toggle="tab" data-bs-target="#nav-account" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Account</a>
                                <a href="#nav-voucher" class="nav-link px-2 px-sm-3" id="nav-voucher-tab" data-bs-toggle="tab" data-bs-target="#nav-voucher" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">My Vouchers</a>
                                <a href="#nav-favorite" class="nav-link px-2 px-sm-3" id="nav-favorite-tab" data-bs-toggle="tab" data-bs-target="#nav-favorite" type="button" role="tab" aria-controls="nav-contact" aria-selected="false">Favorites</a>
                            </div>
                        </nav>

                        <div class="tab-content border border-top-0 rounded-bottom p-2 bg-white" id="nav-tabContent">
                            {{-- Account Details --}}
                            <div class="tab-pane fade mb-3 show active" id="nav-account" role="tabpanel" aria-labelledby="nav-account-tab" tabindex="0">
                                <div class="row p-0 m-0 mt-3 mx-auto" style="max-width:500px;">
                                    <form id="accountDetails">
                                        <p class="h2 pb-0 mb-4 mt-2 text-center"> 
                                            Account Details
                                        </p>
                                        {{-- <div class="mb-3">
                                            <label for="email" class="form-label mb-0">Email address</label>
                                            <input type="email" class="form-control" id="email" placeholder="name@example.com" value="johnDoe@example.com" disabled>
                                        </div> --}}

                                        <div class="mb-3">
                                            <label for="mobileNo" class="form-label mb-0">Mobile No.</label>
                                            <input type="text" class="form-control" placeholder="11-DIGIT MOBILE NO." aria-label="mobileNo" minlength="11" maxlength="11" name="mobile" id="mobile" required pattern="09[0-9]+" title="Mobile numbers should start at 091 digits" value="{{ $profile['mobileNumber'] }}" disabled>
                                        </div>

                                        {{-- <div class="col-12 col-md-6 mb-3">
                                            <label for="fName" class="form-label mb-0">First Name</label>
                                            <input type="text" class="form-control" id="fName" placeholder="John" value="John" disabled>
                                        </div>

                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="lName" class="form-label mb-0">Last Name</label>
                                            <input type="text" class="form-control" id="lName" placeholder="Doe" value="Doe" disabled>
                                        </div>

                                        <div class="mb-3">
                                            <label for="gender" class="form-label mb-0">Gender</label>
                                            <select class="form-select" id="gender" aria-label="gender" disabled>
                                                <option>-</option>
                                                <option value="1" selected>Male</option>
                                                <option value="2">Female</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="bday" class="form-label mb-0">Birthdate</label>
                                            @php
                                                $legitDate = date('Y-m-d', strtotime('-18 years'));
                                            @endphp

                                             // NEW DATE INPUT WITH RESTRICTED LOCALE
                                            <input type="text" id="bday" name="bday" class="bday form-control" placeholder="MM/DD/YYYY" aria-label="birthday" maxlength="10" value="12/01/2014" required pattern="(0[1-9]|1[012])[- /.](0[1-9]|[12][0-9]|3[01])[- /.](17|18|19|20|22|23)\d\d" title="Birthdate should be in MM/DD/YYYY" disabled>
                                        </div>
                                        <hr class="mt-2">
                                        <div class="m-0 mt-2 mb-3 px-0">
                                            <a class="btn btn-outline-dark w-100" data-bs-toggle="collapse" href="#billingAddress" role="button" aria-expanded="false" aria-controls="billingAddress">
                                                <p class="h5 fw-bold mb-0">
                                                    Billing Address
                                                </p>
                                            </a>
                                        </div>

                                        <div class="collapse" id="billingAddress">
                                            <div class="mb-3">
                                                <label for="street" class="form-label mb-0">Street Address</label>
                                                <input type="text" class="form-control" id="street" placeholder="" value="Unit Number 0000 Sample st. ave. village" disabled>
                                            </div>
        
                                            <div class="mb-3">
                                                <label for="city" class="form-label mb-0">City</label>
                                                <input type="text" class="form-control" id="city" placeholder="" value="New Sample City" disabled>
                                            </div>
        
                                            <div class="mb-3">
                                                <label for="country" class="form-label mb-0">Country</label>
                                                <select class="form-select" id="country" aria-label="country" disabled>
                                                    <option>-</option>
                                                    <option value="1" selected>Philippines</option>
                                                    <option value="2">Singapore</option>
                                                </select>
                                            </div>
                                                                            
                                        
                                            <div class="mb-3">
                                                <label for="state" class="form-label mb-0">State</label>
                                                <input type="text" class="form-control" id="state" placeholder="" value="New State" disabled>
                                            </div>

                                            <div class="mb-3">
                                                <label for="zipCode" class="form-label mb-0">Zip Code</label>
                                                <input type="text" class="form-control" id="zipCode" placeholder="" value="000000" disabled>
                                            </div>
                                        </div> --}}
                                    </form>

                                    <div class="col p-1">
                                        <button class="btn btn-secondary w-100 fw-bold" onclick="editForm()">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                    </div>
                                    <div class="col p-1">
                                        <button class="btn btn-secondary w-100 fw-bold btn-save" disabled>
                                            <i class="bi bi-check-circle"></i> Save
                                        </button>
                                    </div>
                                    <div class="col p-1">
                                        <button class="btn btn-secondary w-100 fw-bold btn-cancel" onclick="cancelForm()" disabled>
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </button>
                                    </div>

                                    <div class="col-12 m-0 mt-3 px-0 text-center">
                                        <a href="/forgot-password-user" class="w-100">
                                            <p class="h6 fw-bold mb-0">
                                                Forgot password?
                                            </p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- My Vouchers --}}
                            <div class="tab-pane fade mb-3 px-2" id="nav-voucher" role="tabpanel" aria-labelledby="nav-voucher-tab" tabindex="0">

                                {{-- If no vouchers bought --}}
                                @if (count($voucherSales) == 0)
                                <div class="row"  style="min-height:300px;">
                                    <div class="col-12 mx-auto my-auto text-center">
                                        <i class="bi bi-cart-x h1"></i>
                                        <p class="h4 mb-0">You have no order yet.</p>
                                        <a href="/" class="fw-bold text-decoration-none">Find one now!</a>
                                    </div>
                                </div>
                                @else
                                {{-- If vouchers bought --}}
                                <p class="h2 pb-0 mb-4 mt-2 text-center text-md-start px-2"> 
                                    Your Vouchers ({{count($voucherSales)}})
                                </p>
                                <div class="row mt-4">
                                    @foreach ($voucherSales as $sales)
                                    @php
                                        $price = $sales['voucher']['originalPrice'] - ($sales['voucher']['originalPrice'] * ( $sales['voucher']['percentDiscount']/100))
                                    @endphp
                                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-3">
                                        <a href="/voucher/deals/{{Crypt::encryptString($sales['voucherId'])}}" class="text-decoration-none">
                                            <div class="card shadow-sm" style="width: 100%;">
                                                <img src="{{ Storage::url($sales['voucher']['voucher_image'][0]['imagePath']) }}" class="card-img-top" alt="..." style="height:200px !important">
                                                <div class="card-body text-dark" style="height: 150px !important; overflow-y: scroll">
                                                    <p class="card-text fw-bold mb-1">{{ $sales['voucher']['voucherName'] }}</p>
                                                    <p class="card-text ">{{ $sales['voucher']['description'] }}</p>
                                                </div>
                                                <div class="card-footer">
                                                    <p class="card-text" style="text-align: right; font-size: smaller">{{ $sales['claimStatusId'] == $claimedStatusId ? 'Claimed':'Not Yet Claimed'}}</p>
                                                </div>
                                            </div>
                                        </a>
                                    </div> 
                                    @endforeach
                                </div>
                                @endif
                            </div>

                            {{-- Favorites --}}
                            <div class="tab-pane fade mb-3 px-2" id="nav-favorite" role="tabpanel" aria-labelledby="nav-favorite-tab" tabindex="0">
                                {{-- If no vouchers favorites --}}
                                @if (count($favorites['favorite']) == 0)
                                <div class="row"  style="min-height:300px;">
                                    <div class="col-12 mx-auto my-auto text-center">
                                        <i class="bi bi-heart h1"></i>
                                        <p class="h4 mb-0">You have no favorites yet.</p>
                                        <a href="/" class="fw-bold text-decoration-none">Find one now!</a>
                                    </div>
                                </div>
                                @else
                                {{-- If vouchers favorites --}}
                                <p class="h2 pb-0 mb-4 mt-2 text-center text-md-start px-2"> 
                                    Your Favorites ({{ count($favorites['favorite']) }})
                                </p>
                                <div class="row mt-4">
                                    @php $ctr = 0; @endphp
                                    @foreach ($favorites['favorite'] as $favorite)
                                    @php
                                        $price = $favorite['voucher']['originalPrice'] - ($favorite['voucher']['originalPrice'] * ( $favorite['voucher']['percentDiscount']/100))
                                    @endphp
                                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-3">
                                        <a href="/voucher/deals/{{Crypt::encryptString($favorite['voucherId'])}}" class="text-decoration-none {{ $favorite['voucher']['promoEnd'] < date('Y-m-d') ? 'disable-voucher':''}}">
                                            <div class="card shadow-sm" style="width: 100%;">
                                                <img src="{{ Storage::url($favorite['voucher']['voucher_image'][0]['imagePath']) }}" class="card-img-top" alt="..." style="height:200px !important">
                                                <div class="card-body text-dark" style="height: 150px !important; overflow-y: scroll">
                                                    <p class="card-text fw-bold mb-1">{{ $favorite['voucher']['voucherName'] }}</p>
                                                    <p class="card-text ">{{ $favorite['voucher']['description'] }}</p>
                                                </div>
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item d-flex justify-content-start align-items-start align-items-sm-center flex-column flex-sm-row py-2 px-3 py-lg-3">
                                                        <p class="fs-5 fw-bold text-warning mb-0 ">₱{{ $price }}</p>
                                                        <small class="text-decoration-line-through text-muted ps-sm-2 mb-0 ">
                                                            ₱{{ $favorite['voucher']['originalPrice'] }}
                                                            <br>
                                                            <small class="">
                                                                <span class="btn btn-sm btn-outline-success p-1">
                                                                    {{ intval($favorite['voucher']['percentDiscount']) }}% off
                                                                </span>
                                                            </small>
                                                        </small>
                                                        <small class="text-muted ms-sm-auto pt-1 pt-sm-0">10000 <br> bought</small>&nbsp;&nbsp;
                                                        <button class="btn p-0 pt-1"><i class="bi h2 bi-heart-fill" onclick="deleteVoucher({{$ctr}})"></i></button>
                                                    </li>
                                                </ul>
                                                {{-- <div class="card-footer">
                                                    <p class="card-text" style="text-align: right; font-size: smaller">{{ $favorite['voucher']['promoEnd'] < date('Y-m-d') ? 'Promo Ended':''}}</p>
                                                </div> --}}
                                            </div>
                                        </a>
                                    </div>
                                    <input type="hidden" id="id{{$ctr}}" value="{{$favorite['id']}}">
                                    @php $ctr++; @endphp
                                    @endforeach
                                </div>
                                @endif
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">

        var hash = location.hash.replace(/^#/, "");
        if (hash) {
            var triggerEl = document.querySelector("#" + hash + "-tab");
            triggerEl.click();
            document.body.scrollTop = document.documentElement.scrollTop = 0;
            $(window).on('hashchange',function(){ 
                window.location.reload(true); 
            });
        }

        function editForm(){
            $("#accountDetails :input").prop("disabled", false);
            $(".btn-save").prop("disabled", false);
            $(".btn-cancel").prop("disabled", false);
            $(".btn-save").addClass("btn-success");
            $(".btn-cancel").addClass("btn-danger");
            console.log("enabled forms")
        }

        function cancelForm(){
            $("#accountDetails :input").prop("disabled", true);
            $(".btn-save").prop("disabled", true);
            $(".btn-cancel").prop("disabled", true);
            $(".btn-save").removeClass("btn-success");
            $(".btn-cancel").removeClass("btn-danger");
            console.log("enabled forms")
        }

        function setInputFilter(textbox, inputFilter, errMsg) {
            ["input", "keydown", "keyup", "mousedown", "mouseup", "select", "contextmenu", "drop", "focusout"].forEach(function(event) {
                textbox.addEventListener(event, function(e) {
                    if (inputFilter(this.value)) {
                        // Accepted value
                        if (["keydown","mousedown","focusout"].indexOf(e.type) >= 0){
                            this.classList.remove("input-error");
                            this.setCustomValidity("");
                        }
                        this.oldValue = this.value;
                        this.oldSelectionStart = this.selectionStart;
                        this.oldSelectionEnd = this.selectionEnd;
                    } else if (this.hasOwnProperty("oldValue")) {
                        // Rejected value - restore the previous one
                        this.classList.add("input-error");
                        this.setCustomValidity(errMsg);
                        this.reportValidity();
                        this.value = this.oldValue;
                        this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
                    } else {
                        // Rejected value - nothing to restore
                        this.value = "";
                    }
                });
            });
        }

        setInputFilter(document.getElementById("mobile"), function(value) {
            return /^\d*\d*$/.test(value);
        }, "Only numbers are allowed");

        // NEW DATEPICKER FUNCTION WITH RESTRICTED LOCALE
        var legitDate = new Date();   
        legitDate.setFullYear(legitDate.getFullYear()-18);

        const picker = new tempusDominus.TempusDominus(document.getElementById('bday'),{
            localization: {
                locale: 'en-US'
            },
            display: {
                components: {
                    decades: false,
                    year: true,
                    month: true,
                    date: true,
                    hours: false,
                    minutes: false,
                    seconds: false,
                }
            },
            restrictions: {
                maxDate: legitDate
            },
            viewDate:legitDate
        });
    </script>
    <script>
        function deleteVoucher(ctr)
        {
            var id = $('#id'+ctr).val()
            $.ajax({
                type:'GET',
                url:'/favorites/delete/'+id,
                data:{"_token": "{{ csrf_token() }}"},
                success:function(data){
                location.reload()
                console.log(data);
                }
            });
        }
    </script>
@endsection