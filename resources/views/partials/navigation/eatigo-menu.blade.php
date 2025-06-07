<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#diningMenu">
        <i data-feather="gift"></i> Eatigo
    </a>

    <div id="diningMenu"
        class="collapse {{ Request::is('admin/dining*') || Request::is('dining/myRestaurant*') ? 'show' : '' }}"
        style="padding-left: 30px;">

        @can('restaurant list')
            <a class="nav-link {{ Request::is('admin/dining/restaurant*') ? 'active' : '' }}"
                href="{{ route('admin.dining.restaurant.index') }}">
                Restaurant
            </a>
        @endcan

        @can('dining voucher list')
            <a class="nav-link {{ Request::is('admin/dining/vouchers*') ? 'active' : '' }}"
                href="{{ route('admin.dining.vouchers.index') }}">
                Vouchers
            </a>
        @endcan
    </div>
</li>