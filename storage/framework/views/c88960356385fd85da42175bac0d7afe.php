<div>
    <?php if(count(auth()->user()->membership_plan)): ?>
        <?php
            $fileLocation = asset('/assets/images/plans/'.trim(strtolower(auth()->user()->membership_plan[0]->name)).'.png');
            $headers = @get_headers($fileLocation);
        ?>
        <?php if($headers && strpos($headers[0], '200')): ?>
        <img style="height: 100px;"
             src="<?php echo e(asset('/assets/images/plans/'.trim(strtolower(auth()->user()->membership_plan[0]->name)).'.png')); ?>">
        <?php else: ?>
            <div style="height: 100px;"></div>
        <?php endif; ?>
        <div class="mt-4">
            <h3>
                <?php echo e(ucfirst(strtolower(auth()->user()->membership_plan[0]->label_display))); ?>

            </h3>
        </div>
        <div>

        </div>
        <div style="" class="md:tw-mt-10 text-left text-black tw-pb-8">
            <?php $__currentLoopData = auth()->user()->membership_plan[0]->privileges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="d-flex mb-3">
                    <?php if($feature['icon']): ?>
                        <span style="font-size: 22px;margin-right: 15px; margin-top: 4px"
                              class="<?php echo e($feature['icon']); ?> mr-2"></span>
                    <?php else: ?>
                        <span style="font-size: 6px;margin-right: 25px; margin-top: 8px"
                              class="fa fa-circle mr-2"></span>
                    <?php endif; ?>
                    <p style="font-size: 15px"><?php echo e($feature['name']); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <hr>
    <?php endif; ?>
    <div>
        <?php if(count(auth()->user()->membership_plan)): ?>
        <div class="row tw-pt-24">
            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-3 ">
                    <div>
                        <div
                            style="height: 320px"
                            class="tw-flex tw-flex-col tw-justify-content-center tw-rounded tw-px-6 tw-overflow-hidden  text-center">
                            <h4 class="text-center"><?php echo e($plan['name']); ?></h4>
                            <?php
                                $fileLocation = asset('/assets/images/plans/'.trim(strtoupper($plan['name'])).'_GLOSSY.png');
                                $headers = @get_headers($fileLocation);
                            ?>
                            <?php if($headers && strpos($headers[0], '200')): ?>
                            <img style="height: 100px; object-fit: contain"
                                 src="<?php echo e(asset('/assets/images/plans/'.trim(strtoupper($plan['name'])).'_GLOSSY.png')); ?>">
                            <?php else: ?>
                                <div style="height: 100px;"></div>
                            <?php endif; ?>
                            <?php if($plan['annual_threshold']): ?>
                                <div class="tw-mt-10 tw-h-100 tw-w-100">
                                    <div
                                        class="d-flex justify-content-center align-bottom align-content-end align-items-end">
                                        <p class="text-center  tw-text-3xl "><?php echo e($plan['annual_spending_amount_display']); ?></p>
                                        <span style="margin-bottom: 10px; margin-left: 5px">Php</span>
                                    </div>
                                    <p class="text-center ">Minimum spend</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if(count(auth()->user()->membership_plan)): ?>
                        <?php if(count(auth()->user()->membership_plan) && (int) auth()->user()->membership_plan[0]->id != (int)$plan['id']): ?>
                            
                                <?php if(($plan['id'] === config('GeneralSetting.settings.default_plan')) || ($plan['annual_threshold'] == 0 && $plan['is_range'] == 0)): ?>
                                    <div class="px-6 py-3"></div>
                                <?php elseif(auth()->user()->annual_spending >= $plan['annual_threshold']): ?>
                                    <div class="px-6">
                                        <a
                                            onclick="return confirmChangePlan(event, '<?php echo e((int) auth()->user()->membership_plan[0]->annual_threshold > (int) $plan['annual_threshold'] ? 'downgrade' : 'upgrade'); ?>');"
                                            href="/membership/my-account/<?php echo e(\Illuminate\Support\Facades\Crypt::encryptString($plan['id'])); ?>/change-plan">
                                            <button style="background-color: #f614cd !important;border-color:  #f614cd !important;"
                                                    class="btn btn-primary w-100" id="btnUpdateProfile">
                                                <?php if( (int) auth()->user()->membership_plan[0]->annual_threshold > (int)$plan['annual_threshold']): ?>
                                                    Downgrade
                                                <?php else: ?>
                                                    Upgrade
                                                <?php endif; ?>
                                            </button>
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <button style="background-color: #f614cd !important;border-color:  #f614cd !important;" class="btn btn-primary disabled w-100">
                                        Upgrade
                                    </button>
                                <?php endif; ?>
                            
                        <?php else: ?>
                            <button class="btn btn-secondary  w-100" id="btnUpdateProfile">
                                Current
                            </button>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="px-6 py-3"></div>
                    <?php endif; ?>
                    

                    <div style="" class="md:tw-mt-10 text-left text-black">
                        <?php $__currentLoopData = $plan['privileges']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="d-flex mb-3">
                                <?php if($feature['icon']): ?>
                                    <span style="font-size: 22px;margin-right: 15px; margin-top: 4px"
                                          class="<?php echo e($feature['icon']); ?> mr-2"></span>
                                <?php else: ?>
                                    <span style="font-size: 6px;margin-right: 25px; margin-top: 8px"
                                          class="fa fa-circle mr-2"></span>
                                <?php endif; ?>
                                <p style="font-size: 15px"><?php echo e($feature['name']); ?></p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <div class="row">
            <div class="col d-flex justify-content-center p-8 align-items-center">
                No membership are currently available.
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/components/membership-details.blade.php ENDPATH**/ ?>