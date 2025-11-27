<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#restaurantManagerMenu">
        <i data-feather="user-check"></i> Management
    </a>

    <div id="restaurantManagerMenu"
        class="collapse <?php echo e(Request::is('partner/restaurant/personnel') || Request::is('partner/restaurant/staff') || Request::is('partner/restaurant/qr') ? 'show' : ''); ?>"
        style="padding-left: 30px;">
        
        <a class="nav-link <?php echo e(Request::is('partner/restaurant/personnel') ? 'active' : ''); ?>" 
            href="<?php echo e(route('partner.restaurant.personnel.index')); ?>">
            Personnel
        </a>

        
        <a class="nav-link <?php echo e(Request::is('partner/restaurant/qr') ? 'active' : ''); ?>"
                href="<?php echo e(route('partner.restaurant.qr')); ?>">
                QR Code
        </a>
    </div>
</li><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/partner/restaurant-manager-menu.blade.php ENDPATH**/ ?>