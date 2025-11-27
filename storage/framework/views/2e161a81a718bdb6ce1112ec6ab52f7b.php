<?php if($user->hasRole('Super Admin') || $user->hasPermissionTo('masaya points settings list')): ?>
    <?php
        $isMasayaActive = request()->is('mailtemplates/mailables*') ||
                          request()->is('mailtemplates/templates*');
    ?>
    
<?php endif; ?>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/mailtemplates-menu.blade.php ENDPATH**/ ?>