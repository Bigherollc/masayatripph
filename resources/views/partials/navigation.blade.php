<!-- leftbar-tab-menu -->
<div class="leftbar-tab-menu">
    <div class="main-icon-menu">
        @if (auth()->guard('admin')->user()->hasRole('Super Admin'))
        <a href="/dashboard" class="logo logo-metrica d-block text-center">
            <span>
                <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm">
            </span>
        </a>
        @elseif (auth()->guard('admin')->user()->hasRole('Dining Admin'))
        <a href="javascript:void(0)">
            <span>
                <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm">
            </span>
        </a>
        @else
        <a href="/dashboard/{{ Crypt::encryptString(auth()->guard('admin')->user()->hotelDetails()?->hotelId) }}" class="logo logo-metrica d-block text-center">
            <span>
                <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm">
            </span>
        </a>
        @endif

        <nav id="sidebar">
            <ul>
                <li>
                    <span class="logo">
                        @if (auth()->guard('admin')->user()->hasRole('Super Admin'))
                        <a href="/dashboard" class="logo logo-metrica d-block text-center">
                            <span>
                                <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm">
                            </span>
                        </a>
                        @elseif (auth()->guard('admin')->user()->hasRole('Dining Admin'))
                        <a href="javascript:void(0)" class="logo logo-metrica d-block text-center">
                            <span>
                                <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm">
                            </span>
                        </a>
                        @else
                        <a href="/dashboard/{{ Crypt::encryptString(auth()->guard('admin')->user()->hotelDetails()?->hotelId) }}" class="logo logo-metrica d-block text-center">
                            <span>
                                <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm">
                            </span>
                        </a>
                        @endif
                    </span>
                    <button onclick="toggleSidebar()" class="button-menu-mobile" id="toggle-btn">
                      <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                        <path d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z" />
                      </svg>
                    </button>
                </li>
                @if(! auth()->guard('admin')->user()->hasRole('Dining Admin'))
                    <li>
                        <a class="ml-2 {{ Request::is('dashboard/*') ? 'active mm-active' : '' }}" href="/dashboard">
                            <i data-feather="monitor" class="align-self-center menu-icon icon-dual"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                @endif

                @if(auth()->guard('admin')->user()->hasAnyPermission(['hotel management list', 'hotel user list', 'hotel booking list']))
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#hotel">
                            <i data-feather="layers" class="align-self-center menu-icon icon-dual"></i>
                            <span>Hotel Management</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu {{ Request::is('hotel') || Request::is('hotel/*') || Request::is('hotelUserReview') || Request::is('hotelUserReview/*') ? 'show' : ''}}">
                        <div>
                            @if (auth()->guard('admin')->user()->hasRole('Super Admin'))
                                <li><a class="{{ Request::is('hotel/*') && !Request::is('hotel/ratePlan/*')  && !Request::is('hotel/room/*') && !Request::is('hotel/discount/*')  && !Request::is('hotel/roomType/*') && !Request::is('hotel/bookings/*') && !Request::is('hotel/contract/*') ? 'active mm-active' : '' }}" href="/hotel">Hotel Management</a></li>
                                @if (empty($hotelSubCategory) || !$hotelSubCategory)
                                    <li><a class="{{ Request::is('hotelUserReview/*') ? 'active mm-active' : '' }}" href="/hotelUserReview">Hotel User Reviews</a></li>
                                @endif
                            @else
                                <li><a class="{{ Request::is('myHotel/*') ||  Request::is('hotel/view/*') ? 'active mm-active' : '' }}" href="/myHotel">Hotel Management</a></li>
                                <li><a class="{{ Request::is('hotel/ratePlan/*') ? 'active mm-active' : '' }}" href="/hotel/ratePlan/{{Crypt::encryptString(Auth::user()->hotelDetails()->hotelId)}}">Rate Plans</a></li>
                                <li><a class="{{ Request::is('hotel/roomType/*') ? 'active mm-active' : '' }}" href="/hotel/roomType/{{Crypt::encryptString(Auth::user()->hotelDetails()->hotelId)}}">Room Types</a></li>
                                <li><a class="{{ Request::is('hotel/room/*') ? 'active mm-active' : '' }}" href="/hotel/room/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}">Room Rates</a></li>
                                <li><a class="{{ Request::is('hotel/discount/*') ? 'active mm-active' : '' }}" href="/hotel/discount/{{Crypt::encryptString(Auth::user()->hotelDetails()->hotelId)}}">Discount Rate Plans</a></li>
                                <li><a class="{{ Request::is('hotelUserReview/*') ? 'active mm-active' : '' }}" href="/hotelUserReview">User Reviews</a></li>
                                <li><a class="{{ Request::is('hotel/bookings/*') ? 'active mm-active' : '' }}" href="/hotel/bookings/{{Crypt::encryptString(Auth::user()->hotelDetails()->hotelId)}}">Bookings</a></li>
                            @endif
                            
                            @if (!empty($hotelSubCategory) && $hotelSubCategory && auth()->guard('admin')->user()->hasRole('Super Admin') && $hotel)
                                <li><a class="{{ Request::is('hotel/ratePlan/*') ? 'active mm-active' : '' }}" href="/hotel/ratePlan/{{Crypt::encryptString($hotel['id'])}}">Rate Plans</a></li>
                                <li><a class="{{ Request::is('hotel/roomType/*') ? 'active mm-active' : '' }}" href="/hotel/roomType/{{Crypt::encryptString($hotel['id'])}}">Room Types</a></li>
                                <li><a class="{{ Request::is('hotel/room/*') ? 'active mm-active' : '' }}" href="/hotel/room/{{Crypt::encryptString($hotel['id'])}}">Room Rates</a></li>
                                <li><a class="{{ Request::is('hotel/discount/*') ? 'active mm-active' : '' }}" href="/hotel/discount/{{Crypt::encryptString($hotel['id'])}}">Discount Rate Plans</a></li>
                                <li><a class="{{ Request::is('hotelUserReview/hotel/*') ? 'active mm-active' : '' }}" href="/hotelUserReview/hotel/{{Crypt::encryptString($hotel['id'])}}">User Reviews</a></li>
                                <li><a class="{{ Request::is('hotel/bookings/*') ? 'active mm-active' : '' }}" href="/hotel/bookings/{{Crypt::encryptString($hotel['id'])}}">Bookings</a></li>
                                <li><a class="{{ Request::is('hotel/contract/*') ? 'active mm-active' : '' }}" href="/hotel/contract/{{Crypt::encryptString($hotel['id'])}}">Contract</a></li>
                            @else
                                <li><a class="{{ Request::is('hotel/bookings/*') ? 'active mm-active' : '' }}" href="/hotel/bookings/">Bookings</a></li>
                            @endif
                        </div>
                    </ul>
                </li>
                @endif

                @if(auth()->guard('admin')->user()->hasPermissionTo('tours list'))
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#travel">
                            <i data-feather="map" class="align-self-center menu-icon icon-dual"></i>
                            <span>Tours</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu {{ Request::is('admin/tours/') || Request::is('admin/tours/*') || Request::is('admin/tours') ? 'show' : ''}}">
                        <div>
                            <li ><a class="{{ Request::is('admin/tours/') ? 'active mm-active ' : '' }}" href="/admin/tours">All</a></li>
                        {{-- Domestic --}}
                        <li>
                            <a class="{{ Request::is('admin/tours/domestic/*') ? 'active mm-active' : '' }}" href="#domesticElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="domesticElements">Domestic</a>
                            <div class="collapse {{ Request::is('admin/tours/domestic/*') ? 'show' : '' }}" id="domesticElements" style="">
                                <ul class="flex-column" style="text-indent: 20px;">
                                    <li>
                                        <a class="{{ Request::is('admin/tours/domestic/full/*') ? 'active mm-active' : '' }}" href="#domesticFullElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="domesticFullElements">Full</a>
                                            <div class="collapse {{ Request::is('admin/tours/domestic/full/*') ? 'show' : '' }}" id="domesticFullElements" style="">
                                                <ul class="flex-column" style="text-indent: 50px; list-style-type:none !important">
                                                    <li>
                                                        <a class="{{ Request::is('admin/tours/domestic/full/git*') ? 'active mm-active' : '' }}" href="/admin/tours/domestic/full/git">GIT</a>
                                                    </li>
                                                    <li>
                                                        <a class="{{ Request::is('admin/tours/domestic/full/fit*') ? 'active mm-active' : '' }}" href="/admin/tours/domestic/full/fit">FIT</a>
                                                    </li>
                                                </ul>
                                            </div>
                                    </li><!--end nav-item-->
                                    <li class="nav-item sub-nav">
                                        <a class="nav-link" href="#domesticLandElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="domesticLandElements">Land</a>
                                            <div class="collapse {{ Request::is('admin/tours/domestic/land/*') ? 'show' : '' }}" id="domesticLandElements" style="">
                                                <ul class="flex-column" style="text-indent: 50px; list-style-type:none !important">
                                                    <li class="nav-item">
                                                        <a class="{{ Request::is('admin/tours/domestic/land/git*') ? 'active mm-active' : '' }}" href="/admin/tours/domestic/land/git">GIT</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="{{ Request::is('admin/tours/domestic/land/fit*') ? 'active mm-active' : '' }}" href="/admin/tours/domestic/land/fit">FIT</a>
                                                    </li>
                                                </ul>
                                            </div>
                                    </li><!--end nav-item-->
                                    <li class="nav-item sub-nav">
                                        <a class="{{ Request::is('admin/tours/domestic/tours/ind*') ? 'active mm-active' : '' }}" href="/admin/tours/domestic/tours/ind">Tours</a>
                                    </li><!--end nav-item-->
                                </ul><!--end nav-->
                            </div><!--end sidebarElements-->
                        </li>

                        {{-- International --}}
                        <li class="nav-item">
                            <a class="{{ Request::is('admin/tours/international/*') ? 'active mm-active' : '' }}" href="#internationalElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="internationalElements">International</a>
                            <div class="collapse {{ Request::is('admin/tours/international/*') ? 'show' : '' }}" id="internationalElements" style="">
                                <ul class="flex-column" style="text-indent: 20px;">
                                    <li class="nav-item">
                                        <a class="{{ Request::is('admin/tours/international/full/*') ? 'active mm-active' : '' }}" href="#internationalFullElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="internationalFullElements">Full</a>
                                            <div class="collapse {{ Request::is('admin/tours/international/full/*') ? 'show' : '' }}" id="internationalFullElements" style="">
                                                <ul class="flex-column" style="text-indent: 50px; list-style-type:none !important">
                                                    <li class="nav-item">
                                                        <a class="{{ Request::is('admin/tours/international/full/git*') ? 'active mm-active' : '' }}" href="/admin/tours/international/full/git">GIT</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="{{ Request::is('admin/tours/international/full/fit*') ? 'active mm-active' : '' }}" href="/admin/tours/international/full/fit">FIT</a>
                                                    </li>
                                                </ul>
                                            </div>
                                    </li><!--end nav-item-->
                                    <li class="nav-item sub-nav">
                                        <a class="{{ Request::is('admin/tours/international/land/*') ? 'active mm-active' : '' }}" href="#internationalLandElements" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="internationalLandElements">Land</a>
                                            <div class="collapse {{ Request::is('admin/tours/international/land/*') ? 'show' : '' }}" id="internationalLandElements" style="">
                                                <ul class="flex-column" style="text-indent: 50px; list-style-type:none !important">
                                                    <li class="nav-item">
                                                        <a class="{{ Request::is('admin/tours/international/land/git*') ? 'active mm-active' : '' }}" href="/admin/tours/international/land/git">GIT</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="{{ Request::is('admin/tours/international/land/fit*') ? 'active mm-active' : '' }}" href="/admin/tours/international/land/fit">FIT</a>
                                                    </li>
                                                </ul>
                                            </div>
                                    </li><!--end nav-item-->
                                    <li class="nav-item sub-nav">
                                        <a class="{{ Request::is('admin/tours/international/tours/ind*') ? 'active mm-active' : '' }}" href="/admin/tours/international/tours/ind">Tours</a>
                                    </li><!--end nav-item-->
                                </ul><!--end nav-->
                            </div><!--end sidebarElements-->
                        </li>
                        <li class="nav-item"><a class="{{ Request::is('admin/tours/customized/tours/ind*') ? 'active mm-active' : '' }}" href="/admin/tours/customized/tours/ind" >Customized</a></li>


                        {{-- Sales --}}
                        <li class="nav-item">
                            <a class="{{ Request::is('travelPackageSales/*') ? 'active mm-active' : '' }}" href="#travelPackageSales" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="travelPackageSales">Tour Voucher Sales</a>
                            <div class="collapse {{ Request::is('travelPackageSales/*') ? 'show' : '' }}" id="travelPackageSales" style="">
                                <ul class="flex-column" style="text-indent: 20px;">
                                    <li class="nav-item">
                                        <a class="{{ Request::is('travelPackageSales/upcoming/*') ? 'active mm-active' : '' }}" href="/travelPackageSales/upcoming">Upcoming</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="{{ Request::is('travelPackageSales/completed/*') ? 'active mm-active' : '' }}" href="/travelPackageSales/completed">Completed</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="{{ Request::is('travelPackageSales/cancelled/*') ? 'active mm-active' : '' }}" href="/travelPackageSales/cancelled">Cancelled</a>
                                    </li>
                                </ul><!--end nav-->
                            </div><!--end sidebarElements-->
                        </li>
                        <li class="nav-item"><a class="{{ Request::is('travelPackage/voucherUserReview') ? 'active mm-active' : '' }}" href="/voucherUserReview/tours">Voucher User Reviews</a></li>

                        </div>
                    </ul>
                </li>
                @endif

                @if(auth()->guard('admin')->user()->hasAnyPermission(['restaurant list', 'dining voucher list']))
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#dining">
                            <i data-feather="gift" class="align-self-center menu-icon icon-dual"></i>
                            <span>Dining</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu {{ Request::is('dining') || Request::is('dining/*') ? 'show' : ''}}">
                      <div>
                        @if (auth()->guard('admin')->user()->hasRole('Super Admin'))
                            @if(auth()->guard('admin')->user()->hasPermissionTo('restaurant list'))
                            <li><a class="{{ Request::is('dining/restaurant/*') ? 'active mm-active' : '' }}" href="/dining/restaurant">Restaurant</a></li>
                            @endif
                            @if(auth()->guard('admin')->user()->hasPermissionTo('dining voucher list'))
                            <li><a class="{{ Request::is('dining/vouchers/*') ? 'active mm-active' : '' }}" href="/dining/vouchers">Vouchers</a></li> 
                            @endif
                        @elseif (auth()->guard('admin')->user()->hasRole('Dining Admin'))
                            @if(auth()->guard('admin')->user()->hasPermissionTo('restaurant list'))
                            <li><a class="{{ Request::is('dining/myRestaurant/*') ? 'active mm-active' : '' }}" href="{{ route('restaurant.management.show') }}">Restaurant Management</a></li>
                            @endif
                            @if(auth()->guard('admin')->user()->hasPermissionTo('dining voucher list'))
                            <li><a class="{{ Request::is('dining/myRestaurant/vouchers*') ? 'active mm-active' : '' }}" href="{{ route('restaurant.management.vouchers') }}">Vouchers</a></li>
                            @endif
                        @endif
                      </div>
                    </ul>
                </li>
                @endif

                @if(auth()->guard('admin')->user()->hasAnyPermission(['transportation category list', 'transportation voucher list', 'transportation voucher user reviews list'])) 
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#transportation">
                            <i data-feather="truck" class="align-self-center menu-icon icon-dual"></i>
                            <span>Transportation</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu {{ Request::is('transportation') || Request::is('transportation/*') ? 'show' : ''}}">
                      <div>
                        @if(auth()->guard('admin')->user()->hasPermissionTo('transportation category list'))
                        <li><a class="{{ Request::is('transportationCategory/*') ? 'active mm-active show' : '' }}" href="/transportationCategory">Transportation Category</a></li>
                        @endif
                        @if(auth()->guard('admin')->user()->hasPermissionTo('transportation voucher list'))
                        <li><a class="{{ Request::is('transportation/*') ? 'active mm-active show' : '' }}" href="/transportation">Vouchers</a></li>
                        @endif
                        @if(auth()->guard('admin')->user()->hasPermissionTo('transportation voucher user reviews list'))
                        <li><a class="{{ Request::is('/voucherUserReview/transportation') ? 'active mm-active show' : '' }}" href="/voucherUserReview/transportation">Voucher User Reviews</a></li>
                        @endif
                        {{-- <li><a class="{{ Request::is('transportationTransactionDetail/*') ? 'active mm-active' : '' }}" href="/transportationTransactionDetail">Transactions</a></li> --}}
                      </div>
                    </ul>
                </li>
                @endif

                @if(auth()->guard('admin')->user()->hasAnyPermission(['visa type list', 'application type list', 'faq list', 'visa voucher list', 'visa voucher user reviews list']))
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#visa">
                            <i data-feather="globe" class="align-self-center menu-icon icon-dual"></i>
                            <span>Visa</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu {{Request::is('visaType/*') || Request::is('visaApplicantType/*') || Request::is('visaFAQ/*') || Request::is('visa/*') || Request::is('/voucherUserReview/visa') ? 'show' : ''}}">
                      <div>
                        @if(auth()->guard('admin')->user()->hasPermissionTo('visa type list'))
                        <li><a class="{{ Request::is('visaType/*') ? 'active mm-active' : '' }}" href="/visaType">Visa Type</a></li>
                        @endif
                        @if(auth()->guard('admin')->user()->hasPermissionTo('application type list'))
                        <li><a class="{{ Request::is('visaApplicantType/*') ? 'active mm-active' : '' }}" href="/visaApplicantType">Applicant Type</a></li>
                        @endif
                        @if(auth()->guard('admin')->user()->hasPermissionTo('faq list'))
                        <li><a class="{{ Request::is('visaFAQ/*') ? 'active mm-active' : '' }}" href="/visaFAQ">FAQ</a></li>
                        @endif
                        @if(auth()->guard('admin')->user()->hasPermissionTo('visa voucher list'))
                        <li><a class="{{ Request::is('visa/*') ? 'active mm-active' : '' }}" href="/visa">Vouchers</a></li>
                        @endif
                        @if(auth()->guard('admin')->user()->hasPermissionTo('visa voucher user reviews list'))
                        <li><a class="{{ Request::is('/voucherUserReview/visa') ? 'active mm-active' : '' }}" href="/voucherUserReview/visa">Voucher User Reviews</a></li>
                        @endif
                        {{-- <li><a class="{{ Request::is('visaTransactionDetail/*') ? 'active mm-active' : '' }}" href="/visaTransactionDetail">Transactions</a></li> --}}
                      </div>
                    </ul>
                </li>
                @endif

                @if(auth()->guard('admin')->user()->hasAnyPermission(['coupons list', 'coupon categories list']))
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#coupons">
                            <i data-feather="tag" class="align-self-center menu-icon icon-dual"></i>
                            <span>Coupon Management</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu {{ Request::is('coupons') || Request::is('coupon/*') ? 'show' : ''}}">
                      <div>
                        {{-- @if (Auth::user()->isSuperAdmin())
                            <li><a class="{{ Request::is('voucher/list/*') || Request::is('voucher/view/*')   ? 'active mm-active' : '' }}" href="/voucher">Vouchers</a></li>
                            <li><a class="{{ Request::is('voucherCategory/*') ? 'active mm-active' : '' }}" href="/voucherCategory">Voucher Categories</a></li>
                            <li><a class="{{ Request::is('voucherSales/*') ? 'active mm-active' : '' }}" href="/voucherSales">Voucher Sales</a></li>
                        @else
                            <li><a class="{{ Request::is('voucher/list/*') || Request::is('voucher/view/*')   ? 'active mm-active' : '' }}" href="/voucher/list/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}">Vouchers</a></li>
                            <li><a class="{{ Request::is('voucherCategory/*') ? 'active mm-active' : '' }}" href="/voucherCategory/list/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}">Voucher Categories</a></li>
                            <li><a class="{{ Request::is('voucherSales/*') ? 'active mm-active' : '' }}" href="/voucherSales/list/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}">Voucher Sales</a></li>
                        @endif --}}
    {{--                    <li><a class="{{ Request::is('voucherCategory/*') ? 'active mm-active' : '' }}" href="/voucherCategory">Voucher Categories</a></li>--}}
    {{--                    <li><a class="{{ Request::is('voucherUserReview/*') ? 'active mm-active' : '' }}" href="/voucherUserReview">Voucher User Reviews</a></li>--}}
    {{--                    <li><a class="{{ Request::is('voucherInclusions/*') ? 'active mm-active' : '' }}" href="/voucherInclusions">Inclusions</a></li>--}}
    {{--                    <li><a class="{{ Request::is('voucherExclusions/*') ? 'active mm-active' : '' }}" href="/voucherExclusions">Exclusions</a></li>--}}
    {{--                    <li><a class="{{ Request::is('merchantType/*') ? 'active mm-active' : '' }}" href="/merchantType">Merchant Types</a></li>--}}
    {{--                    <li><a class="{{ Request::is('merchant/*') ? 'active mm-active' : '' }}" href="/merchant">Mechants</a></li>--}}
                            @if(auth()->guard('admin')->user()->hasPermissionTo('coupons list'))
                            <li><a class="{{ Request::is('coupons/*') ? 'active mm-active' : '' }}" href="/coupons">Coupons</a></li>
                            @endif
                            @if(auth()->guard('admin')->user()->hasPermissionTo('coupon categories list'))
                            <li><a class="{{ Request::is('coupon/category/*') ? 'active mm-active' : '' }}" href="/coupon/category">Coupon Category</a></li>
                            @endif
                      </div>
                    </ul>
                </li>
                @endif

                @if(auth()->guard('admin')->user()->hasAnyPermission(['hotel transactions list', 'tour transactions list', 'dining transactions list', 'transportation transactions list', 'visa transactions list']))
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#transactions">
                            <i data-feather="activity" class="align-self-center menu-icon icon-dual"></i>
                            <span>Transactions</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu {{
                        Request::is('transaction/room*') ||
                        Request::is('transaction/travelPackage/*') ||
                        Request::is('transaction/transportation/*') ||
                        Request::is('diningTransactionDetail/*') ||
                        Request::is('visaTransactionDetail/*') ?
                        'show' :
                        ''
                    }}">
                      <div>
                        @if(auth()->guard('admin')->user()->hasPermissionTo('hotel transactions list'))
                        <li><a class="{{ Request::is('transaction/room*') ? 'active mm-active' : '' }}" href="/transaction/room">Hotel</a></li>
                        @endif
                        @if(auth()->guard('admin')->user()->hasPermissionTo('tour transactions list'))
                        <li><a class="{{ Request::is('transaction/travelPackage/*') ? 'active mm-active' : '' }}" href="/transaction/travelPackage">Tour</a></li>
                        @endif
                        @if(auth()->guard('admin')->user()->hasPermissionTo('dining transactions list'))
                        <li><a class="{{ Request::is('diningTransactionDetail/*') ? 'active mm-active' : '' }}" href="/diningTransactionDetail">Dining</a></li>
                        @endif
                        @if(auth()->guard('admin')->user()->hasPermissionTo('transportation transactions list'))
                        <li><a class="{{ Request::is('transaction/transportation/*') ? 'active mm-active' : '' }}" href="/transaction/transportation">Transportation</a></li>
                        @endif
                        @if(auth()->guard('admin')->user()->hasPermissionTo('visa transactions list'))
                        <li><a class="{{ Request::is('visaTransactionDetail/*') ? 'active mm-active' : '' }}" href="/visaTransactionDetail">Visa</a></li>
                        @endif
                        {{-- <li><a class="{{ Request::is('transactionType/*') ? 'active mm-active' : '' }}" href="/transactionType">Transaction Type</a></li> --}}
                      </div>
                    </ul>
                </li>
                @endif

                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->userRead == 1)
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#users">
                            <i data-feather="users" class="align-self-center menu-icon icon-dual"></i>
                            <span>Admin</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu {{ Request::is('superAdmin/*') || Request::is('hotelAdmin/*') || Request::is('customers/*') ? 'active' : ''}}">
                      <div>
                        @if (Auth::user()->isSuperAdmin())
                        <li><a class="{{ Request::is('superAdmin/*') ? 'active mm-active' : '' }}" href="/superAdmin/list/1">Super Admin Users</a></li>
                        @endif
                        @if(Auth::user()->userType && Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->userRead==1 && (Auth::user()->isSuperAdmin() || Auth::user()->isHotelAdmin()))
                            <li><a class="{{ Request::is('hotelAdmin/*') ? 'active mm-active' : '' }}" href="/hotelAdmin/list/2">Hotel Admin Users</a></li>
                        @endif
                        @if(Auth::user()->userType && Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->userRead==1 && (Auth::user()->isSuperAdmin() || Auth::user()->isDiningAdmin()))
                            <li><a class="{{ Request::is('diningAdmin/*') ? 'active mm-active' : '' }}" href="/diningAdmin/list/4">Dining Admin Users</a></li>
                        @endif
                        @if(Auth::user()->userType && Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->userRead==1 && Auth::user()->isSuperAdmin())
                        <li><a class="{{ Request::is('customers/*') ? 'active mm-active' : '' }}" href="/customers/list/3">Masaya Members</a></li>
                        @endif
                      </div>
                    </ul>
                </li>
                @endif

                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->userRead == 1)
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#users">
                            <i data-feather="users" class="align-self-center menu-icon icon-dual"></i>
                            <span>Admin V2</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu {{ Request::is('admin/employees/*') ? 'active' : ''}}">
                      <div>
                        @if (Auth::user()->isSuperAdmin())
                        <li><a class="{{ Request::is('admin/employees/*') ? 'active mm-active' : '' }}" href="{{route('admin.employees.index')}}">Employees</a></li>
                        @endif
                      </div>
                    </ul>
                </li>
                @endif

                @if (Auth::user()->isSuperAdmin())
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#membership">
                            <i data-feather="credit-card" class="align-self-center menu-icon icon-dual"></i>
                            <span>Membership</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu">
                      <div>
                        <li><a class="{{ Request::is('admin/membership/plan') || Request::is('admin/membership/plan/*') ? 'active mm-active' : '' }}" href="/admin/membership/plan">Membership Plans</a></li>
                        <li><a class="{{ Request::is('admin/membership/privileges') || Request::is('admin/membership/privileges/*') ? 'active mm-active' : '' }}" href="/admin/membership/privileges">Membership Privileges </a></li>
                        <li><a class="{{ Request::is('admin/membership/users') || Request::is('admin/membership/users/*') ? 'active mm-active' : '' }}" href="/admin/membership/users">Membership Users</a></li>
                        <li><a class="{{ Request::is('admin/membership/settings') || Request::is('admin/membership/settings/*') ? 'active mm-active' : '' }}" href="/admin/membership/settings">Membership Settings</a></li>
                      </div>
                    </ul>
                </li>
                @endif

                @if (Auth::user()->isSuperAdmin())
                <li>
                    <a class="ml-2 {{ Request::is('admin/role-permissions/roles') || Request::is('admin/role-permissions/roles/*') ? 'active mm-active' : '' }}" href="/admin/role-permissions/roles">
                        <i data-feather="shield" class="align-self-center menu-icon icon-dual"></i>
                        <span>Roles & Permissions</span>
                    </a>
                </li>
                {{--<li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#membership">
                            <i data-feather="credit-card" class="align-self-center menu-icon icon-dual"></i>
                            <span>Roles & Permissions</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu">
                      <div>
                        <li><a class="{{ Request::is('admin/role-permissions/roles') || Request::is('admin/role-permissions/roles/*') ? 'active mm-active' : '' }}" href="/admin/role-permissions/roles">Roles & Permissions</a></li>
                        <!-- <li><a class="{{ Request::is('admin/role-permissions/permissions') || Request::is('admin/role-permissions/permissions/*') ? 'active mm-active' : '' }}" href="/admin/role-permissions/permissions">Permissions</a></li> -->
                        <!-- <li><a class="{{ Request::is('admin/role-permissions/users') || Request::is('admin/role-permissions/users/*') ? 'active mm-active' : '' }}" href="/admin/role-permissions/users">Employees</a></li> -->
                      </div>
                    </ul>
                </li>--}}
                @endif

                @include('masayapoints::partials.navigation-menu')

                @if (Auth::user()->isSuperAdmin())
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <a href="#settings">
                            <i data-feather="settings" class="align-self-center menu-icon icon-dual"></i>
                            <span>Settings</span>
                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu">
                        <div style="max-height: 500px; overflow-y: auto; background-color: transparent;">
                            <style>
                                /* Custom scrollbar design */
                                div[style*="max-height: 500px; overflow-y: auto;"]::-webkit-scrollbar {
                                    width: 8px;
                                }
                        
                                div[style*="max-height: 500px; overflow-y: auto;"]::-webkit-scrollbar-track {
                                    background: transparent;
                                }
                        
                                div[style*="max-height: 500px; overflow-y: auto;"]::-webkit-scrollbar-thumb {
                                    background-color: #ffffff;
                                    border-radius: 4px;
                                    border: 2px solid transparent;
                                }
                        
                                div[style*="max-height: 500px; overflow-y: auto;"]::-webkit-scrollbar-thumb:hover {
                                    background-color: #555;
                                }
                            </style>
                            <li><a class="{{ Request::is('banners/*') ? 'active mm-active' : '' }}" href="/banners">Banners</a></li>
                            <li><a class="{{ Request::is('facilities/*') ? 'active mm-active' : '' }}" href="/facilities">Facilities</a></li>
                            <li><a class="{{ Request::is('amenities/*') ? 'active mm-active' : '' }}" href="/amenities">Amenities</a></li>
                            <li><a class="{{ Request::is('propertyType/*') ? 'active mm-active' : '' }}" href="/propertyType">Property Types</a></li>
                            <li><a class="{{ Request::is('voucherClaimStatus/*') ? 'active mm-active' : '' }}" href="/voucherClaimStatus">Voucher Claim Status</a></li>
                            <li><a class="{{ Request::is('userType/*') ? 'active mm-active' : '' }}" href="/userType">User Types</a></li>
                            {{-- <li><a class="{{ Request::is('userType/*') ? 'active mm-active' : '' }}" href="/permission">Permissions</a></li> --}}
                            <li><a class="{{ Request::is('userType/*') ? 'active mm-active' : '' }}" href="/userPermission">User Permissions</a></li>
                            @if(Auth::user()->isSuperAdmin())
                            <li><a class="{{ Request::is('userType/*') ? 'active mm-active' : '' }}" href="/actionHistory">Action History</a></li>
                            <li><a class="{{ Request::is('actionHistory/room/*') ? 'active mm-active' : '' }}" href="/actionHistory/room">Room Action History</a></li>
                            <li><a class="{{ Request::is('actionHistory/transaction/*') ? 'active mm-active' : '' }}" href="/actionHistory/transaction">Transaction Action History</a></li>
                            <li><a class="{{ Request::is('payment-gateway') ? 'active mm-active' : '' }}" href="/payment-gateway">Payment Gateways</a></li>
                            <li><a class="{{ Request::is('preference/currencies/*') ? 'active mm-active' : '' }}" href="/preference/currencies">Currency List</a></li>
                            <li><a class="{{ Request::is('preference/languages/*') ? 'active mm-active' : '' }}" href="/preference/languages">Language Settings</a></li>
                            {{--  <li><a class="{{ Request::is('preferences') ? 'active mm-active' : '' }}" href="/preferences">{{__('messages.preferences')}}</a></li>--}}
                            {{-- <li><a class="{{ Request::is('generalTermsAndConditions/*') ? 'active mm-active' : '' }}" href="/generalTermsAndConditions">Terms and Conditions</a></li> --}}
                            <li><a class="{{ Request::is('general-setting/*') ? 'active mm-active' : '' }}" href="/general-setting">General Settings</a></li>
                            <li><a class="{{ Request::is('email-setting/*') ? 'active mm-active' : '' }}" href="/email-setting">Email Settings</a></li>
                            <li><a class="{{ Request::is('brevo-setting/*') ? 'active mm-active' : '' }}" href="/brevo-setting">Brevo Settings</a></li>
                            <li><a class="{{ Request::is('storage-setting/*') ? 'active mm-active' : '' }}" href="/storage-setting">Storage Settings</a></li>
                            <li><a class="{{ Request::is('footer-setting/*') ? 'active mm-active' : '' }}" href="/footer-setting">Footer Settings</a></li>
                            <li><a class="{{ Request::is('social-login-setting/*') ? 'active mm-active' : '' }}" href="/social-login-setting">Social Login Settings</a></li>
                            @endif
                        </div>
                    </ul>
                </li>
                @endif
                @if (Auth::user()->isSuperAdmin())
                    <li>
                        <a class="ml-2 {{ Request::is('email-templates/*') ? 'active mm-active' : '' }}" href="/email-templates">
                            <i data-feather="mail" class="align-self-center menu-icon icon-dual"></i>
                            <span>Email Templates</span>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>

    </div>
</div>
<!-- end leftbar-tab-menu-->

<!-- Top Bar Start -->
<div class="topbar">
    <!-- Navbar -->
    <nav id="topnav" class="navbar-custom d-flex justify-content-between">
        {{-- <li class="d-flex justify-content-center align-items-center">
            <button class="button-menu-mobile nav-link" onClick="toggleSubMenu(this)">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu align-self-center"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            </button>
        </li> --}}
        <ul class="list-unstyled topbar-nav mb-0 d-flex">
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
