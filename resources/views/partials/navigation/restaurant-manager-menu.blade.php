<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#restaurantManagerMenu">
        <i data-feather="user-check"></i> Restaurant Management
        @if(Auth::guard('admin')->check())
            @php
                $inactiveCount = \Modules\RestaurantManagers\Models\RestaurantManager::where('is_active', false)->count();
            @endphp
            @if($inactiveCount > 0)
                <span class="badge bg-danger ms-2">{{ $inactiveCount }}</span>
            @endif
        @endif
    </a>

    <div id="restaurantManagerMenu"
        class="collapse {{ Request::is('admin/restaurant-managers*') || Request::is('admin/user-restaurant*') ? 'show' : '' }}"
        style="padding-left: 30px;">

        @if($user && $user->hasPermissionTo('restaurant managers list'))
            <a class="nav-link {{ Request::is('admin/restaurant-managers') || Request::is('admin/restaurant-managers/*') ? 'active' : '' }}" 
                href="/admin/restaurant-managers">
                Personnel
            </a>
        @endif

        {{-- @if($user && $user->hasPermissionTo('user restaurant assign'))
            <a class="nav-link {{ Request::is('admin/user-restaurant/create') || Request::is('admin/user-restaurant/*') ? 'active' : '' }}" 
                href="{{ route('admin.user-restaurant.create') }}">
                User Restaurant Assignments
            </a>
        @endif --}}
    </div>
</li>