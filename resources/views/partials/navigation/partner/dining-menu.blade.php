<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#diningMenu">
        <i data-feather="gift"></i> Dining
    </a>

    <div id="diningMenu"
        class="collapse {{ !Request::is('partner/restaurant/personnel') && (Request::is('partner/restaurant*') || Request::is('partner/vouchers*') || Request::is('partner/dashboard')) ? 'show' : '' }}"
        style="padding-left: 30px;">

        @if(isset($partnerUser) && $partnerUser && ($partnerUser->hasRole('Restaurant Manager') || $partnerUser->hasRole('Restaurant Staff')))
            <a class="nav-link {{ Request::is('partner/restaurant') || Request::is('partner/dashboard') ? 'active' : '' }}"
                href="{{ route('partner.restaurant.index') }}">
                Restaurant
            </a>
        @endif

        @if(isset($partnerUser) && $partnerUser && ($partnerUser->hasRole('Restaurant Manager') || $partnerUser->hasRole('Restaurant Staff')))
            <a class="nav-link {{ Request::is('partner/vouchers') ? 'active' : '' }}"
                href="{{ route('partner.vouchers.index') }}">
                Vouchers
            </a>
        @endif
    </div>
</li>