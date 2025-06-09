@php
    $hasTourPermissions = $user && $user->hasPermissionTo('tours list');
    $isTourNavigationActive = request()->is('admin/tours*') || 
                request()->is('admin/tours/*') ||
                request()->is('travelPackageSales*') || 
                request()->is('voucherUserReview/tours*');
@endphp
@if(auth()->guard('admin')->user()->hasAnyPermission(['tours list']))
    <li class="nav-item">
        <a class="nav-link {{ $isTourNavigationActive ? 'active' : '' }}" data-toggle="collapse" href="#toursMenu">
            <i data-feather="map"></i> Tour
        </a>
        <div id="toursMenu" class="collapse {{ $isTourNavigationActive ? 'show' : '' }}" style="padding-left: 30px;">
            
            @include('partials.navigation.tours.all-menu')
            
            @include('partials.navigation.tours.domestic-menu')
            
            @include('partials.navigation.tours.international-menu')
            
            @include('partials.navigation.tours.customized-menu')
            
            @include('partials.navigation.tours.voucher-sales-menu')

            @include('partials.navigation.tours.voucher-reviews-menu')
            
        </div>
    </li>
@endif