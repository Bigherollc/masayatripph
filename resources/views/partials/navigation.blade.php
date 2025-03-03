<!-- leftbar-tab-menu -->
<div class="leftbar-tab-menu">
    <div class="main-icon-menu">
        @if (Auth::user()->isSuperAdmin())
        <a href="/dashboard" class="logo logo-metrica d-block text-center">
            <span>
                <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm">
            </span>
        </a>
        @elseif (Auth::user()->isDiningAdmin())
        {{-- <a href="/dashboard/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}" class="logo logo-metrica d-block text-center"> --}}
        <a href="#">
            <span>
                <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm">
            </span>
        </a>
        @else
        <a href="/dashboard/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}" class="logo logo-metrica d-block text-center">
            <span>
                <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm">
            </span>
        </a>
        @endif

        <nav class="nav">

            <a href="#dashboard" class="nav-link " data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Dashboard">
                <i data-feather="monitor" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end dashboard-->

            @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelRead == 1)
            <a href="#hotel" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Hotel Management">
                <i data-feather="layers" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end hotels-->
            @endif

            @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->travelRead == 1)
            <a href="#travel" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Tours">
                <i data-feather="map" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end tours-->
            @endif

            @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->diningRead == 1)
            <a href="#dining" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Dining">
                <i data-feather="gift" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end dining-->
            @endif

            @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->transportationRead == 1)
            <a href="#transportation" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Transportation">
                <i data-feather="truck" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end transportation-->
            @endif

            @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->visaRead == 1)
            <a href="#visa" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Visa">
                <i data-feather="globe" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end visa-->
            @endif

            @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->voucherRead == 1)
            <a href="#coupons" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Coupon Management">
                <i data-feather="tag" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end voucher-->
            @endif

            @if(Auth::user()->userType &&  Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->transactionRead == 1)
            <a href="#transactions" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Transactions">
                <i data-feather="activity" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end transaction-->
            @endif

            @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->userRead == 1)
            <a href="#users" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Admin">
                <i data-feather="users" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end users-->
            @endif

            @if (Auth::user()->isSuperAdmin())
            <a href="#membership" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Membership">
                <i data-feather="credit-card" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end voucher-->
            @endif
            @include('masayapoints::partials.navigation-menu')
            @if (Auth::user()->isSuperAdmin())
            <a href="#settings" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Settings">
                <i data-feather="settings" class="align-self-center menu-icon icon-dual"></i>
            </a><!--end voucher-->
            @endif
        </nav><!--end nav-->
    </div><!--end main-icon-menu-->

    <div class="main-menu-inner">
        <!-- LOGO -->
        <div class="topbar-left" style="padding-top:20px">
            <a href="#" class="logo">
                <span> <h6 class="menu-title">{{ Auth::user()->firstName }} {{ Auth::user()->lastName }}</h6>
                </span>
            </a>
        </div>
        <!--end logo-->
        <div class="menu-body slimscroll">
            <div id="dashboard" class="main-icon-menu-pane {{ Request::is('dashboard/*') ? 'active mm-active' : '' }}">
                <div class="title-box">
                    <h6 class="menu-title">Dashboard {{  Session::get('dashboardView') }}</h6>
                </div>
                <ul class="nav">
                    @if (Auth::user()->isSuperAdmin())
                    <li class="nav-item"><a class="nav-link {{ Request::is('dashboard/hotels/*') ? 'active mm-active' : '' }} " href="/dashboard/hotels">Hotels</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('dashboard/tours/*') ? 'active mm-active' : '' }}" href="/dashboard/tours">Tour Packages</a></li>
{{--                    <li class="nav-item"><a class="nav-link" href="#">Restaurants</a></li>--}}
{{--                    <li class="nav-item"><a class="nav-link" href="#">Transportation</a></li>--}}
                    @elseif(Auth::user()->isDiningAdmin())
                    <li class="nav-item"><a class="nav-link" href="#">Restaurant</a></li>
                    @else
                    <li class="nav-item"><a class="nav-link {{ Request::is('dashboard/hotels/*') ? 'active mm-active' : '' }} " href="/dashboard/hotels/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}">Hotel</a></li>
                    @endif
                </ul>
            </div><!-- end Dashboards -->

            <div id="users" class="main-icon-menu-pane {{ Request::is('superAdmin/*') || Request::is('hotelAdmin/*') || Request::is('hotelAttendee/*') || Request::is('customers/*') || Request::is('diningAdmin/*') ? 'active mm-active' : '' }}" >
                <div class="title-box">
                    <h6 class="menu-title">User Management</h6>
                </div>

                <ul class="nav">
                @if (Auth::user()->isSuperAdmin())
                <li class="nav-item"><a class="nav-link {{ Request::is('superAdmin/*') ? 'active mm-active' : '' }}" href="/superAdmin/list/1">Super Admin Users</a></li>
                @endif
                @if(Auth::user()->userType && Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->userRead==1 && (Auth::user()->isSuperAdmin() || Auth::user()->isHotelAdmin()))
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotelAdmin/*') ? 'active mm-active' : '' }}" href="/hotelAdmin/list/2">Hotel Admin Users</a></li>
                @endif
                @if(Auth::user()->userType && Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->userRead==1 && (Auth::user()->isSuperAdmin() || Auth::user()->isHotelAdmin()))
                    <li class="nav-item"><a class="nav-link pr-0 {{ Request::is('diningAdmin/*') ? 'active mm-active' : '' }}" href="/diningAdmin/list/4">Dining Admin Users</a></li>
                @endif
                @if(Auth::user()->userType && Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->userRead==1 && Auth::user()->isSuperAdmin())
                <li class="nav-item"><a class="nav-link {{ Request::is('customers/*') ? 'active mm-active' : '' }}" href="/customers/list/3">Masaya Members</a></li>
                @endif

                </ul>
            </div><!-- end Dashboards -->

            @if (!Auth::user()->isDiningAdmin())
            <div id="hotel" class="main-icon-menu-pane {{ Request::is('hotel/*') || Request::is('room/*') || Request::is('myHotel/*') || Request::is('ratePlan/*') || Request::is('hotelUserReview/*') || Request::is('hotel/bookings/*') ? 'active mm-active' : '' }}" >
                <div class="title-box">
                    <h6 class="menu-title">Hotel Management</h6>
                </div>
                <ul class="nav">
                    @if (Auth::user()->isSuperAdmin())
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/*') && !Request::is('hotel/ratePlan/*')  && !Request::is('hotel/room/*') && !Request::is('hotel/discount/*')  && !Request::is('hotel/roomType/*') && !Request::is('hotel/bookings/*') && !Request::is('hotel/contract/*') ? 'active mm-active' : '' }}" href="/hotel">Hotel Management</a></li>
                        @if (!(!empty($hotelSubCategory) && $hotelSubCategory && Auth::user()->isSuperAdmin()))
                        <li class="nav-item"><a class="nav-link {{ Request::is('hotelUserReview/*') ? 'active mm-active' : '' }}" href="/hotelUserReview">Hotel User Reviews</a></li>
                        @endif
                    @else
                    <li class="nav-item"><a class="nav-link {{ Request::is('myHotel/*') ||  Request::is('hotel/view/*') ? 'active mm-active' : '' }}" href="/myHotel">Hotel Management</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/ratePlan/*') ? 'active mm-active' : '' }}" href="/hotel/ratePlan/{{Crypt::encryptString(Auth::user()->hotelDetails()->hotelId)}}">Rate Plans</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/roomType/*') ? 'active mm-active' : '' }}" href="/hotel/roomType/{{Crypt::encryptString(Auth::user()->hotelDetails()->hotelId)}}">Room Types</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/room/*') ? 'active mm-active' : '' }}" href="/hotel/room/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}">Room Rates</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/discount/*') ? 'active mm-active' : '' }}" href="/hotel/discount/{{Crypt::encryptString(Auth::user()->hotelDetails()->hotelId)}}">Discount Rate Plans</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotelUserReview/*') ? 'active mm-active' : '' }}" href="/hotelUserReview">User Reviews</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/bookings/*') ? 'active mm-active' : '' }}" href="/hotel/bookings/{{Crypt::encryptString(Auth::user()->hotelDetails()->hotelId)}}">Bookings</a></li>
                    @endif

                    @if (!empty($hotelSubCategory) && $hotelSubCategory && Auth::user()->isSuperAdmin())
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/ratePlan/*') ? 'active mm-active' : '' }}" href="/hotel/ratePlan/{{Crypt::encryptString($hotel['id'])}}">Rate Plans</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/roomType/*') ? 'active mm-active' : '' }}" href="/hotel/roomType/{{Crypt::encryptString($hotel['id'])}}">Room Types</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/room/*') ? 'active mm-active' : '' }}" href="/hotel/room/{{Crypt::encryptString($hotel['id'])}}">Room Rates</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/discount/*') ? 'active mm-active' : '' }}" href="/hotel/discount/{{Crypt::encryptString($hotel['id'])}}">Discount Rate Plans</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotelUserReview/hotel/*') ? 'active mm-active' : '' }}" href="/hotelUserReview/hotel/{{Crypt::encryptString($hotel['id'])}}">User Reviews</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/bookings/*') ? 'active mm-active' : '' }}" href="/hotel/bookings/{{Crypt::encryptString($hotel['id'])}}">Bookings</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('hotel/contract/*') ? 'active mm-active' : '' }}" href="/hotel/contract/{{Crypt::encryptString($hotel['id'])}}">Contract</a></li>
                    @endif
                </ul>
            </div><!-- end Hotel -->
            @endif

            <div id="coupons" class="main-icon-menu-pane {{
                            Request::is('coupons/*') ||
                            Request::is('coupon/category/*')
                            ? 'active mm-active' : ''}}">
                <div class="title-box">
                    <h6 class="menu-title">Coupon Management</h6>
                </div>
                <ul class="nav">
                    {{-- @if (Auth::user()->isSuperAdmin())
                        <li class="nav-item"><a class="nav-link {{ Request::is('voucher/list/*') || Request::is('voucher/view/*')   ? 'active mm-active' : '' }}" href="/voucher">Vouchers</a></li>
                        <li class="nav-item"><a class="nav-link {{ Request::is('voucherCategory/*') ? 'active mm-active' : '' }}" href="/voucherCategory">Voucher Categories</a></li>
                        <li class="nav-item"><a class="nav-link {{ Request::is('voucherSales/*') ? 'active mm-active' : '' }}" href="/voucherSales">Voucher Sales</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ Request::is('voucher/list/*') || Request::is('voucher/view/*')   ? 'active mm-active' : '' }}" href="/voucher/list/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}">Vouchers</a></li>
                        <li class="nav-item"><a class="nav-link {{ Request::is('voucherCategory/*') ? 'active mm-active' : '' }}" href="/voucherCategory/list/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}">Voucher Categories</a></li>
                        <li class="nav-item"><a class="nav-link {{ Request::is('voucherSales/*') ? 'active mm-active' : '' }}" href="/voucherSales/list/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}">Voucher Sales</a></li>
                    @endif --}}
{{--                    <li class="nav-item"><a class="nav-link {{ Request::is('voucherCategory/*') ? 'active mm-active' : '' }}" href="/voucherCategory">Voucher Categories</a></li>--}}
{{--                    <li class="nav-item"><a class="nav-link {{ Request::is('voucherUserReview/*') ? 'active mm-active' : '' }}" href="/voucherUserReview">Voucher User Reviews</a></li>--}}
{{--                    <li class="nav-item"><a class="nav-link {{ Request::is('voucherInclusions/*') ? 'active mm-active' : '' }}" href="/voucherInclusions">Inclusions</a></li>--}}
{{--                    <li class="nav-item"><a class="nav-link {{ Request::is('voucherExclusions/*') ? 'active mm-active' : '' }}" href="/voucherExclusions">Exclusions</a></li>--}}
{{--                    <li class="nav-item"><a class="nav-link {{ Request::is('merchantType/*') ? 'active mm-active' : '' }}" href="/merchantType">Merchant Types</a></li>--}}
{{--                    <li class="nav-item"><a class="nav-link {{ Request::is('merchant/*') ? 'active mm-active' : '' }}" href="/merchant">Mechants</a></li>--}}
                    @if (Auth::user()->isSuperAdmin())
                    <li class="nav-item"><a class="nav-link {{ Request::is('coupons/*') ? 'active mm-active' : '' }}" href="/coupons">Coupons</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('coupon/category/*') ? 'active mm-active' : '' }}" href="/coupon/category">Coupon Category</a></li>
                    @endif
                </ul>
            </div><!-- end Hotel -->
            @if(Auth::user()->userType && Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->transactionRead==1)
            <div id="transactions" class="main-icon-menu-pane {{ Request::is('transaction/*') || Request::is('diningTransactionDetail/*') || Request::is('transactionType/*') ? 'active mm-active' : '' }}" >
                <div class="title-box">
                    <h6 class="menu-title">Transactions</h6>
                </div>
                <ul class="nav">
                    <li class="nav-item"><a class="nav-link {{ Request::is('transaction/room*') ? 'active mm-active' : '' }}" href="/transaction/room">Hotel</a></li>
                    @if (Auth::user()->isSuperAdmin())
                    <li class="nav-item"><a class="nav-link {{ Request::is('transaction/travelPackage/*') ? 'active mm-active' : '' }}" href="/transaction/travelPackage">Tour</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('diningTransactionDetail/*') ? 'active mm-active' : '' }}" href="/diningTransactionDetail">Dining</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('transaction/transportation/*') ? 'active mm-active' : '' }}" href="/transaction/transportation">Transportation</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('visaTransactionDetail/*') ? 'active mm-active' : '' }}" href="/visaTransactionDetail">Visa</a></li>
                    {{-- <li class="nav-item"><a class="nav-link {{ Request::is('transactionType/*') ? 'active mm-active' : '' }}" href="/transactionType">Transaction Type</a></li> --}}
                    @endif
                </ul>
            </div>
            @endif
            <div id="settings" class="main-icon-menu-pane {{
                            Request::is('preference/*') ||
                            Request::is('voucherClaimStatus/*') ||
                            Request::is('generalTermsAndConditions/*') ||
                            Request::is('banners/*') ||
                            Request::is('facilities/*') ||
                            Request::is('propertyType/*') ||
                            Request::is('amenities/*')   ? 'active mm-active' : '' }}" >
                <div class="title-box">
                    <h6 class="menu-title">Settings</h6>
                </div>
                <ul class="nav">
                    <li class="nav-item"><a class="nav-link {{ Request::is('banners/*') ? 'active mm-active' : '' }}" href="/banners">Banners</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('facilities/*') ? 'active mm-active' : '' }}" href="/facilities">Facilities</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('amenities/*') ? 'active mm-active' : '' }}" href="/amenities">Amenities</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('propertyType/*') ? 'active mm-active' : '' }}" href="/propertyType">Property Types</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('voucherClaimStatus/*') ? 'active mm-active' : '' }}" href="/voucherClaimStatus">Voucher Claim Status</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('userType/*') ? 'active mm-active' : '' }}" href="/userType">User Types</a></li>
                    {{-- <li class="nav-item"><a class="nav-link {{ Request::is('userType/*') ? 'active mm-active' : '' }}" href="/permission">Permissions</a></li> --}}
                    <li class="nav-item"><a class="nav-link {{ Request::is('userType/*') ? 'active mm-active' : '' }}" href="/userPermission">User Permissions</a></li>
                    @if(Auth::user()->isSuperAdmin())
                    <li class="nav-item"><a class="nav-link {{ Request::is('userType/*') ? 'active mm-active' : '' }}" href="/actionHistory">Action History</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('actionHistory/room/*') ? 'active mm-active' : '' }}" href="/actionHistory/room">Room Action History</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('actionHistory/transaction/*') ? 'active mm-active' : '' }}" href="/actionHistory/transaction">Transaction Action History</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('payment-gateways') ? 'active mm-active' : '' }}" href="/payment-gateways">Payment Gateways</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('preference/currencies/*') ? 'active mm-active' : '' }}" href="/preference/currencies">Currency List</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('preference/languages/*') ? 'active mm-active' : '' }}" href="/preference/languages">Language Settings</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('general-setting/*') ? 'active mm-active' : '' }}" href="/general-setting">General Settings</a></li>
{{--                    <li class="nav-item"><a class="nav-link {{ Request::is('preferences') ? 'active mm-active' : '' }}" href="/preferences">{{__('messages.preferences')}}</a></li>--}}
                    {{-- <li class="nav-item"><a class="nav-link {{ Request::is('generalTermsAndConditions/*') ? 'active mm-active' : '' }}" href="/generalTermsAndConditions">Terms and Conditions</a></li> --}}
                    <li class="nav-item"><a class="nav-link {{ Request::is('email-setting/*') ? 'active mm-active' : '' }}" href="/email-setting">Email Settings</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('mail-chimp-setting/*') ? 'active mm-active' : '' }}" href="/mail-chimp-setting">Mail Chimp Settings</a></li>
                    @endif
                </ul>
            </div><!-- end Dashboards -->

            <div id="dining" class="main-icon-menu-pane {{ Request::is('dining/*') ? 'active mm-active' : '' }}">
                <div class="title-box">
                    <h6 class="menu-title">Dining</h6>
                </div>
                <ul class="nav">
                    {{-- <li class="nav-item"><a class="nav-link {{ Request::is('dining/franchise/*') ? 'active mm-active' : '' }}" href="/dining/franchise">Franchise</a></li> --}}
                    <li class="nav-item"><a class="nav-link {{ Request::is('dining/restaurant/*') ? 'active mm-active' : '' }}" href="/dining/restaurant">Restaurant</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('dining/voucher/*') ? 'active mm-active' : '' }}" href="/dining/voucher">Vouchers</a></li>
                    {{-- <li class="nav-item"><a class="nav-link {{ Request::is('dining/menu/*') ? 'active mm-active' : '' }}" href="/dining/menu">Menu / Dish</a></li> --}}
                    {{-- <li class="nav-item"><a class="nav-link {{ Request::is('dining/categoryFood/*') ? 'active mm-active' : '' }}" href="/dining/categoryFood">Food Category</a></li> --}}
                    {{-- <li class="nav-item"><a class="nav-link {{ Request::is('dining/*') ? 'active mm-active' : '' }}" href="/dining">Vouchers</a></li> --}}
                    {{-- <li class="nav-item"><a class="nav-link {{ Request::is('/voucherUserReview/dining') ? 'active mm-active' : '' }}" href="/voucherUserReview/dining">Voucher User Reviews</a></li> --}}
                    {{-- <li class="nav-item"><a class="nav-link {{ Request::is('diningTransactionDetail/*') ? 'active mm-active' : '' }}" href="/diningTransactionDetail">Transactions</a></li> --}}
                </ul>
            </div>
            <!-- end Dining -->
            <div id="transportation" class="main-icon-menu-pane {{ Request::is('transportationCategory/*') || Request::is('transportation/*')  ? 'active mm-active' : '' }}">
                <div class="title-box">
                    <h6 class="menu-title">Transportation</h6>
                </div>
                <ul class="nav">
                    <li class="nav-item"><a class="nav-link {{ Request::is('transportationCategory/*') ? 'active mm-active' : '' }}" href="/transportationCategory">Transportation Category</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('transportation/*') ? 'active mm-active' : '' }}" href="/transportation">Vouchers</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('/voucherUserReview/transportation') ? 'active mm-active' : '' }}" href="/voucherUserReview/transportation">Voucher User Reviews</a></li>
                    {{-- <li class="nav-item"><a class="nav-link {{ Request::is('transportationTransactionDetail/*') ? 'active mm-active' : '' }}" href="/transportationTransactionDetail">Transactions</a></li> --}}
                </ul>
            </div>
            <div id="membership" class="main-icon-menu-pane {{ Request::is('admin/membership/*')  ? 'active mm-active' : '' }}">
                <div class="title-box">
                    <h6 class="menu-title">Membership</h6>
                </div>
                <ul class="nav">
                    <li class="nav-item"><a class="nav-link {{ Request::is('admin/membership/plan') || Request::is('admin/membership/plan/*') ? 'active mm-active' : '' }}" href="/admin/membership/plan">Membership Plans</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('admin/membership/privileges') || Request::is('admin/membership/privileges/*') ? 'active mm-active' : '' }}" href="/admin/membership/privileges">Membership Privileges </a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('admin/membership/users') || Request::is('admin/membership/users/*') ? 'active mm-active' : '' }}" href="/admin/membership/users">Membership Users</a></li>
{{--                    <li class="nav-item"><a class="nav-link {{ Request::is('admin/membership/settings') || Request::is('admin/membership/settings/*') ? 'active mm-active' : '' }}" href="/admin/membership/settings">Membership Settings</a></li>--}}
                </ul>
            </div><!-- end Dining -->
            @include('masayapoints::partials.navigation-list')
            <div id="visa" class="main-icon-menu-pane {{ Request::is('visaType/*') || Request::is('visaApplicantType/*') || Request::is('visaFAQ/*') ? 'active mm-active' : '' }}">
                <div class="title-box">
                    <h6 class="menu-title">Visa</h6>
                </div>
                <ul class="nav">
                    <li class="nav-item"><a class="nav-link {{ Request::is('visaType/*') ? 'active mm-active' : '' }}" href="/visaType">Visa Type</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('visaApplicantType/*') ? 'active mm-active' : '' }}" href="/visaApplicantType">Applicant Type</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('visaFAQ/*') ? 'active mm-active' : '' }}" href="/visaFAQ">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('visa/*') ? 'active mm-active' : '' }}" href="/visa">Vouchers</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('/voucherUserReview/visa') ? 'active mm-active' : '' }}" href="/voucherUserReview/visa">Voucher User Reviews</a></li>
                    {{-- <li class="nav-item"><a class="nav-link {{ Request::is('visaTransactionDetail/*') ? 'active mm-active' : '' }}" href="/visaTransactionDetail">Transactions</a></li> --}}
                </ul>
            </div><!-- end Dining -->
            <div id="travel" class="main-icon-menu-pane {{ Request::is('travelPackage/*') || Request::is('travelPackageSales/*') ? 'active mm-active' : '' }}" >
                <div class="title-box">
                    <h6 class="menu-title">Tours</h6>
                </div>
                <ul class="nav">
                    {{-- All --}}
                    <li class="nav-item"><a class="nav-link {{ Request::is('travelPackage/') ? 'active mm-active' : '' }}" href="/travelPackage">All</a></li>
                    {{-- Domestic --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('travelPackage/domestic/*') ? 'active mm-active' : '' }}" href="#domesticElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="domesticElements">Domestic</a>
                        <div class="collapse {{ Request::is('travelPackage/domestic/*') ? 'show' : '' }}" id="domesticElements" style="">
                            <ul class="nav flex-column" style="text-indent: 20px;">
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::is('travelPackage/domestic/full/*') ? 'active mm-active' : '' }}" href="#domesticFullElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="domesticFullElements">Full</a>
                                        <div class="collapse {{ Request::is('travelPackage/domestic/full/*') ? 'show' : '' }}" id="domesticFullElements" style="">
                                            <ul class="nav flex-column" style="text-indent: 50px; list-style-type:none !important">
                                                <li class="nav-item">
                                                    <a class="nav-link {{ Request::is('travelPackage/domestic/full/git*') ? 'active mm-active' : '' }}" href="/travelPackage/domestic/full/git">GIT</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ Request::is('travelPackage/domestic/full/fit*') ? 'active mm-active' : '' }}" href="/travelPackage/domestic/full/fit">FIT</a>
                                                </li>
                                            </ul>
                                        </div>
                                </li><!--end nav-item-->
                                <li class="nav-item sub-nav">
                                    <a class="nav-link" href="#domesticLandElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="domesticLandElements">Land</a>
                                        <div class="collapse {{ Request::is('travelPackage/domestic/land/*') ? 'show' : '' }}" id="domesticLandElements" style="">
                                            <ul class="nav flex-column" style="text-indent: 50px; list-style-type:none !important">
                                                <li class="nav-item">
                                                    <a class="nav-link {{ Request::is('travelPackage/domestic/land/git*') ? 'active mm-active' : '' }}" href="/travelPackage/domestic/land/git">GIT</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ Request::is('travelPackage/domestic/land/fit*') ? 'active mm-active' : '' }}" href="/travelPackage/domestic/land/fit">FIT</a>
                                                </li>
                                            </ul>
                                        </div>
                                </li><!--end nav-item-->
                                <li class="nav-item sub-nav">
                                    <a class="nav-link {{ Request::is('travelPackage/domestic/tours/ind*') ? 'active mm-active' : '' }}" href="/travelPackage/domestic/tours/ind">Tours</a>
                                </li><!--end nav-item-->
                            </ul><!--end nav-->
                        </div><!--end sidebarElements-->
                    </li>

                    {{-- International --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('travelPackage/international/*') ? 'active mm-active' : '' }}" href="#internationalElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="internationalElements">International</a>
                        <div class="collapse {{ Request::is('travelPackage/international/*') ? 'show' : '' }}" id="internationalElements" style="">
                            <ul class="nav flex-column" style="text-indent: 20px;">
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::is('travelPackage/international/full/*') ? 'active mm-active' : '' }}" href="#internationalFullElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="internationalFullElements">Full</a>
                                        <div class="collapse {{ Request::is('travelPackage/international/full/*') ? 'show' : '' }}" id="internationalFullElements" style="">
                                            <ul class="nav flex-column" style="text-indent: 50px; list-style-type:none !important">
                                                <li class="nav-item">
                                                    <a class="nav-link {{ Request::is('travelPackage/international/full/git*') ? 'active mm-active' : '' }}" href="/travelPackage/international/full/git">GIT</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ Request::is('travelPackage/international/full/fit*') ? 'active mm-active' : '' }}" href="/travelPackage/international/full/fit">FIT</a>
                                                </li>
                                            </ul>
                                        </div>
                                </li><!--end nav-item-->
                                <li class="nav-item sub-nav">
                                    <a class="nav-link {{ Request::is('travelPackage/international/land/*') ? 'active mm-active' : '' }}" href="#internationalLandElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="internationalLandElements">Land</a>
                                        <div class="collapse {{ Request::is('travelPackage/international/land/*') ? 'show' : '' }}" id="internationalLandElements" style="">
                                            <ul class="nav flex-column" style="text-indent: 50px; list-style-type:none !important">
                                                <li class="nav-item">
                                                    <a class="nav-link {{ Request::is('travelPackage/international/land/git*') ? 'active mm-active' : '' }}" href="/travelPackage/international/land/git">GIT</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ Request::is('travelPackage/international/land/fit*') ? 'active mm-active' : '' }}" href="/travelPackage/international/land/fit">FIT</a>
                                                </li>
                                            </ul>
                                        </div>
                                </li><!--end nav-item-->
                                <li class="nav-item sub-nav">
                                    <a class="nav-link {{ Request::is('travelPackage/international/tours/ind*') ? 'active mm-active' : '' }}" href="/travelPackage/international/tours/ind">Tours</a>
                                </li><!--end nav-item-->
                            </ul><!--end nav-->
                        </div><!--end sidebarElements-->
                    </li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('travelPackage/customized/tours/ind*') ? 'active mm-active' : '' }}" href="/travelPackage/customized/tours/ind" >Customized</a></li>


                    {{-- Sales --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('travelPackageSales/*') ? 'active mm-active' : '' }}" href="#travelPackageSales" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="travelPackageSales">Tour Voucher Sales</a>
                        <div class="collapse {{ Request::is('travelPackageSales/*') ? 'show' : '' }}" id="travelPackageSales" style="">
                            <ul class="nav flex-column" style="text-indent: 20px;">
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::is('travelPackageSales/upcoming/*') ? 'active mm-active' : '' }}" href="/travelPackageSales/upcoming">Upcoming</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::is('travelPackageSales/completed/*') ? 'active mm-active' : '' }}" href="/travelPackageSales/completed">Completed</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::is('travelPackageSales/cancelled/*') ? 'active mm-active' : '' }}" href="/travelPackageSales/cancelled">Cancelled</a>
                                </li>
                            </ul><!--end nav-->
                        </div><!--end sidebarElements-->
                    </li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('travelPackage/voucherUserReview') ? 'active mm-active' : '' }}" href="/voucherUserReview/tours">Voucher User Reviews</a></li>
                </ul>
            </div>


        </div><!--end menu-body-->
    </div><!-- end main-menu-inner-->
</div>
<!-- end leftbar-tab-menu-->

<!-- Top Bar Start -->
<div class="topbar">
    <!-- Navbar -->
    <nav class="navbar-custom d-flex justify-content-between">

        <ul class="list-unstyled topbar-nav mb-0 d-flex">
            <li>
                <a href="/dashboard">
                    <span class="responsive-logo">
                        <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm align-self-center" height="34">
                    </span>
                </a>
            </li>
            <li class="d-flex justify-content-center align-items-center">
                <button class="button-menu-mobile nav-link">
                    <i data-feather="menu" class="align-self-center"></i>
                </button>
            </li>
            <li class="hide-phone app-search">
                <form role="search" class="">
                    <input type="text" id="AllCompo" placeholder="Search..." class="form-control">
                    <a class="d-flex justify-content-center align-items-center" href=""><i class="fas fa-search"></i></a>
                </form>
            </li>
        </ul>
        <ul class="list-unstyled topbar-nav float-right mb-0 ">
            <li class="dropdown">
                <a class="nav-link d-flex align-items-center dropdown-toggle waves-effect waves-light nav-user" data-toggle="dropdown" href="#" role="button"
                   aria-haspopup="false" aria-expanded="false">
                    <img src="{{asset('images/masaya-favicon.png')}}" alt="profile-user" class="rounded-circle" />
                    <span class="ml-2 nav-user-name hidden-sm">{{Auth::user()->firstName}}<i class="mdi mdi-chevron-down"></i> </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a href="/user/profile" class="dropdown-item" type="submit"><i class="dripicons-user text-muted mr-2"></i> Profile</a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item" type="submit"><i class="dripicons-exit text-muted mr-2"></i> Logout</button>
                    </form>
                </div>
            </li>

        </ul><!--end topbar-nav-->
    </nav>
    <!-- end navbar-->
</div>
<!-- Top Bar End -->
