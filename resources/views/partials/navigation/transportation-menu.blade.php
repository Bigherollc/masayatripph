@if (
    $user &&
        $user->hasAnyPermission([
            'transportation category list',
            'transportation voucher list',
            'transportation voucher user reviews list',
        ]))
    @php
        $isTransportationMenuActive =
            request()->is('transportationCategory*') ||
            request()->is('transportation*') ||
            request()->is('voucherUserReview*') ||
            request()->is('transportVehicle*');
    @endphp
    <li class="nav-item">
        <a class="nav-link {{ $isTransportationMenuActive ? 'active' : '' }}" data-toggle="collapse"
            href="#transportationMenu">
            <i data-feather="truck"></i> Transportation
        </a>

        <div id="transportationMenu" class="collapse {{ $isTransportationMenuActive ? 'show' : '' }}"
            style="padding-left: 30px;">

            @if ($user && $user->hasPermissionTo('transportation category list'))
                <a class="nav-link {{ request()->is('transportVehicle*') ? 'active' : '' }}" href="/transportVehicle">
                    All Transportation
                </a>
            @endif

            @if ($user && $user->hasPermissionTo('transportation voucher list'))
                <a class="nav-link {{ request()->is('transportVehicle/create') ? 'active' : '' }}"
                    href="/transportVehicle/create">
                    Add Transportation
                </a>
            @endif

            @if ($user && $user->hasPermissionTo('transportation voucher user reviews list'))
                <a class="nav-link {{ request()->is('transportVehicle/bookings') ? 'active' : '' }}"
                    href="/transportVehicle/bookings">
                    Bookings
                </a>
            @endif
        </div>
    </li>
@endif
