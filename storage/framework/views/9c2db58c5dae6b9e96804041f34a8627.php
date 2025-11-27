<div class="topbar">
    <!-- Navbar -->
    <nav id="topnav" class="navbar-custom d-flex justify-content-between">
        
        <ul class="mb-0 list-unstyled topbar-nav d-flex">
            <li class="hide-phone app-search">
                <form role="search" class="">
                    <input type="text" id="AllCompo" placeholder="Search..." class="form-control">
                    <a class="d-flex justify-content-center align-items-center" href=""><i class="fas fa-search"></i></a>
                </form>
            </li>
        </ul>
        <ul class="float-right mb-0 list-unstyled topbar-nav ">
            <li class="dropdown">
                <a class="nav-link d-flex align-items-center dropdown-toggle waves-effect waves-light nav-user" data-toggle="dropdown" href="#" role="button"
                   aria-haspopup="false" aria-expanded="false">
                    <img src="<?php echo e(asset('images/masaya-favicon.png')); ?>" alt="profile-user" class="rounded-circle" />
                    <span class="ml-2 nav-user-name">
                        <?php if(auth()->guard('partner')->check()): ?>
                            <?php echo e(auth()->guard('partner')->user()->firstName); ?>

                        <?php elseif(auth()->guard('web')->check()): ?>
                            <?php echo e(auth()->guard('web')->user()->firstName); ?>

                        <?php elseif(auth()->guard('admin')->check()): ?>
                            <?php echo e(auth()->guard('admin')->user()->firstName); ?>

                        <?php else: ?>
                            Guest
                        <?php endif; ?>
                        <i class="mdi mdi-chevron-down"></i>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <?php if(auth()->guard('partner')->check()): ?>
                        <a href="/partner/profile" class="dropdown-item" type="submit"><i class="mr-2 dripicons-user text-muted"></i>Profile</a>
                    <?php elseif(auth()->guard('admin')->check() && auth()->guard('admin')->user()->role_name != 'Hotel Manager'): ?>
                        <a href="/admin/employee/profile" class="dropdown-item" type="submit"><i class="mr-2 dripicons-user text-muted"></i>Employee Profile</a>
                    <?php else: ?>
                        <a href="/user/profile" class="dropdown-item" type="submit"><i class="mr-2 dripicons-user text-muted"></i> Profile</a>
                    <?php endif; ?>

                    <?php
                        // Determine the correct logout route based on user type
                        $logoutRoute = 'logout'; // Default admin logout
                        
                        // Check partner guard first for restaurant managers
                        if(auth()->guard('partner')->check()) {
                            $logoutRoute = 'partner.logout';
                        }
                        // Check web guard for other web users
                        elseif(auth()->guard('web')->check()) {
                            $user = auth()->guard('web')->user();
                            if($user->hasRole('Restaurant Manager')) {
                                $logoutRoute = 'partner.logout';
                            }
                        }
                        // Then check admin guard for employees
                        elseif(auth()->guard('admin')->check()) {
                            // Use default logout for admin employees
                        }
                    ?>

                    <form method="POST" action="<?php echo e(route($logoutRoute)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="dropdown-item" type="submit"><i class="mr-2 dripicons-exit text-muted"></i>
                            Logout</button>
                    </form>
                </div>
            </li>

        </ul><!--end topbar-nav-->
    </nav>
    <!-- end navbar-->
</div><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/topbar.blade.php ENDPATH**/ ?>