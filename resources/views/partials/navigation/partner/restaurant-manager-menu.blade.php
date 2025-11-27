<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#restaurantManagerMenu">
        <i data-feather="user-check"></i> Management
    </a>

    <div id="restaurantManagerMenu"
        class="collapse {{ Request::is('partner/restaurant/personnel') || Request::is('partner/restaurant/staff') || Request::is('partner/restaurant/qr') ? 'show' : '' }}"
        style="padding-left: 30px;">
        
        <a class="nav-link {{ Request::is('partner/restaurant/personnel') ? 'active' : '' }}" 
            href="{{ route('partner.restaurant.personnel.index') }}">
            Personnel
        </a>

        {{-- Qr Page Link --}}
        <a class="nav-link {{  Request::is('partner/restaurant/qr') ? 'active' : '' }}"
                href="{{  route('partner.restaurant.qr') }}">
                QR Code
        </a>
    </div>
</li>