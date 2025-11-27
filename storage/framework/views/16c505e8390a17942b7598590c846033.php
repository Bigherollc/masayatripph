<?php if($user && $user->hasAnyPermission(['contact list'])): ?>

<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#contact">
        <i data-feather="message-circle"></i> Contact
    </a>

    <div id="contact"
        class="collapse <?php echo e(request()->is('admin/contact*') ? 'show' : ''); ?>"
        style="padding-left: 30px;">
        <?php if($user && $user->hasPermissionTo('contact list')): ?>
        <a class="nav-link <?php echo e(request()->is('contact*') ? 'active' : ''); ?>" href="/admin/contact">
            Contact Enquiries
        </a>
        <?php endif; ?>
    </div>
</li>
<?php endif; ?>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/contact-menu.blade.php ENDPATH**/ ?>