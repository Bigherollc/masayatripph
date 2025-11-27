<?php if($user && $user->hasAnyPermission([
    'general setting create',
    'general setting read',
    'general setting update',
    'general setting delete',
])): ?>
    <?php
        $isGeneralSettingsActive = request()->is('amenities*') ||
            request()->is('actionHistory*') ||
            request()->is('banners*') ||
            request()->is('brevo-setting*') ||
            request()->is('email-setting*') ||
            request()->is('email-templates*') ||
            request()->is('facilities*') ||
            request()->is('footer-setting*') ||
            request()->is('general-setting*') ||
            request()->is('merchantType*') ||
            request()->is('merchant*') ||
            request()->is('payment-gateway') ||
            request()->is('preference/currencies*') ||
            request()->is('preference/languages*') ||
            request()->is('propertyType*') ||
            request()->is('social-login-setting*') ||
            request()->is('storage-settings*') ||
            request()->is('userPermission*') ||
            request()->is('userType*') ||
            request()->is('voucherClaimStatus*');
    ?>

    <li class="nav-item">
        <a class="nav-link <?php echo e($isGeneralSettingsActive ? 'active' : ''); ?>" data-toggle="collapse" href="#settingsMenu">
            <i data-feather="settings"></i> General Settings
        </a>
        <div id="settingsMenu" class="collapse <?php echo e($isGeneralSettingsActive ? 'show' : ''); ?>" style="padding-left: 30px;">
            <a class="nav-link <?php echo e(request()->is('actionHistory') ? 'active' : ''); ?>" href="/actionHistory">Action History</a>
            <a class="nav-link <?php echo e(request()->is('amenities*') ? 'active' : ''); ?>" href="/amenities">Amenities</a>
            <a class="nav-link <?php echo e(request()->is('banners*') ? 'active' : ''); ?>" href="/banners">Banners</a>
            <a class="nav-link <?php echo e(request()->is('brevo-setting*') ? 'active' : ''); ?>" href="/brevo-setting">Brevo Settings</a>
            <a class="nav-link <?php echo e(request()->is('preference/currencies*') ? 'active' : ''); ?>" href="/preference/currencies">Currency List</a>
            <a class="nav-link <?php echo e(request()->is('email-setting*') ? 'active' : ''); ?>" href="/email-setting">Email Settings</a>
            <a class="nav-link <?php echo e(request()->is('email-templates*') ? 'active' : ''); ?>" href="/email-templates">Email Templates</a>
            <a class="nav-link <?php echo e(request()->is('facilities*') ? 'active' : ''); ?>" href="/facilities">Facilities</a>
            <a class="nav-link <?php echo e(request()->is('footer-setting*') ? 'active' : ''); ?>" href="/footer-setting">Footer Settings</a>
            <a class="nav-link <?php echo e(request()->is('general-setting*') ? 'active' : ''); ?>" href="/general-setting">General Settings</a>
            <a class="nav-link <?php echo e(request()->is('preference/languages*') ? 'active' : ''); ?>" href="/preference/languages">Language Settings</a>
            <a class="nav-link <?php echo e(Request::is('merchant/*') ? 'active mm-active' : ''); ?>" href="/merchant">Merchants</a>
            <a class="nav-link <?php echo e(Request::is('merchantType/*') ? 'active mm-active' : ''); ?>" href="/merchantType">Merchant Types</a>
            <a class="nav-link <?php echo e(request()->is('payment-gateway') ? 'active' : ''); ?>" href="/payment-gateway">Payment Gateways</a>
            <a class="nav-link <?php echo e(request()->is('propertyType*') ? 'active' : ''); ?>" href="/propertyType">Property Types</a>
            <a class="nav-link <?php echo e(request()->is('actionHistory/room*') ? 'active' : ''); ?>" href="/actionHistory/room">Room Action History</a>
            <a class="nav-link <?php echo e(request()->is('social-login-setting*') ? 'active' : ''); ?>" href="/social-login-setting">Social Login Settings</a>
            <a class="nav-link <?php echo e(request()->is('storage-settings*') ? 'active' : ''); ?>" href="/storage-settings">Storage Settings</a>
            <a class="nav-link <?php echo e(request()->is('actionHistory/transaction*') ? 'active' : ''); ?>" href="/actionHistory/transaction">Transaction Action History</a>
            <a class="nav-link <?php echo e(request()->is('userPermission*') ? 'active' : ''); ?>" href="/userPermission">User Permissions</a>
            <a class="nav-link <?php echo e(request()->is('userType*') ? 'active' : ''); ?>" href="/userType">User Types</a>
            <a class="nav-link <?php echo e(request()->is('voucherClaimStatus*') ? 'active' : ''); ?>" href="/voucherClaimStatus">Voucher Claim Status</a>
        </div>
    </li>
<?php endif; ?>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/settings-menu.blade.php ENDPATH**/ ?>