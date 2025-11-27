<?php if($user && $user->hasAnyPermission([
    'visa type list',
    'application type list',
    'faq list',
    'visa voucher list',
    'visa voucher user reviews list'
])): ?>
<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#visaMenu">
        <i data-feather="globe"></i> Visa
    </a>

    <div id="visaMenu"
        class="collapse <?php echo e(request()->is('visaType*') || request()->is('visaApplicantType*') || request()->is('visaFAQ*') || request()->is('visa*') || request()->is('voucherUserReview/visa') ? 'show' : ''); ?>"
        style="padding-left: 30px;">

        <?php if($user && $user->hasPermissionTo('visa type list')): ?>
        <a class="nav-link <?php echo e(request()->is('visaType*') ? 'active' : ''); ?>" href="/visaType">
            Visa Type
        </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('application type list')): ?>
        <a class="nav-link <?php echo e(request()->is('visaApplicantType*') ? 'active' : ''); ?>" href="/visaApplicantType">
            Applicant Type
        </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('faq list')): ?>
        <a class="nav-link <?php echo e(request()->is('visaFAQ*') ? 'active' : ''); ?>" href="/visaFAQ">
            FAQ
        </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('visa voucher list')): ?>
        <a class="nav-link <?php echo e(request()->is('visa') || request()->is('visa/*') ? 'active' : ''); ?>" href="/visa">
            Vouchers
        </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('visa voucher user reviews list')): ?>
        <a class="nav-link <?php echo e(request()->is('voucherUserReview/visa') ? 'active' : ''); ?>"
            href="/voucherUserReview/visa">
            Voucher User Reviews
        </a>
        <?php endif; ?>
    </div>
</li>
<?php endif; ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/visa-menu.blade.php ENDPATH**/ ?>