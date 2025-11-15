@if($user && $user->hasAnyPermission(['coupons list', 'coupon categories list']))

<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#couponMenu">
        <i data-feather="tag"></i> Coupon Management
    </a>

    <div id="couponMenu"
        class="collapse {{ request()->is('coupons*') || request()->is('coupon/category*')  || request()->is('coupon-redemption') ? 'show' : '' }}"
        style="padding-left: 30px;">
        @if($user && $user->hasPermissionTo('coupons list'))
        <a class="nav-link {{ request()->is('coupons*') ? 'active' : '' }}" href="/coupons">
            Coupons
        </a>
        @endif

        @if($user && $user->hasPermissionTo('coupon categories list'))
        <a class="nav-link {{ request()->is('coupon/category*') ? 'active' : '' }}" href="/coupon/category">
            Coupon Category
        </a>
        @endif

        @if($user && $user->hasPermissionTo('coupons list'))
            <a class="nav-link {{ request()->is('coupon-redemption') ? 'active' : '' }}" href="/coupon-redemption">
                Redemption History
            </a>
        @endif

    </div>
</li>
@endif
