@if (auth()->guard('admin')->user()->hasRole('Super Admin') || auth()->guard('admin')->user()->hasPermissionTo('masaya points settings list'))
    @php
        $isMasayaActive = request()->is('admin/masaya-points/orders*') ||
                          request()->is('admin/masaya-points/transactions*') ||
                          request()->is('admin/masaya-points/prices*') ||
                          request()->is('admin/masaya-points/settings*');
    @endphp
    <li class="nav-item">
        <a class="nav-link {{ $isMasayaActive ? 'active' : '' }}" data-toggle="collapse" href="#masayaMenu">
            <i data-feather="credit-card"></i> Masaya Points
        </a>
        <div id="masayaMenu" class="collapse {{ $isMasayaActive ? 'show' : '' }}" style="padding-left: 30px;">
            <a class="nav-link {{ request()->is('admin/masaya-points/orders*') ? 'active' : '' }}" href="/admin/masaya-points/orders">Orders</a>
            <a class="nav-link {{ request()->is('admin/masaya-points/transactions*') ? 'active' : '' }}" href="/admin/masaya-points/transactions">Transactions</a>
            <a class="nav-link {{ request()->is('admin/masaya-points/prices*') ? 'active' : '' }}" href="/admin/masaya-points/prices">Prices</a>
            <a class="nav-link {{ request()->is('admin/masaya-points/settings*') ? 'active' : '' }}" href="/admin/masaya-points/settings">Marketing & Settings</a>
        </div>
    </li>
@endif
