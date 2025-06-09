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
        <div id="hotelMenu" class="collapse {{ request()->is('hotel*') || request()->is('hotelUserReview*') ? 'show' : '' }}" style="padding-left: 30px;">

            @if ($isAdmin)
                <a class="nav-link" href="/hotel">Hotel Management</a>

                @if (empty($hotelSubCategory))
                    <a class="nav-link" href="/hotelUserReview">Hotel User Reviews</a>
                @endif
            @else
                <a class="nav-link {{ request()->is('hotel') ? 'active' : '' }}" href="/hotel">Hotel Management</a>
                
                @if(request()->is('hotel/*'))
                    <a class="nav-link {{ request()->is('hotel/ratePlan/*') ? 'active' : '' }}" href="/hotel/ratePlan/{{request()->route('hotelId')}}">Rate Plans</a>
                    <a class="nav-link {{ request()->is('hotel/roomType/*') ? 'active' : '' }}" href="/hotel/roomType/{{request()->route('hotelId')}}">Room Types</a>
                    <a class="nav-link {{ request()->is('hotel/room/*') ? 'active' : '' }}" href="/hotel/room/{{request()->route('hotelId')}}">Room Rates</a>
                    <a class="nav-link {{ request()->is('hotel/discount/*') ? 'active' : '' }}" href="/hotel/discount/{{request()->route('hotelId')}}">Discount Rate Plans</a>
                    <a class="nav-link {{ request()->is('hotelUserReview*') ? 'active' : '' }}" href="/hotelUserReview">User Reviews</a>
                    <a class="nav-link {{ request()->is('hotel/bookings/*') ? 'active' : '' }}" href="/hotel/bookings/{{request()->route('hotelId')}}">Bookings</a>
                @endif
                
            @endif            

        </div>
    </li>
@endif