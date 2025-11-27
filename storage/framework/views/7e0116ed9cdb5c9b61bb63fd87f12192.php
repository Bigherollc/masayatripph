<div class="row">
    <div class="col">
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="nav-item" role="presentation">
                    <button wire:click="setTab('<?php echo e($tab['value']); ?>')"
                            class="nav-link  <?php echo e($tab['index'] <= $higherActiveTab ? '' : 'text-gray'); ?>  <?php echo e($activeTab === $tab['value'] ? 'active show' : ''); ?>"
                            id="pills-<?php echo e($tab['value']); ?>-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#pills-<?php echo e($tab['value']); ?>"
                            type="button"
                            <?php echo e($tab['index'] <= $higherActiveTab ? '' : 'disabled'); ?>

                            role="tab"
                            aria-controls="pills-<?php echo e($tab['value']); ?>-tab"
                            aria-selected="<?php echo e($activeTab === $tab['value'] ? true : false); ?>">
                        <?php echo e($tab['title']); ?>

                    </button>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

        </ul>


     <div>
         <div class="tab-content" id="pills-tabContent">
             <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                 <div class="tab-pane fade <?php echo e($activeTab === $tab['value']? 'active show' : ''); ?>"
                      id="pills-<?php echo e($tab['value']); ?>"
                      role="tabpanel" aria-labelledby="pills-<?php echo e($tab['value']); ?>-tab">
                     <?php echo $__env->make('tours::components.'.$tab['value'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                 </div>
             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
         </div>
     </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Tours/resources/views/livewire/admin/tour-form.blade.php ENDPATH**/ ?>