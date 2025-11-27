
<div class="common_QA_section QA_section_heading_custom">
        <div class="QA_table ">
            <!-- table-responsive -->
            <div class="">
                <table class="table Crm_table_active2">
                    <thead>
                    <tr class="font-weight-bold">
                        <th scope="col">SL</th>
                        <th scope="col">Name</th>
                        <th scope="col" class="text-right">Activate</th>
                    </tr>
                    </thead>
                    <tbody>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $gateway_activations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $gateway_activation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr wire:key="$key">
                            <td><?php echo e($key+1); ?></td>
                            <td>
                                <?php echo e(strtoupper(str_replace("_"," ",$gateway_activation->method))); ?>

                                <!--[if BLOCK]><![endif]--><?php if(config('app.sync')): ?>
                                    <!--[if BLOCK]><![endif]--><?php if($gateway_activation->method == 'Bkash' || $gateway_activation->method == 'Mercado Pago' || $gateway_activation->method == 'SslCommerz'): ?>
                                        <span class="demo_addons">Addon</span>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            </td>
                            <td class="text-right">
                                <label class="switch" for="checkbox<?php echo e($gateway_activation->id); ?>">
                                    <input type="checkbox" id="checkbox<?php echo e($gateway_activation->id); ?>"
                                           wire:model="activeGateways.<?php echo e($gateway_activation->id); ?>"
                                           wire:click="activatePaymentMethod(<?php echo e($gateway_activation->id); ?>)"
                                           <?php if($gateway_activation->active_status == 1): ?>
                                               checked
                                           <?php endif; ?>
                                           <?php if(1===1): ?>
                                               value="<?php echo e($gateway_activation->id); ?>" class="payment_gateways_activate"
                                           <?php else: ?>
                                               disabled
                                        <?php endif; ?>
                                    >
                                    <div class="slider round"></div>
                                </label>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/PaymentGateway/resources/views/livewire/payment-method-list.blade.php ENDPATH**/ ?>