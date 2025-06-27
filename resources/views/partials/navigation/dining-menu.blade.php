<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#diningMenu">
        <i data-feather="gift"></i> Dining
    </a>

    <div id="diningMenu"
        class="collapse {{ Request::is('admin/dining*') || Request::is('dining/myRestaurant*') ? 'show' : '' }}"
        style="padding-left: 30px;">

        @if($user->hasPermissionTo('restaurant list'))
            <a class="nav-link {{ Request::is('admin/dining/restaurant*') ? 'active' : '' }}"
                href="{{ route('admin.dining.restaurant.index') }}">
                Restaurant
            </a>
        @endif

        @if($user->hasPermissionTo('dining voucher list'))
            <a class="nav-link {{ Request::is('admin/dining/vouchers*') ? 'active' : '' }}"
                href="{{ route('admin.dining.vouchers.index') }}">
                Vouchers
            </a>
        @endif

        @if($user->hasPermissionTo('dining voucher list'))
            <a class="nav-link {{ Request::is('admin/partner*') ? 'active' : '' }}"
                href="{{ route('partner.index') }}">
                Partner
            </a>
        @endif
    </div>
</li>
