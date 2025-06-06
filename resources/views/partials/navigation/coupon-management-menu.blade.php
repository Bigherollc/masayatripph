@if(auth()->user()->hasAnyPermission(['coupons list', 'coupon categories list']))

<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#couponMenu">
        <i data-feather="tag"></i> Coupon Management        
    </a>

    <div id="couponMenu" data-parent=".sidebar"
        class="collapse {{ request()->is('coupons*') || request()->is('coupon/category*') ? 'show' : '' }}"
        style="padding-left: 30px;">
        @can('coupons list')
        <a class="nav-link {{ request()->is('coupons*') ? 'active' : '' }}" href="/coupons">
            Coupons
        </a>
        @endcan

        @can('coupon categories list')
        <a class="nav-link {{ request()->is('coupon/category*') ? 'active' : '' }}" href="/coupon/category">
            Coupon Category
        </a>
        @endcan
    </div>
</li>
@endif