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

            <a class="nav-link {{ request()->is('hotel') || request()->is('hotelUserReview/hotel/*') ? 'active' : '' }}" href="/hotel">Hotel Management</a>                            
            @if((request()->is('hotel/*') || request()->is('hotelUserReview/hotel/*')) && ! request()->is('hotel/bookings'))
                <a class="nav-link {{ request()->is('hotel/ratePlan/*') ? 'active' : '' }}" href="/hotel/ratePlan/{{request()->route('hotelId') ?? request()->route('id')}}">Rate Plans</a>
                <a class="nav-link {{ request()->is('hotel/roomType/*') ? 'active' : '' }}" href="/hotel/roomType/{{request()->route('hotelId') ?? request()->route('id')}}">Room Types</a>
                <a class="nav-link {{ request()->is('hotel/room/*') ? 'active' : '' }}" href="/hotel/room/{{request()->route('hotelId') ?? request()->route('id')}}">Room Rates</a>
                <a class="nav-link {{ request()->is('hotel/discount/*') ? 'active' : '' }}" href="/hotel/discount/{{request()->route('hotelId') ?? request()->route('id')}}">Discount Rate Plans</a>                    
                <a class="nav-link {{ request()->is('hotel/contract/*') ? 'active' : '' }}" href="/hotel/contract/{{request()->route('hotelId') ?? request()->route('id')}}">Contract</a>                    
                <a class="nav-link {{ request()->is('hotelUserReview/hotel/*') ? 'active' : '' }}" href="/hotelUserReview/hotel/{{request()->route('hotelId') ?? request()->route('id')}}">User Reviews</a>
                <a class="nav-link {{ request()->is('hotel/bookings/*') ? 'active' : '' }}" href="/hotel/bookings/{{request()->route('hotelId') ?? request()->route('id')}}">Bookings</a>
            @else
                {{-- <a class="nav-link {{ request()->is('hotelUserReview*') ? 'active' : '' }}" href="/hotelUserReview">User Reviews</a> --}}
                <a class="nav-link {{ request()->is('hotel/bookings*') ? 'active' : '' }}" href="/hotel/bookings">Bookings</a>                
            @endif
        </div>
    </li>
@endif