<div id="masaya-points" class="main-icon-menu-pane {{ Request::is('admin/masaya-points/*')  ? 'active mm-active' : '' }}">
    <div class="title-box">
        <h6 class="menu-title">Masaya Points</h6>
    </div>
    <ul class="nav">
        <li class="nav-item"><a class="nav-link {{ Request::is('admin/masaya-points/orders') || Request::is('admin/masaya-points/orders/*') ? 'active mm-active' : '' }}" href="/admin/masaya-points/orders">Orders</a></li>
        <li class="nav-item"><a class="nav-link {{ Request::is('admin/masaya-points/transactions') || Request::is('admin/masaya-points/transactions/*') ? 'active mm-active' : '' }}" href="/admin/masaya-points/transactions">Transactions</a></li>
        <li class="nav-item"><a class="nav-link {{ Request::is('admin/masaya-points/prices') || Request::is('admin/masaya-points/prices/*') ? 'active mm-active' : '' }}" href="/admin/masaya-points/prices">Prices</a></li>
        <li class="nav-item"><a class="nav-link {{ Request::is('admin/masaya-points/settings') || Request::is('admin/masaya-points/settings/*') ? 'active mm-active' : '' }}" href="/admin/masaya-points/settings">Settings</a></li>
    </ul>
</div><!-- end Dining -->