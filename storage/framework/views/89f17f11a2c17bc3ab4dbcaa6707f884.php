<div class="row">
    <?php if(count($data) > 0): ?>
        <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-3">
                <div style="overflow: hidden" class="card mb-4">
                    <img style="height: 10rem; width: 100%; object-fit: cover"
                         src="<?php echo e($item['remote_image_url']); ?>" alt="">
                    <div class="card-body">
                        <div class="custom-font-h1 font-bold text-start"><strong><?php echo e($item['name']); ?></strong></div>
                        <div class="mt-2">
                            <p style="font-size: 14px" class="tw-line-clamp-2">
                                <?php echo e($item['description']); ?>

                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
        <div class="row">
            <div class="col d-flex justify-content-center p-8 align-items-center">
                No coupons or deals are currently available.
            </div>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/components/user-coupons.blade.php ENDPATH**/ ?>