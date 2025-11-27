<?php $__env->startSection('title', 'Masaya Trip - Destinations'); ?>
<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .headerBg {
            position: relative;
            /* background-image: url(<?php echo e(asset('images/header/header3.png')); ?>); */
            background-color: white;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;
        }

        .headerBg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* background-color: rgba(0, 0, 0, 0.1); */
            z-index: 1;
        }

        .search-container {
            background: rgba(255, 255, 255, 0.8);
            /* white with 30% opacity */
            backdrop-filter: blur(5px);
            /* adjust the blur amount as needed */
            z-index: 10 !important;
            border: rgba(255, 255, 255, 0.7) 1px solid;

        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .destination-card {
            position: relative;
            width: 100%;
            height: 30rem;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        .destination-card-content {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 1;
        }

        .destination-description {
            position: absolute;
            width: 100%;
            text-align: center;

            bottom: -10%;
            color: white;
            z-index: 1;
            transition: all 300ms ease-in-out;
        }

        .destination-backdrop {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.296);
            transition: backdrop-filter 300ms ease-in-out;
            backdrop-filter: none;

        }

        .destination-card:hover .destination-description {
            bottom: 5%;
        }

        .destination-card:hover .destination-backdrop {
            backdrop-filter: blur(5px);
        }

        .destination-card:hover .destination-backdrop {
            backdrop-filter: blur(5px);

        }

        @media (max-width: 768px) {
            .destination-card {
                height: 20rem;
            }

            .destination-description {
                bottom: 5%;
            }



        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="container-fluid headerBg ">

        <div class="container search-container w-100 position-absolute top-50 start-50 translate-middle p-4 shadow rounded ">
            <div class="fs-5 fw-bold text-dark"><?php echo e(__('messages.destination_guide')); ?></div>
            <div class="row">
                <div class="col-10 h-100 px-1">
                    <input class="form-control form-control-lg customSelect py-2 border" list="datalistOptions" id="destinationSearchInput" placeholder="<?php echo e(__('messages.destination_to_search')); ?>"
                        oninput="filterDestinations()">
                    <datalist id="datalistOptions">
                        <?php $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e(__($destination['country'])); ?>"></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </datalist>
                </div>
                <div class="col-2 h-100 px-1">
                    <div class="d-flex align-items-end h-100">
                        <button type="button" class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center" style="height: 56.1px " onclick="search()">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1rem">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <div class="d-none d-md-block"><?php echo e(__('messages.search')); ?></div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="trending">
        <div class="container">
            <div class="fs-2 text-dark text-center">
                <?php echo e(__('messages.popular')); ?>

                <b class="theme"><?php echo e(__('messages.destination')); ?></b>
            </div>
            <p class="text-center mb-5">
                <?php echo e(__('messages.discover_and_book_your_next_adventure')); ?>

            </p>
            <div class="row g-3" id="destinationCards">

                <?php
                    $i = 0;
                    $cols = 12 / count($destinations);
                    $col = $cols < 2 ? 2 : $cols; // Ensure at least 2 columns for smaller screens
                    $cols = $col > 4 ? 4 : $col; // Ensure no more than 4 columns for larger screens
                ?>
                <?php $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-sm-12 col-md-6 col-lg-<?php echo e($cols); ?> destination-card-container" data-country="<?php echo e(__($destination['country'])); ?>" data-original-country="<?php echo e($destination['country']); ?>">>
                        <a href="/destinationDetail/<?php echo e($destination['id']); ?>?destination=<?php echo e($destination['country']); ?>">
                            <div class="destination-card rounded" style="background-image: url('<?php echo e($destination['images'][0]); ?>');">
                                <div class="destination-card-content">
                                    <div class="fs-1 fw-bold text-white"><?php echo e(__('messages.' . strtolower(trim($destination['country'])))); ?></div>
                                </div>
                                <?php if($destinationCount && count($destinationCount)): ?>
                                    <div class="destination-description"><?php echo e($destinationCount[$i]['hotel']); ?> <?php echo e(__('messages.hotels')); ?> | <?php echo e($destinationCount[$i]['tours']); ?> <?php echo e(__('messages.tours')); ?></div>
                                    <div class="destination-backdrop"></div>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>
                    <?php
                        $i++;
                    ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <script>
        function filterDestinations() {
            const searchInput = document.getElementById('destinationSearchInput').value.toLowerCase();
            const destinationCards = document.querySelectorAll('.destination-card-container');

            destinationCards.forEach(card => {
                const country = card.getAttribute('data-country').toLowerCase();
                const originalCountry = card.getAttribute('data-original-country').toLowerCase();
                
                if (country.includes(searchInput) || originalCountry.includes(searchInput) || searchInput === '') {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function search() {
            filterDestinations();
        }
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/destinations/listDestination.blade.php ENDPATH**/ ?>