@php
    $hasHotelPermissions = $user && $user->hasAnyPermission([
        'hotel management list',
        'hotel user list',
        'hotel booking list'
    ]);
    $isAdmin = $user && $user->hasRole(['Super Admin', 'Admin']);
    $showHotelSubCategory = !empty($hotelSubCategory) && $hotelSubCategory && $isAdmin && isset($hotel);
@endphp
@if ($hasHotelPermissions)
    <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#restaurantManager">
            <i data-feather="layers"></i> Restaurant Manager
        </a>
        <div id="restaurantManager" class="collapse" style="padding-left: 30px;">

            <a class="nav-link" href="/admin/restaurant-manager">Restaurant Manager</a>
        </div>
    </li>
@endif
