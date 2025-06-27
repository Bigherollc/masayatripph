@if($user->hasRole('Super Admin') || $user->hasPermissionTo('menu-list'))
    @php
        $isMembershipActive = request()->is('menu/all*') ||
                            request()->is('menu/location/all*');
    @endphp
    <li class="nav-item">
        <a class="nav-link {{ $isMembershipActive ? 'active' : '' }}" data-toggle="collapse" href="#menuplusMenu">
            <i data-feather="list"></i> Menus
        </a>
        <div id="menuplusMenu" class="collapse {{ $isMembershipActive ? 'show' : '' }}" style="padding-left: 30px;">
            <a class="nav-link {{ request()->is('/menu*') ? 'active' : '' }}" href="/menu/all">All Menus</a>
            <a class="nav-link {{ request()->is('menu/location*') ? 'active' : '' }}" href="/menu/location/all">Location</a>
        </div>
    </li>
@endif