
<?php
    $user = auth()->guard('admin')->user();
    $webUser = auth()->guard('web')->user();
    $partnerUser = auth()->guard('partner')->user();
    // $url = request()->path();
?>
<style>
    .sidebar {
        box-sizing: border-box;
        height: 100vh;
        width: 270px;
        padding: 6px 6px 60px 6px;
        background-color: #506ee4;
        position: fixed;
        top: 0;
        align-self: start;
        transition: .3s ease-in-out;
        overflow-x: hidden;
        text-wrap: nowrap overflow-y: scroll;
    }
    .sidebar .nav-link {
        color: #ffffff;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link:focus {
        background-color: #4462db;
    }

    .content {
        flex: 1;
        padding: 20px;
        background: #f8f9fa;
    }

    .sidebar .sidebar-header {
        padding: 1rem;
        font-size: 1.25rem;
        text-align: center;
    }

    .sidebar .sidebar-header img[alt="logo-small"] {
        width: auto;
        height: 34px;
    }

    .sidebar .nav-item {
        padding: .35em;
        text-decoration: none;
        color: var(--text-clr);
    }

    .sidebar .nav-link.active,
    .sidebar .nav-item.active {
        background-color: #4462db;
    }

    .sidebar .nav-item .nav-link {
        display: flex;
        align-items: center;
        gap: 1.7em;
        justify-content: start;
    }

    .sidebar .nav-item div.collapse[data-parent=".sidebar"] {
        /* max-height: 500px;
        overflow-y: auto; */
    }

    @media (max-width: 1024px) {
        .sidebar {
            display: none !important; /* Hide sidebar on small screens */
        }
    }
</style>
<nav class="sidebar d-flex flex-column">
    <div class="sidebar-header">
        <img src="<?php echo e(asset('images/masaya-favicon.png')); ?>" alt="logo-small" class="logo-sm">
    </div>
    <ul class="nav flex-column">
        <?php if(!$partnerUser): ?>
            <li class="nav-item <?php echo e(request()->routeIs('dashboard.index') == 1 ? 'active' : ''); ?>">
                <a class="nav-link" href="/dashboard">
                    <i data-feather="monitor"></i> Dashboard
                </a>
            </li>
        <?php endif; ?>

        <?php if($partnerUser && ($partnerUser->hasRole('Restaurant Manager') || $partnerUser->hasRole('Restaurant Staff'))): ?>
            
            <?php echo $__env->make('partials.navigation.partner.dining-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.partner.restaurant-manager-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php else: ?>
            
            <?php echo $__env->make('partials.navigation.community-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.contact-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.dining-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.hotel-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.tours.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.restaurant-manager-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.transportation-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.visa-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.coupon-management-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.transaction-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.staff-management-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.membership-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.masayapoints-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.mailtemplates-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.navigation.settings-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>
    </ul>
</nav>

<?php echo $__env->make('partials.navigation.topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if($partnerUser && ($partnerUser->hasRole('Restaurant Manager') || $partnerUser->hasRole('Restaurant Staff'))): ?>
    <?php echo $__env->make('partials.navigation.partner.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/nav.blade.php ENDPATH**/ ?>