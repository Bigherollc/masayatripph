<?php if($user && $user->hasAnyPermission([
    'hotel transactions list',
    'tour transactions list',
    'dining transactions list',
    'transportation transactions list',
    'visa transactions list'
])): ?>

<?php
    $isTransactionsNavigationActive = request()->is('transaction/room*') ||
        request()->is('transaction/travelPackage*') ||
        request()->is('transaction/transportation*') ||
        request()->is('diningTransactionDetail*') ||
        request()->is('visaTransactionDetail*');
?>
<li class="nav-item">
    <a class="nav-link <?php echo e($isTransactionsNavigationActive ? 'active' : ''); ?>" data-toggle="collapse" href="#transactionsMenu">
        <i data-feather="activity"></i> Transactions
    </a>

    <div id="transactionsMenu" class="collapse <?php echo e($isTransactionsNavigationActive ? 'show' : ''); ?>" style="padding-left: 30px;">

        <?php if($user && $user->hasPermissionTo('hotel transactions list')): ?>
        <a class="nav-link <?php echo e(request()->is('transaction/room*') ? 'active' : ''); ?>" href="/transaction/room">
            Hotel
        </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('tour transactions list')): ?>
        <a class="nav-link <?php echo e(request()->is('transaction/travelPackage*') ? 'active' : ''); ?>"
            href="/transaction/travelPackage">
            Tour
        </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('dining transactions list')): ?>
        <a class="nav-link <?php echo e(request()->is('diningTransactionDetail*') ? 'active' : ''); ?>"
            href="<?php echo e(route('diningTransactionDetail.index')); ?>">
            Dining
        </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('transportation transactions list')): ?>
        <a class="nav-link <?php echo e(request()->is('transaction/transportation*') ? 'active' : ''); ?>"
            href="/transaction/transportation">
            Transportation
        </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('visa transactions list')): ?>
        <a class="nav-link <?php echo e(request()->is('visaTransactionDetail*') ? 'active' : ''); ?>"
            href="/visaTransactionDetail">
            Visa
        </a>
        <?php endif; ?>
    </div>
</li>
<?php endif; ?>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/transaction-menu.blade.php ENDPATH**/ ?>