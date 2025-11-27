<?php $masaya = app('App\Services\MasayaServices'); ?>
<div>
    <form id="searchForm" >
        <div style="z-index: 8" class="container-fluid px-2 bg-dark headerBg ">
            <div class="container w-100 position-absolute top-50 start-50 translate-middle p-2">
                <div class="search-container p-4 shadow rounded">
                    <div class="row g-3 g-md-5 customSearch">
                        <div class="col-md-6 col-lg-3">
                            <div class="position-relative">
                                <label for="destination"
                                       class="text-dark custom-label"><?php echo e(__('destination')); ?> </label>
                                        <input type="text" wire:model="search_destination" name="search_destination" id="destination" autocomplete="off" placeholder="<?php echo e(__('where_are_you_going')); ?>">

                                <div style="z-index: 9999999" id="hotel-list"
                                     class="position-absolute w-100 rounded bg-white shadow border d-none animate__animated">
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $masaya->hotels(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="border-bottom py-1 list-item"
                                             data-search="<?php echo e(strtolower($hotel['hotelName'])); ?> <?php echo e(strtolower($hotel['address'])); ?> <?php echo e(strtolower($hotel['city'])); ?> <?php echo e(strtolower($hotel['country'])); ?>"
                                             data-hotel="<?php echo e($hotel['hotelName']); ?>"
                                             wire:click="$set('search_destination', '<?php echo e($hotel['hotelName']); ?>')">
                                            <div class="text-dark one-truncated px-3"><?php echo e(__($hotel['hotelName'])); ?></div>
                                            <p class="custom-font-h7 one-truncated px-3"><?php echo e($hotel['address']); ?> <?php echo e(__($hotel['city'])); ?>

                                                ,
                                                <?php echo e(__($hotel['country'])); ?></p>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-6">
                            <label for="date" class="text-dark custom-label">
                                <?php echo e(__('check_in_out')); ?>

                            </label>
                            <input type="text" wire:model.live.debounce.500="dateRange" class="customInput" name="dates" required id="date"
                                   placeholder="<?php echo e(__('select_date_range')); ?>">
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="d-flex align-items-end h-100">
                                <button type="button"
                                        class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center"
                                        style="height: 48.1px; margin-bottom: 1px;"
                                        wire:click="$refresh">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="2" stroke="currentColor" style="width: 1rem">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                                    </svg>
                                    <div><?php echo e(__('search')); ?></div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <div class="row container mx-auto py-4" style="z-index: 1">
        <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pe-0 pe-lg-2 pt-2">
            <div class="w-100 bg-white border rounded" style="z-index: 1">
                <div class="w-100 p-3  border-b ">
                    <div class="custom-font-h1 text-start"><?php echo e(__('filter_by')); ?> </div>
                </div>
                
                <div class="w-100 p-3 border-b">
                    <div
                        class="custom-font-h2 text-start"><?php echo e(__('property_type')); ?> </div>
                    <div class="mt-2">
                        <div class="d-flex flex-column gap-2">
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $propertyTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="d-flex align-items-center gap-2" wire:key="property-<?php echo e($property['id']); ?>">
                                    <input wire:loading.attr="disabled" wire:model.live="propertyType"
                                           type="checkbox" name="propertyType[]" value=" <?php echo e($property['id']); ?>"
                                    <?php if(in_array($property['id'],$propertyType)): ?>
                                        <?php echo e('checked'); ?>

                                        <?php endif; ?> />
                                    <small><?php echo e(__($property['propertyType'])); ?></small>
                                    <span class="ms-auto"><?php echo e($property['hotel_count']); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                </div>
                
                <div class="w-100 p-3 border-b">
                    <div
                        class="custom-font-h2 text-start"><?php echo e(__('your_budget_per_night')); ?> </div>
                    <div class="mt-2 pb-3">
                        <div class="wrapper">
                            <div class="values">
                                <span><?php echo e(__('from')); ?> </span><span id="range1">
                                                    <?php echo e($masaya->convert(0)); ?>

                                                </span>
                                <span> <?php echo e(__('to')); ?> </span>
                                <span id="range2"> <?php echo e($masaya->convert(15000)); ?></span>
                            </div>
                            <div class="container">
                                <div class="slider-track"></div>
                                <!-- The two range inputs for the slider -->
                                <input wire:loading.attr="disabled" name="minPrice"
                                       wire:model.live.debounce.1s="minPrice" type="range" min="0" max="20000"
                                       step="100" value="<?php echo e($minPrice ? $minPrice: '0'); ?>" id="slider-1"
                                       oninput="slideOne()">
                                <input wire:loading.attr="disabled" name="maxPrice"
                                       wire:model.live.debounce.1s="maxPrice" type="range" min="0" max="20000"
                                       step="100" value="<?php echo e($maxPrice ?$maxPrice : '15000'); ?>" id="slider-2"
                                       oninput="slideTwo()">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="w-100 p-3 border-b">
                    <div
                        class="custom-font-h2 text-start"><?php echo e(__('star_rating')); ?> </div>
                    <div class="mt-2">
                        <!--[if BLOCK]><![endif]--><?php for($i = 1; $i <= 5; $i++): ?>
                            <div class="d-flex gap-2 mb-1">
                                <input wire:loading.attr="disabled" wire:model.live="rating" value="<?php echo e($i); ?>"
                                       name="rating[]"
                                       type="checkbox" class="mr-1"
                                       <?php if(!empty(Request::get('rating')) && in_array($i, $rating)): ?>)
                                    <?php echo e('checked'); ?>

                                    <?php endif; ?>
                                />
                                <!--[if BLOCK]><![endif]--><?php for($j = 1; $j <= 5; $j++): ?>
                                    <span class="fa fa-star <?php echo e($i >= $j ? 'checked' : ''); ?>"></span>
                                <?php endfor; ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        <?php endfor; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                </div>
                
                
                
                <div class="w-100 p-3 border-b">
                    <div
                        class="custom-font-h2 text-start"><?php echo e(__('hotel_amenity')); ?> </div>
                    <div class="mt-2 filter_section">
                        <div class="d-flex flex-column gap-2">
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div>
                                    <div class="d-flex align-items-start gap-2">
                                        <input
                                            style="margin-top: 5px"
                                            type="checkbox"
                                            class="category-checkbox"
                                            data-target="facility-group-<?php echo e($category['id']); ?>"
                                        />
                                        <strong>
                                            <small><?php echo e(__($category['category'])); ?></small>
                                        </strong>
                                    </div>

                                    <div id="facility-group-<?php echo e($category['id']); ?>"
                                         style="padding-left: 20px; display: none;" class="facility-group pl-4">
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $category['facility']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="d-flex align-items-start gap-2">
                                                <input
                                                    wire:model="search_facility"
                                                    style="margin-top: 3px"
                                                    type="checkbox"
                                                    name="$search_facility[]"
                                                    value="<?php echo e($facility['id']); ?>"
                                                >
                                                <small><?php echo e(__($facility['facility'])); ?></small>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                </div>

            </div>
        </div>
        
        <div class="col-sm-12 col-lg-9 p-2">
            <div class="row">
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $hotels ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-4  col-xl-4 p-1">
                        <div wire:loading.class="bg-gray" class="trend-item  rounded border overflow-hidden box-shadow">
                            <a href="/hotelPage/<?php echo e(Crypt::encryptString($hotel['id'])); ?>?destination=<?php echo e(Request::get('destination')); ?>&dates=<?php echo e(Request::get('dates')); ?>">
                                <div class="trend-image position-relative">

                                    <div class="card-bg-img "
                                         style="background-image: url('<?php echo e(Storage::url($hotel->image_thumbnail())); ?>')">
                                    </div>

                                    <div class="color-overlay"></div>

                                </div>
                            </a>
                            <div class="trend-content p-3 position-relative">

                                <div class=" d-flex flex-column">
                                    <small class="theme text-truncate"> <?php echo e(__($hotel['city'])); ?>

                                        , <?php echo e(__($hotel['country'])); ?></small>
                                    <a class="text-truncate w-100 fs-5" style="font-weight:550;"
                                       href="/hotelPage/<?php echo e(Crypt::encryptString($hotel['id'])); ?>?destination=<?php echo e(Request::get('destination')); ?>&dates=<?php echo e(Request::get('dates')); ?>"><?php echo e(__($hotel['hotelName'])); ?>

                                    </a>
                                </div>

                                <div class="tooltip-main d-flex align-items-center mb-1">
                                    <div class="rating">
                                    <span
                                        class="fa fa-star <?php if($hotel['starRating'] >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span
                                            class="fa fa-star <?php if($hotel['starRating'] >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span
                                            class="fa fa-star <?php if($hotel['starRating'] >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span
                                            class="fa fa-star <?php if($hotel['starRating'] >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span
                                            class="fa fa-star <?php if($hotel['starRating'] >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                    </div>
                                    <div class="tooltip-content-auto border">
                                        <?php echo e(__(':rating-star property.', ['rating' => $hotel['starRating']])); ?>

                                    </div>
                                </div>
                                <div class="d-flex flex-column gap-1">
                                    <small class="mt-3" style="font-size:12px"><?php echo e(__('from')); ?></small>
                                    <div class="tooltip-main d-flex flex-column gap-1">
                                        <div
                                            class="fs-6 lh-1 fw-bold theme"> <?php echo e($masaya->convert($hotel['room_price'])); ?>

                                            /
                                            <?php echo e(number_format($hotel['room_point'])); ?><?php echo e(__('pts')); ?>

                                        </div>

                                        <div class="tooltip-content border">
                                            <?php echo e(__('use_masaya_points_to_book', ['points' => '0'])); ?>

                                            <!--[if BLOCK]><![endif]--><?php if(Auth::user()): ?>
                                                <a href="/masayaPoints" class="fw-bold theme"><?php echo e(__('buy_masaya_points_here')); ?></a>
                                                .
                                            <?php else: ?>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"
                                                   class="fw-bold theme"><?php echo e(__('log_in_to_purchase_masaya_points')); ?></a>.
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        </div>
                                    </div>
                                    <small class="" style="font-size:12px"><?php echo e(__('per_night')); ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

            </div>
            <div class="d-flex align-items-center justify-content-center mt-2">
                <!--[if BLOCK]><![endif]--><?php if($hotels && $hotels->links() !== null): ?>
                    <?php echo e($hotels->links()); ?>

                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>
    </div>
</div>

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/livewire/hotel-search.blade.php ENDPATH**/ ?>