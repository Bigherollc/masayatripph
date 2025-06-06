@php
    
    $hasHotelPermissions = $user && $user->hasAnyPermission([
        'hotel management list',
        'hotel user list',
        'hotel booking list'
    ]);

    

    $isAdmin = $user && $user->hasRole(['Super Admin', 'Admin']);
    $showHotelSubCategory = !empty($hotelSubCategory) && $hotelSubCategory && $isAdmin && isset($hotel);
    
@endphp
@if ($hasHotelPermissions)
    <li class="nav-item">
        <a class="nav-link {{ request()->is('hotel*') ? 'active' : '' }}" data-toggle="collapse" href="#hotelMenu">
            <i data-feather="layers"></i> Hotel Management
        </a>
        <div id="hotelMenu" class="collapse {{ request()->is('hotel*') ? 'show' : '' }}" style="padding-left: 30px;">

            @if ($isAdmin)
                <a class="nav-link" href="/hotel">Hotel Management</a>

                @if (empty($hotelSubCategory))
                    <a class="nav-link" href="/hotelUserReview">Hotel User Reviews</a>
                @endif
            @else
                <a class="nav-link {{ request()->is('myHotel') ? 'active' : '' }}" href="/myHotel">Hotel Management</a>
                <a class="nav-link {{ request()->is('hotel/ratePlan') ? 'active' : '' }}" href="/hotel/ratePlan">Rate Plans</a>
                <a class="nav-link {{ request()->is('hotel/roomType') ? 'active' : '' }}" href="/hotel/roomType/">Room Types</a>
                <a class="nav-link {{ request()->is('hotel/room') ? 'active' : '' }}" href="/hotel/room/">Room Rates</a>
                <a class="nav-link {{ request()->is('hotel/discount') ? 'active' : '' }}" href="/hotel/discount/">Discount Rate Plans</a>
                <a class="nav-link {{ request()->is('hotelUserReview') ? 'active' : '' }}" href="/hotelUserReview">User Reviews</a>
                <a class="nav-link {{ request()->is('hotel/bookings') ? 'active' : '' }}" href="/hotel/bookings/">Bookings</a>
            @endif

            @if ($showHotelSubCategory)
                <a class="nav-link {{ request()->is('myHotel') ? 'active' : '' }}" href="/myHotel">Hotel Management</a>
                <a class="nav-link {{ request()->is('hotel/ratePlan') ? 'active' : '' }}" href="/hotel/ratePlan">Rate Plans</a>
                <a class="nav-link {{ request()->is('hotel/roomType') ? 'active' : '' }}" href="/hotel/roomType/">Room Types</a>
                <a class="nav-link {{ request()->is('hotel/room') ? 'active' : '' }}" href="/hotel/room/">Room Rates</a>
                <a class="nav-link {{ request()->is('hotel/discount') ? 'active' : '' }}" href="/hotel/discount/">Discount Rate Plans</a>
                <a class="nav-link {{ request()->is('hotelUserReview') ? 'active' : '' }}" href="/hotelUserReview">User Reviews</a>
                <a class="nav-link {{ request()->is('hotel/bookings') ? 'active' : '' }}" href="/hotel/bookings/">Bookings</a>
                <a class="nav-link {{ request()->is('myHotel') ? 'active' : '' }}" href="/hotel/contract/">Contract</a>
            @else
                <a class="nav-link {{ request()->is('hotel/bookings') ? 'active' : '' }}" href="/hotel/bookings/">Bookings</a>
            @endif

        </div>
    </li>
@endif