

<a class="nav-link" data-toggle="collapse" href="#tourVoucherSales">Tour Voucher Sales</a>
<div id="tourVoucherSales" data-parent="#toursMenu" class="collapse {{ request()->is('travelPackageSales*') ? 'show' : '' }}" style="padding-left: 30px;">
    <a class="nav-link {{ request()->is('travelPackageSales/upcoming') ? 'active' : '' }}" href="/travelPackageSales/upcoming">Upcoming</a>    
    <a class="nav-link {{ request()->is('travelPackageSales/completed') ? 'active' : '' }}" href="/travelPackageSales/completed">Completed</a>
    <a class="nav-link {{ request()->is('travelPackageSales/cancelled') ? 'active' : '' }}" href="/travelPackageSales/cancelled">Cancelled</a>
</div>