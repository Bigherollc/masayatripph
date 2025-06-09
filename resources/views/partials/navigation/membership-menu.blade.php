@if(auth()->guard('admin')->user()->hasRole('Super Admin') || auth()->guard('admin')->user()->hasPermissionTo('membership plans list'))
    @php
        $isMembershipActive = request()->is('admin/membership/plan*') ||
                            request()->is('admin/membership/privileges*') ||
                            request()->is('admin/membership/users*') ||
                            request()->is('admin/membership/settings*');
    @endphp
    <li class="nav-item">
        <a class="nav-link {{ $isMembershipActive ? 'active' : '' }}" data-toggle="collapse" href="#membershipMenu">
            <i data-feather="credit-card"></i> Membership
        </a>
        <div id="membershipMenu" class="collapse {{ $isMembershipActive ? 'show' : '' }}" style="padding-left: 30px;">
            <a class="nav-link {{ request()->is('admin/membership/plan*') ? 'active' : '' }}" href="/admin/membership/plan">Membership Plans</a>
            <a class="nav-link {{ request()->is('admin/membership/privileges*') ? 'active' : '' }}" href="/admin/membership/privileges">Membership Privileges</a>
            <a class="nav-link {{ request()->is('admin/membership/users*') ? 'active' : '' }}" href="/admin/membership/users">Membership Users</a>
            <a class="nav-link {{ request()->is('admin/membership/settings*') ? 'active' : '' }}" href="/admin/membership/settings">Membership Settings</a>
        </div>
    </li>
@endif