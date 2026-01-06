@if (
    $user &&
        $user->hasAnyPermission([
            'hotel transactions list',
            'tour transactions list',
            'dining transactions list',
            'transportation transactions list',
            'visa transactions list',
        ]))

    @php
        $isTransactionsNavigationActive =
            request()->is('transaction/room*') ||
            request()->is('transaction/travelPackage*') ||
            request()->is('transaction/transportation*') ||
            request()->is('diningTransactionDetail*') ||
            request()->is('visaTransactionDetail*');
    @endphp
    <li class="nav-item">
        <a class="nav-link {{ $isTransactionsNavigationActive ? 'active' : '' }}" data-toggle="collapse"
            href="#transactionsMenu">
            <i data-feather="activity"></i> Transactions
        </a>

        <div id="transactionsMenu" class="collapse {{ $isTransactionsNavigationActive ? 'show' : '' }}"
            style="padding-left: 30px;">

            @if ($user && $user->hasPermissionTo('hotel transactions list'))
                <a class="nav-link {{ request()->is('transaction/room*') ? 'active' : '' }}" href="/transaction/room">
                    Hotel
                </a>
            @endif

            @if ($user && $user->hasPermissionTo('tour transactions list'))
                <a class="nav-link {{ request()->is('transaction/travelPackage*') ? 'active' : '' }}"
                    href="/transaction/travelPackage">
                    Tour
                </a>
            @endif

            @if ($user && $user->hasPermissionTo('dining transactions list'))
                <a class="nav-link {{ request()->is('diningTransactionDetail*') ? 'active' : '' }}"
                    href="{{ route('diningTransactionDetail.index') }}">
                    Dining
                </a>
            @endif

            @if ($user && $user->hasPermissionTo('transportation transactions list'))
                <a class="nav-link {{ request()->is('transaction/transportation*') ? 'active' : '' }}"
                    href="/transaction/transportation">
                    Transportation
                </a>
            @endif

            @if ($user && $user->hasPermissionTo('visa transactions list'))
                <a class="nav-link {{ request()->is('visaTransactionDetail*') ? 'active' : '' }}"
                    href="/visaTransactionDetail">
                    Visa
                </a>
            @endif
        </div>
    </li>
@endif
