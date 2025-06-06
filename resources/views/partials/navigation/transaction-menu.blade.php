@if(auth()->user()->hasAnyPermission([
    'hotel transactions list',
    'tour transactions list',
    'dining transactions list',
    'transportation transactions list',
    'visa transactions list'
]))

@php
    $isTransactionsNavigationActive = request()->is('transaction/room*') ||
        request()->is('transaction/travelPackage*') ||
        request()->is('transaction/transportation*') ||
        request()->is('diningTransactionDetail*') ||
        request()->is('visaTransactionDetail*');   
@endphp
<li class="nav-item">
    <a class="nav-link {{ $isTransactionsNavigationActive ? 'active' : '' }}" data-toggle="collapse" href="#transactionsMenu">
        <i data-feather="activity"></i> Transactions        
    </a>

    <div id="transactionsMenu" data-parent=".sidebar" class="collapse {{ $isTransactionsNavigationActive ? 'show' : ''
    }}" style="padding-left: 30px;">

        @can('hotel transactions list')
        <a class="nav-link {{ request()->is('transaction/room*') ? 'active' : '' }}" href="/transaction/room">
            Hotel
        </a>
        @endcan

        @can('tour transactions list')
        <a class="nav-link {{ request()->is('transaction/travelPackage*') ? 'active' : '' }}"
            href="/transaction/travelPackage">
            Tour
        </a>
        @endcan

        @can('dining transactions list')
        <a class="nav-link {{ request()->is('diningTransactionDetail*') ? 'active' : '' }}"
            href="/diningTransactionDetail">
            Dining
        </a>
        @endcan

        @can('transportation transactions list')
        <a class="nav-link {{ request()->is('transaction/transportation*') ? 'active' : '' }}"
            href="/transaction/transportation">
            Transportation
        </a>
        @endcan

        @can('visa transactions list')
        <a class="nav-link {{ request()->is('visaTransactionDetail*') ? 'active' : '' }}"
            href="/visaTransactionDetail">
            Visa
        </a>
        @endcan
    </div>
</li>
@endif