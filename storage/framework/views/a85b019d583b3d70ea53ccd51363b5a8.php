

<a class="nav-link" data-toggle="collapse" href="#tourVoucherSales">Tour Voucher Sales</a>
<div id="tourVoucherSales" class="collapse <?php echo e(request()->is('travelPackageSales*') ? 'show' : ''); ?>" style="padding-left: 30px;">
    <a class="nav-link <?php echo e(request()->is('travelPackageSales/upcoming') ? 'active' : ''); ?>" href="/travelPackageSales/upcoming">Upcoming</a>    
    <a class="nav-link <?php echo e(request()->is('travelPackageSales/completed') ? 'active' : ''); ?>" href="/travelPackageSales/completed">Completed</a>
    <a class="nav-link <?php echo e(request()->is('travelPackageSales/cancelled') ? 'active' : ''); ?>" href="/travelPackageSales/cancelled">Cancelled</a>
</div><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/tours/voucher-sales-menu.blade.php ENDPATH**/ ?>