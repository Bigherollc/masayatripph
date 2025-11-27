<div class="row">
    <div class="col-12">
        <!--[if BLOCK]><![endif]--><?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
    <div class="col-12">
        <div class="table-responsive dash-social">
            <table id="hotelTable" class="table">
                <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Points</th>
                    <th>Extra Points</th>
                    <th>Amount Paid</th>
                    <th>Payment Status</th>
                    <th>Order Date</th>
                    <th style="width: 10%">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if(isset($data)): ?>
                    <!--[if BLOCK]><![endif]--><?php if(count($data) > 0): ?>
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($item->id); ?></td>
                                <td><?php echo e($item->user->firstName); ?> <?php echo e($item->user->lastName); ?></td>
                                <td><?php echo e($item->points); ?></td>
                                <td><?php echo e($item->extra_points); ?></td>
                                <td><?php echo e($item->currency.' '.number_format( $item->price, 2)); ?></td>
                                <td><?php echo e($item->status); ?></td>
                                <td style="vertical-align: top" class="align-top "><?php echo e($item->created_at->format('M d, Y h:i A')); ?></td>
                                <td>
                                    <a href="<?php echo e('/admin/masaya-points/orders/'.$item[isset($id_key) ? $id_key : 'id'].'/edit'); ?>">
                                        <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                    </a>
                                    <a href="javascript:void(0);" wire:confirm wire:click="destroy(<?php echo e($item['id']); ?>)">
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
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted">Showing <?php echo e($data->firstItem()); ?> to <?php echo e($data->lastItem()); ?> of <?php echo e($data->total()); ?> results</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <label for="perPage" class="mb-0 text-muted" style="white-space: nowrap;">Per page:</label>
                        <select id="perPage" class="form-control form-control-sm" wire:model.live="perPage" style="width: auto;">
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                    <?php echo e($data->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/MasayaPoints/resources/views/livewire/orders/list.blade.php ENDPATH**/ ?>