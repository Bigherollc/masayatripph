<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#restaurantManagerMenu">
        <i data-feather="user-check"></i> Management
    </a>

    <div id="restaurantManagerMenu"
        class="collapse {{ Request::is('partner/restaurant/personnel') || Request::is('partner/restaurant/staff') ? 'show' : '' }}"
        style="padding-left: 30px;">

        @if($partnerUser && $partnerUser->hasRole('Restaurant Manager'))
            <a class="nav-link {{ Request::is('partner/restaurant/personnel') ? 'active' : '' }}" 
                href="{{ route('partner.restaurant.personnel.index') }}">
                Personnel
            </a>
        @endif
    </div>
</li>