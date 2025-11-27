<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#diningMenu">
        <i data-feather="gift"></i> Dining
    </a>

    <div id="diningMenu"
        class="collapse <?php echo e(Request::is('partner/restaurant*') || Request::is('partner/vouchers*') || Request::is('partner/dashboard') && (!Request::is('partner/restaurant/qr') || !Request::is('partner/restaurant/personnel')) ? 'show' : ''); ?>"
        style="padding-left: 30px;">

        <a class="nav-link <?php echo e(Request::is('partner/restaurant') || Request::is('partner/dashboard') ? 'active' : ''); ?>"
            href="<?php echo e(route('partner.restaurant.index')); ?>">
            Restaurant
        </a>

        <a class="nav-link <?php echo e(Request::is('partner/vouchers') ? 'active' : ''); ?>"
            href="<?php echo e(route('partner.vouchers.index')); ?>">
            Vouchers
        </a>
    </div>
</li><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/partner/dining-menu.blade.php ENDPATH**/ ?>