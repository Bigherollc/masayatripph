@if($user && $user->hasAnyPermission([
    'transportation category list',
    'transportation voucher list',
    'transportation voucher user reviews list'
]))
@php
    $isTransportationMenuActive = request()->is('transportationCategory*') ||
        request()->is('transportation*') ||
        request()->is('voucherUserReview*');   
@endphp
<li class="nav-item">
    <a class="nav-link {{ $isTransportationMenuActive ? 'active' : '' }}" data-toggle="collapse" href="#transportationMenu">
        <i data-feather="truck"></i> Transportation
    </a>

    <div id="transportationMenu" class="collapse {{ $isTransportationMenuActive ? 'show' : '' }}" style="padding-left: 30px;">

        @if($user && $user->hasPermissionTo('transportation category list'))
            <a class="nav-link {{ request()->is('transportationCategory*') ? 'active' : '' }}" href="/transportationCategory">
                Transportation Category
            </a>
        @endif

        @if($user && $user->hasPermissionTo('transportation voucher list'))
            <a class="nav-link {{ request()->is('transportation') || request()->is('transportation/*') ? 'active' : '' }}" href="/transportation">
                Vouchers
            </a>
        @endif

        @if($user && $user->hasPermissionTo('transportation voucher user reviews list'))
            <a class="nav-link {{ request()->is('voucherUserReview/transportation') ? 'active' : '' }}" href="/voucherUserReview/transportation">
                Voucher User Reviews
            </a>
        @endif    
    </div>
</li>
@endif