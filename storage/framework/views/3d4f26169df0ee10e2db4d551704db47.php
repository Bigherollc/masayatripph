<div class="table-responsive dash-social">

    <table id="hotelTable" class="table tw-bg-white table-striped">
        <thead class="thead-light">
        <tr>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <th style="width: <?php echo e(optional($column)['width']); ?>"><?php echo e($column['title']); ?></th>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            <th style="width: 10%">Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php if(isset($data)): ?>
            <!--[if BLOCK]><![endif]--><?php if(($data instanceof \Illuminate\Pagination\AbstractPaginator ? $data->total() : count($data)) > 0): ?>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <?php
                                $field = explode('.', $column['field']); // Split nested field names by dot
                                $value = $item;
                                foreach ($field as $key) {
                                    $value = $value->$key ?? null;

                                    //if(is_numeric($value)) {
                                    //    $value = number_format($value, 2);
                                    //}
                                }
                            ?>
                            <!--[if BLOCK]><![endif]--><?php if(isset($column['type']) && $column['type'] === 'datetime'): ?>
                                <td style="vertical-align: top"
                                    class="align-top "><?php echo e(\Carbon\Carbon::parse($item[$column['field']])->format('M d, Y   h:i A')); ?></td>
                            <?php elseif(isset($column['type']) && $column['type'] === 'icon'): ?>
                                <td><i class="<?php echo e($value); ?>"></i></td>
                            <?php elseif(isset($column['type']) && $column['type'] === 'image'): ?>
                                <td>
                                    <img style="width: 6rem;" src="<?php echo e(asset('storage-setting/'.$value)); ?>" alt="">
                                </td>
                            <?php elseif(isset($column['type']) && $column['type'] === 'imageResource'): ?>
                                <td>
                                    <img style="width: 6rem;" src="<?php echo e(getImageResource($value)); ?>" alt="">
                                </td>
                            <?php elseif(isset($column['type']) && $column['type'] === 'chips'): ?>
                                <td><span class="text-uppercase badge badge-primary"><?php echo e($value); ?></span></td>
                            <?php elseif(isset($column['type']) && $column['type'] === 'activate'): ?>
                                <td>
                                    <div class="form-switch form-check ms-2">
                                        <input
                                            wire:change.debounce.300="activate(<?php echo e($item['id']); ?>)"
                                            <?php if($value): echo 'checked'; endif; ?>
                                            class="form-check-input"
                                            type="checkbox"
                                            role="switch"
                                        >
                                    </div>

                                </td>
                            <?php elseif(isset($column['type']) && $column['type'] === 'array'): ?>
                                <td>
                                    <ul style="list-style: none">
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $item[$column['field']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $icon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="d-flex">
                                                <!--[if BLOCK]><![endif]--><?php if($icon['icon']): ?>
                                                    <span style="font-size: 16px;margin-right: 15px;"
                                                          class="<?php echo e($icon['icon']); ?>"></span>
                                                <?php else: ?>
                                                    <span style="font-size: 8px;margin-right: 25px; margin-top: 6px"
                                                          class="fa fa-circle"></span>
                                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                                <span><?php echo e($icon['name']); ?></span>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    </ul>
                                </td>
                            <?php elseif(isset($column['type']) && $column['type'] === 'is_featured'): ?>
                               <td>
                                    <label class="switch">
                                        <input type="checkbox"
                                            wire:click="setFeatured(<?php echo e($item->id); ?>)"
                                            <?php echo e($featured[$item->id] ? 'checked' : ''); ?>>
                                        <span class="slider-round"></span>
                                    </label>
                                </td>
                            <?php elseif(isset($column['type']) && $column['type'] === 'post_status'): ?>
                                <td>
                                    <span class="badge <?php echo e($item->status == 1 ? 'bg-success' : 'bg-danger'); ?> tw-text-white">
                                        <?php echo e($item->status == 1 ? 'Active' : 'Inactive'); ?>

                                    </span>
                                </td>
                            <?php else: ?>
                                <td><?php echo e($value); ?></td>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        <td class="py-2">
                            <!--[if BLOCK]><![endif]--><?php if(isset($action)): ?>
                                <?php echo e($action); ?>

                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                            <!--[if BLOCK]><![endif]--><?php if(isset($show)): ?>
                                <a class="mx-1" href="<?php echo e($edit.$item[isset($id_key) ? $id_key : 'id']); ?>">
                                    <i class="fas fa-eye text-success font-16" title="Translation List"></i>
                                </a>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            <!--[if BLOCK]><![endif]--><?php if(isset($edit)): ?>
                                <a href="<?php echo e($edit.$item[isset($id_key) ? $id_key : 'id'].'/edit'); ?>">
                                    <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                </a>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                             <!--[if BLOCK]><![endif]--><?php if(isset($manage)): ?>
                                <a href="<?php echo e($manage.$item[isset($id_key) ? $id_key : 'id']); ?>">
                                    <i class="fas fa-home text-primary font-16" title="Manage"></i>
                                </a>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            <!--[if BLOCK]><![endif]--><?php if(isset($delete)): ?>
                                <a href="javascript:void(0);"
                                    onclick="if (confirm('Are you sure you want to delete this package?')) { window.Livewire.find('<?php echo e($_instance->getId()); ?>').destroy(<?php echo e($item[$id_key ?? 'id']); ?>) }">
                                        <i class="fas fa-trash-alt text-danger font-16" title="Delete"></i>
                                </a>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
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
    
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/components/table/datatable.blade.php ENDPATH**/ ?>