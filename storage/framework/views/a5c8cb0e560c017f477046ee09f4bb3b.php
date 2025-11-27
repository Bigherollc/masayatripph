<div>
    <div class="fs-6">
        Choose region and language
    </div>
    <div class="row mt-4">
        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a style="text-decoration: none !important; line-height: 1.5" href="/set-locale/<?php echo e($language['locale']); ?>" class="col-md-3 p-1">
                <div class="tw-rounded p-2
                    <?php echo e(session()->get('locale') === $language['locale'] || session()->get('language') === $language['locale'] ? 'tw-text-white tw-bg-[#f614cd]' : ''); ?>">
                    <span class="mb-0"><?php echo e($language['country']['name']); ?></span><br>
                    <small class=" <?php echo e(session()->get('locale') === $language['locale'] ? 'tw-text-white' : ''); ?>">
                        <?php echo e($language['name']); ?>

                    </small>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Preference/resources/views/livewire/language.blade.php ENDPATH**/ ?>