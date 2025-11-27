<?php
    $hasHotelPermissions = $user && $user->hasAnyPermission([
        'hotel management list',
        'hotel user list',
        'hotel booking list'
    ]);
    $isAdmin = $user && $user->hasRole(['Super Admin', 'Admin']);
    $showHotelSubCategory = !empty($hotelSubCategory) && $hotelSubCategory && $isAdmin && isset($hotel);    
?>
<?php if($hasHotelPermissions): ?>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->is('hotel*') ? 'active' : ''); ?>" data-toggle="collapse" href="#hotelMenu">
            <i data-feather="layers"></i> Hotel Management
        </a>
        <div id="hotelMenu" class="collapse <?php echo e(request()->is('hotel*') || request()->is('hotelUserReview*') ? 'show' : ''); ?>" style="padding-left: 30px;">

            <a class="nav-link <?php echo e(request()->is('hotel') || request()->is('hotelUserReview/hotel/*') ? 'active' : ''); ?>" href="/hotel">Hotel Management</a>                            
            <?php if((request()->is('hotel/*') || request()->is('hotelUserReview/hotel/*')) && ! request()->is('hotel/bookings')): ?>
                <a class="nav-link <?php echo e(request()->is('hotel/ratePlan/*') ? 'active' : ''); ?>" href="/hotel/ratePlan/<?php echo e(request()->route('hotelId') ?? request()->route('id')); ?>">Rate Plans</a>
                <a class="nav-link <?php echo e(request()->is('hotel/roomType/*') ? 'active' : ''); ?>" href="/hotel/roomType/<?php echo e(request()->route('hotelId') ?? request()->route('id')); ?>">Room Types</a>
                <a class="nav-link <?php echo e(request()->is('hotel/room/*') ? 'active' : ''); ?>" href="/hotel/room/<?php echo e(request()->route('hotelId') ?? request()->route('id')); ?>">Room Rates</a>
                <a class="nav-link <?php echo e(request()->is('hotel/discount/*') ? 'active' : ''); ?>" href="/hotel/discount/<?php echo e(request()->route('hotelId') ?? request()->route('id')); ?>">Discount Rate Plans</a>                    
                <a class="nav-link <?php echo e(request()->is('hotel/contract/*') ? 'active' : ''); ?>" href="/hotel/contract/<?php echo e(request()->route('hotelId') ?? request()->route('id')); ?>">Contract</a>                    
                <a class="nav-link <?php echo e(request()->is('hotelUserReview/hotel/*') ? 'active' : ''); ?>" href="/hotelUserReview/hotel/<?php echo e(request()->route('hotelId') ?? request()->route('id')); ?>">User Reviews</a>
                <a class="nav-link <?php echo e(request()->is('hotel/bookings/*') ? 'active' : ''); ?>" href="/hotel/bookings/<?php echo e(request()->route('hotelId') ?? request()->route('id')); ?>">Bookings</a>
            <?php else: ?>
                <a class="nav-link <?php echo e(request()->is('hotelUserReview*') ? 'active' : ''); ?>" href="/hotelUserReview">User Reviews</a>
                <a class="nav-link <?php echo e(request()->is('hotel/bookings*') ? 'active' : ''); ?>" href="/hotel/bookings">Bookings</a>                
            <?php endif; ?>
        </div>
    </li>
<?php endif; ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/hotel-menu.blade.php ENDPATH**/ ?>