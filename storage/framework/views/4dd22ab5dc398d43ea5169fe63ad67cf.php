<div class="partner-footer-menu">
    <ul class="nav nav-pills">
        <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('partner/restaurant') || Request::is('partner/dashboard') ? 'active' : ''); ?>"
            href="<?php echo e(route('partner.restaurant.index')); ?>">
                Restaurant
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('partner/vouchers') ? 'active' : ''); ?>"
            href="<?php echo e(route('partner.vouchers.index')); ?>">
                Vouchers
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('partner/restaurant/personnel') ? 'active' : ''); ?>"
            href="<?php echo e(route('partner.restaurant.personnel.index')); ?>">
                Personnel
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('partner/restaurant/qr') ? 'active' : ''); ?>"
            href="<?php echo e(route('partner.restaurant.qr')); ?>">
                QR Code
            </a>
        </li>
    </ul>
</div>

<style>
    @media (max-width: 768px) {
        .partner-footer-menu {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #fff;
            box-shadow: 0 -2px 5px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        .partner-footer-menu ul {
            /* display: flex; */
            justify-content: space-around;
        }
        .partner-footer-menu ul li {
            flex: 1;
            text-align: center;
        }
    }
</style><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/partner/footer.blade.php ENDPATH**/ ?>