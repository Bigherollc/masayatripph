<div class="row">
    <div class="col-md-4 col-12">
        <div class="form-group">
            <input placeholder="Search" wire:model.live.debounce.300ms="search" class="form-control">
        </div>
    </div>
    <div class="col-12">
        <!--[if BLOCK]><![endif]--><?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
    <div class="col-12">
        <div class="table-responsive dash-social">

            <table id="hotelTable" class="table tw-bg-white table-striped">
                <thead class="thead-light">
                <tr>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th style="width: <?php echo e(optional($column)['width']); ?>"><?php echo e($column['title']); ?></th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    <th style="width: 10%">Is Active?</th>
                    <th style="width: 10%">Is Default?</th>
                    <th style="width: 10%">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if(isset($data)): ?>
                    <!--[if BLOCK]><![endif]--><?php if(count($data) > 0): ?>
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <td><?php echo e($item[$column['field']]); ?></td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

                                <td>
                                    <input wire:key="status-<?php echo e(now()->timestamp); ?>" type="checkbox" wire:click="toggleActive(<?php echo e($item['id']); ?>)" <?php if($item['active']): echo 'checked'; endif; ?>>
                                </td>
                                    <td>
                                    <input  wire:key="default-<?php echo e(now()->timestamp); ?>" type="checkbox" wire:click="toggleDefault(<?php echo e($item['id']); ?>)" <?php if($item['default']): echo 'checked'; endif; ?>>
                                </td>

                                <td>
                                    <a href="javascript:void(0);"
                                        wire:click="editStorage(<?php echo e($item['id']); ?>)" class="">
                                        <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                    </a>
                                    <a href="javascript:void(0);"
                                       wire:confirm
                                       wire:click="destroy(<?php echo e($item['id']); ?>)">
                                        <i class="fas fa-trash-alt text-danger font-16" title="Delete"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    <?php else: ?>
                        <tr>
                            <td colspan="99" class="py-4 text-center">No data</td>
                        </tr>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </tbody>
            </table>
            <div>
                <?php echo e($data->links()); ?>

            </div>
        </div>

    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/StorageSetting/resources/views/livewire/admin/storage-setting/storage-setting-list.blade.php ENDPATH**/ ?>