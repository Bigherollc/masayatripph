@if (auth()->guard('admin')->user()->hasRole('Super Admin'))
    <li>
        <button onclick="toggleSubMenu(this)" class="dropdown-btn">
            <a href="#masaya-points">
                <i data-feather="credit-card" class="align-self-center menu-icon icon-dual"></i>
                <span>Masaya Points</span>
            </a>
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
            </svg>
        </button>
        <ul class="sub-menu">
            <div>
                <li><a class="{{ Request::is('admin/masaya-points/orders') || Request::is('admin/masaya-points/orders/*') ? 'active mm-active' : '' }}" href="/admin/masaya-points/orders">Orders</a></li>
                <li><a class="{{ Request::is('admin/masaya-points/transactions') || Request::is('admin/masaya-points/transactions/*') ? 'active mm-active' : '' }}" href="/admin/masaya-points/transactions">Transactions</a></li>
                <li><a class="{{ Request::is('admin/masaya-points/prices') || Request::is('admin/masaya-points/prices/*') ? 'active mm-active' : '' }}" href="/admin/masaya-points/prices">Prices</a></li>
                <li><a class="{{ Request::is('admin/masaya-points/settings') || Request::is('admin/masaya-points/settings/*') ? 'active mm-active' : '' }}" href="/admin/masaya-points/settings">Marketing & Settings</a></li>
            </div>
        </ul>
    </li>
@endif