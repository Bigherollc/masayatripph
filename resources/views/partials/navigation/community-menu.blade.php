@if($user && $user->hasAnyPermission(['coupons list', 'coupon categories list']))

<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#couponMenu">
        <i data-feather="tag"></i> Community
    </a>

    <div id="couponMenu"
        class="collapse {{ request()->is('admin/community*') || request()->is('community-category*') ? 'show' : '' }}"
        style="padding-left: 30px;">
        @if($user && $user->hasPermissionTo('coupons list'))
        <a class="nav-link {{ request()->is('community*') ? 'active' : '' }}" href="/admin/community">
            Blogs
        </a>
        @endif

        @if($user && $user->hasPermissionTo('coupon categories list'))
        <a class="nav-link {{ request()->is('admin/community-category*') ? 'active' : '' }}" href="/admin/community-category">
            Categories
        </a>
        @endif
        @if($user && $user->hasPermissionTo('coupon categories list'))
        <a class="nav-link {{ request()->is('admin/community-point-summary*') ? 'active' : '' }}" href="/admin/community-point-summary">
            points summary
        </a>
        @endif
    </div>
</li>
@endif
