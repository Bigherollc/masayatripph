<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#transportationMenu">
        <i data-feather="truck"></i> Transportation
    </a>

    <div id="transportationMenu" data-parent=".sidebar" class="collapse {{ request()->is('transportation*') || request()->is('transportationCategory*') || request()->is('voucherUserReview/transportation') ? 'show' : '' }}" style="padding-left: 30px;">

        @can('transportation category list')
            <a class="nav-link {{ request()->is('transportationCategory*') ? 'active' : '' }}" href="/transportationCategory">
                Transportation Category
            </a>
        @endcan

        @can('transportation voucher list')
            <a class="nav-link {{ request()->is('transportation') || request()->is('transportation/*') ? 'active' : '' }}" href="/transportation">
                Vouchers
            </a>
        @endcan

        @can('transportation voucher user reviews list')
            <a class="nav-link {{ request()->is('voucherUserReview/transportation') ? 'active' : '' }}" href="/voucherUserReview/transportation">
                Voucher User Reviews
            </a>
        @endcan    
    </div>
</li>