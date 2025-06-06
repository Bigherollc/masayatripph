@php
    $user = auth()->user();
    $url = request()->path();
    $hasHotelPermissions = $user && $user->hasAnyPermission([
        'hotel management list',
        'hotel user list',
        'hotel booking list'
    ]);

    $hasTourPermissions = $user && $user->hasPermissionTo('tours list');

    $isAdmin = $user && $user->hasRole(['Super Admin', 'Admin']);
    $showHotelSubCategory = !empty($hotelSubCategory) && $hotelSubCategory && $isAdmin && isset($hotel);

    $isTourNavigationActive = request()->is('admin/tours*') || request()->is('travelPackageSales*') || request()->is('voucherUserReview/tours*');
    
@endphp

<style>
    .sidebar {
        box-sizing: border-box;
        height: 100vh;
        width: 270px;
        padding: 6px;
        background-color: #506ee4;
        position: fixed;
        top: 0;
        align-self: start;
        transition: .3s ease-in-out;
        overflow-x: hidden;
        text-wrap: nowrap overflow-y: scroll;
    }

    .sidebar::-webkit-scrollbar {
        display: none;
        /* Chrome, Safari */
    }

    .sidebar::-webkit-scrollbar-track {
        background: transparent;
        /* Hide track */
    }

    .sidebar .nav-link {
        color: #ffffff;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link:focus {
        background-color: #4462db;
    }

    .content {
        flex: 1;
        padding: 20px;
        background: #f8f9fa;
    }

    .sidebar .sidebar-header {
        padding: 1rem;
        font-size: 1.25rem;
        text-align: center;
    }

    .sidebar .sidebar-header img[alt="logo-small"] {
        width: auto;
        height: 34px;
    }

    .sidebar .nav-item {
        padding: .35em;
        text-decoration: none;
        color: var(--text-clr);
    }

    .sidebar .nav-link.active,
    .sidebar .nav-item.active {
        background-color: #4462db;
    }

    .sidebar .nav-item .nav-link {
        display: flex;
        align-items: center;
        gap: 1.7em;
        justify-content: start;
    }

    .sidebar .nav-item div.collapse[data-parent=".sidebar"] {
        max-height: 500px;
        overflow-y: auto;
    }
</style>
<nav class="sidebar d-flex flex-column">
    <div class="sidebar-header">
        <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm">
    </div>
    <ul class="nav flex-column">
        <li class="nav-item {{ request()->routeIs('dashboard.index') == 1 ? 'active' : '' }}">
            <a class="nav-link" href="/dashboard">
                <i data-feather="monitor"></i> Dashboard
            </a>
        </li>

        
        @if ($hasHotelPermissions)
            <li class="nav-item">
                <a class="nav-link {{ request()->is('hotel*') ? 'active' : '' }}" data-toggle="collapse" href="#hotelMenu">
                    <i data-feather="layers"></i> Hotel Management
                </a>
                <div id="hotelMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">

                    @if ($isAdmin)
                        <a class="nav-link" href="/hotel">Hotel Management</a>

                        @if (empty($hotelSubCategory))
                            <a class="nav-link" href="/hotelUserReview">Hotel User Reviews</a>
                        @endif
                    @else
                        <a class="nav-link {{ request()->is('myHotel') ? 'active' : '' }}" href="/myHotel">Hotel Management</a>
                        <a class="nav-link" href="/hotel/ratePlan">Rate Plans</a>
                        <a class="nav-link" href="/hotel/roomType/">Room Types</a>
                        <a class="nav-link" href="/hotel/room/">Room Rates</a>
                        <a class="nav-link" href="/hotel/discount/">Discount Rate Plans</a>
                        <a class="nav-link" href="/hotelUserReview">User Reviews</a>
                        <a class="nav-link" href="/hotel/bookings/">Bookings</a>
                    @endif

                    @if ($showHotelSubCategory)
                        <a class="nav-link" href="/myHotel">Hotel Management</a>
                        <a class="nav-link" href="/hotel/ratePlan">Rate Plans</a>
                        <a class="nav-link" href="/hotel/roomType/">Room Types</a>
                        <a class="nav-link" href="/hotel/room/">Room Rates</a>
                        <a class="nav-link" href="/hotel/discount/">Discount Rate Plans</a>
                        <a class="nav-link" href="/hotelUserReview">User Reviews</a>
                        <a class="nav-link" href="/hotel/bookings/">Bookings</a>
                        <a class="nav-link" href="/hotel/contract/">Contract</a>
                    @else
                        <a class="nav-link" href="/hotel/bookings">Bookings</a>
                    @endif

                </div>
            </li>
        @endif

        @if($hasTourPermissions)
            <li class="nav-item">
                <a class="nav-link {{ $isTourNavigationActive ? 'active' : '' }}" data-toggle="collapse" href="#toursMenu">
                    <i data-feather="map"></i> Tour
                </a>
                <div id="toursMenu" data-parent=".sidebar" class="collapse {{ $isTourNavigationActive ? 'show' : '' }}" style="padding-left: 30px;">
                    
                    @include('partials.navigation.tours.all-menu')
                    
                    @include('partials.navigation.tours.domestic-menu')
                    
                    @include('partials.navigation.tours.international-menu')
                    
                    @include('partials.navigation.tours.customized-menu')
                    
                    @include('partials.navigation.tours.voucher-sales-menu')

                    @include('partials.navigation.tours.voucher-reviews-menu')
                    
                </div>
            </li>
        @endif

        @include('partials.navigation.eatigo-menu')
      
        @include('partials.navigation.transportation-menu')

        @include('partials.navigation.visa-menu')
        
        @include('partials.navigation.coupon-management-menu')
        
        @include('partials.navigation.transaction-menu')
        
        @include('partials.navigation.staff-management-menu')

        @include('partials.navigation.membership-menu')

        @include('partials.navigation.masayapoints-menu')

        @include('partials.navigation.settings-menu')
    </ul>
</nav>