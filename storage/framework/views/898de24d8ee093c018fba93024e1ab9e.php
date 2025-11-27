<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Tours'); ?>
<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .headerBg {
            position: relative;
            /* background-image: url(<?php echo e(asset('images/header/header2.png')); ?>); */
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
            /* background-color: rgba(0, 0, 0, 0.3); */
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

        .custom-label {

            font-weight: 500;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .filter-container {
            display: block;
            padding-right: 2px;
        }

        .customInput {
            border: 1px solid #dcdcdc !important;
            height: 56.1px !important;
            display: flex;
            align-items: center;
        }

        .customInput:focus {
            border: 1px solid #F614CD !important;
            outline: none;
        }

        .custom-sm-card {
            font-size: 14px;
            background: #d7ffe2;
            color: #169100;
            padding: 1px 6px;
            border-radius: 6px;
        }

        .card-bg-img {
            position: relative;
            width: 100%;
            height: 200px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        span.relative.z-0.inline-flex.shadow-sm.rounded-md {
            display: none;
        }

        p.text-sm.text-gray-700.leading-5 {
            display: none;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <form action="/listTour" id="searchLocation">
        <div class="container-fluid headerBg">
            <div class="container w-100 position-absolute top-50 start-50 translate-middle p-2 ">
                <div class="search-container p-4 shadow rounded">
                    <div class="row align-items-end g-2">
                        <div class="col-md-3 h-100">
                            <label for="location" class="custom-label text-dark"><?php echo e($masaya->translate('Location')); ?></label>
                            <input id="location" class="form-control customSelect border rounded customInput" list="datalistOptions" name="location"
                                   placeholder="<?php echo e($masaya->translate('Where are you going?')); ?>" style="height: 56.1px " value="<?php echo e(Request::get('location') != null ? Request::get('location') : ''); ?>">
                            <datalist id="datalistOptions">
                                <option value="Search All Location">All Location</option>
                                <?php $__currentLoopData = $tourLocations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tourLocation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($tourLocation['city']); ?>"><?php echo e($tourLocation['city']); ?>, <?php echo e($tourLocation['country']); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </datalist>
                        </div>
                        <div class="col-md-6 h-100">
                            <label for="date" class="text-dark custom-label"><?php echo e($masaya->translate('Desired Date')); ?></label>
                            <input type="text" class="customInput" name="desiredDate" required id="desiredDate" placeholder="<?php echo e($masaya->translate('Select date')); ?>"
                                   value="<?php echo e(Request::get('desiredDate') != null ? Request::get('desiredDate') : ''); ?>">
                        </div>
                        <div class="col-md-3 h-100">
                            <div class="d-flex align-items-end h-100">
                                <button type="button" id="btnSearch" class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center rounded" style="height: 56.1px "
                                        onclick="search()">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>

                                    <div class=""><?php echo e($masaya->translate('Search')); ?></div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>

        <div class="container pt-5">
            <div class="row">
                <div class="col-md-8 col-xl-10 mb-md-0 px-1 mb-1">
                    <div class="list-results-sort">
                        <p class="m-0"><?php echo e($masaya->translate('Showing ' . count($travelPackages) . ' of ' . $total . ' results')); ?></p>
                    </div>
                </div>
                <div class="col-md-4 col-xl-2 px-1 mb-1">
                    <div class="click-menu w-100 d-flex align-items-center justify-content-between">
                        <div class="sortby d-flex align-items-center justify-content-between ml-2 w-100 ms-md-auto">
                            <select class="niceSelect " name="sortBy" id="sortBy" onchange="submitSearch()">
                                <option value="" hidden disabled><?php echo e($masaya->translate('Sort By')); ?></option>
                                
                                <option value="price|asc" <?php if(Request::get('sortBy') == 'price|asc'): ?> <?php echo e('selected'); ?> <?php endif; ?>><?php echo e($masaya->translate('Price: low to high')); ?></option>
                                <option value="price|desc" <?php if(Request::get('sortBy') == 'price|desc'): ?> <?php echo e('selected'); ?> <?php endif; ?>><?php echo e($masaya->translate('Price: high to low')); ?></option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row pt-4">
                <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pe-0 pe-lg-2 pt-2">
                    <div class="w-100 bg-white border p-3 rounded">
                        <button data-toggle="filter" class="d-flex align-items-center justify-content-between w-100 bg-white">
                            <div class="custom-font-h1 text-start"><?php echo e($masaya->translate('Tours Filter')); ?></div>
                            <svg class="filter-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div class="filter-container mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="touristType[]" onclick="submitSearch()" value="git"
                                        <?php echo e(!empty(Request::get('touristType')) && in_array('git', Request::get('touristType')) ? 'checked' : ''); ?>>
                                    <small><?php echo e($masaya->translate('Group Inclusive Tour')); ?> (GIT)</small>
                                    <span class="ms-auto" style="font-size:14px"><?php echo e($gitCount); ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="touristType[]" onclick="submitSearch()" value="fit"
                                        <?php echo e(!empty(Request::get('touristType')) && in_array('fit', Request::get('touristType')) ? 'checked' : ''); ?>>
                                    <small><?php echo e($masaya->translate('Free Independent Tourist')); ?> (FIT)</small>
                                    <span class="ms-auto" style="font-size:14px"><?php echo e($fitCount); ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="filter[]" onclick="submitSearch()" value="accommodation"
                                        <?php echo e(!empty(Request::get('filter')) && in_array('accommodation', Request::get('filter')) ? 'checked' : ''); ?>>
                                    <small><?php echo e($masaya->translate('With Accommodation')); ?></small>
                                    <span class="ms-auto" style="font-size:14px"><?php echo e($accommodationCount); ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="filter[]" onclick="submitSearch()" value="transportation"
                                        <?php echo e(!empty(Request::get('filter')) && in_array('transportation', Request::get('filter')) ? 'checked' : ''); ?>>
                                    <small><?php echo e($masaya->translate('With Transportation')); ?></small>
                                    <span class="ms-auto" style="font-size:14px"><?php echo e($transportationCount); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-100 bg-white border p-3 rounded">
                        <button data-toggle="filter" class="d-flex align-items-center justify-content-between w-100 bg-white">
                            <div class="custom-font-h1 text-start"><?php echo e($masaya->translate('Inclusion')); ?></div>
                            <svg class="filter-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div class="filter-container mt-2">
                            <div class="d-flex flex-column gap-2">
                                <?php $__currentLoopData = $inclusions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inclusion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" name="inclusions[]" onclick="submitSearch()" value="<?php echo e($inclusion['id']); ?>"
                                            <?php echo e(!empty(Request::get('inclusions')) && in_array($inclusion['id'], Request::get('inclusions')) ? 'checked' : ''); ?>>
                                        <small><?php echo e($masaya->translate($inclusion['inclusion'])); ?></small>
                                        <span class="ms-auto" style="font-size:14px"><?php echo e($inclusion['count']); ?></span>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12 col-lg-9 p-2">
                    <div class="row">
                        <?php $__currentLoopData = $travelPackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $travelPackage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-4 col-xl-4 p-1">
                                <div class="trend-item rounded border box-shadow">
                                    <a href="/tourDetail/<?php echo e(Crypt::encryptString($travelPackage['id'])); ?>">
                                        <div class="trend-image position-relative">
                                            <?php if(count($travelPackage['voucher']['voucher_image']) > 0): ?>
                                                <div class="card-bg-img" style="background-image: url('<?php echo e(Storage::url($travelPackage['voucher']['voucher_image'][0]['imagePath'])); ?>')"> </div>
                                            <?php else: ?>
                                                <div class="card-bg-img bg" style="background-image: url('/images/masaya-favicon.png')"></div>
                                            <?php endif; ?>
                                            <div class="color-overlay"></div>
                                            <div class="position-absolute top-0 end-0 m-2">
                                                <?php if(!empty($travelPackage['touristCategory']) && $travelPackage['touristCategory'] == 'git'): ?>
                                                    <div class="rounded bg-theme text-white custom-sm-card"><?php echo e($masaya->translate('Group Inclusive Tour')); ?></div>
                                                <?php elseif(!empty($travelPackage['touristCategory']) && $travelPackage['touristCategory'] == 'fit'): ?>
                                                    <div class="rounded bg-primary text-white custom-sm-card"><?php echo e($masaya->translate('Free Independent Tourist')); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </a>
                                    <div class="trend-content p-3 position-relative">

                                        <div class="d-flex">
                                            <small class="theme text-truncate"> <?php echo e($travelPackage['voucher']['city']); ?>, <?php echo e($travelPackage['voucher']['country']); ?></small>
                                        </div>
                                        <div class="d-flex mb-1">
                                            <a href="/tourDetail/<?php echo e(Crypt::encryptString($travelPackage['id'])); ?>" class="text-truncate w-100 fs-5"
                                               style="font-weight:550;"><?php echo e($travelPackage['voucher']['voucherName']); ?></a>
                                        </div>
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            <div class="custom-sm-card">
                                                Valid until <?php echo e(date('F j, Y', strtotime($travelPackage['voucher']['validUntil']))); ?>

                                            </div>
                                        </div>

                                        <div class="d-flex flex-column gap-1">
                                            <small style="font-size:12px">From</small>
                                            <div class="tooltip-main">
                                                <div class="fs-6 lh-1 fw-bold theme"><?php echo e($masaya->convert($travelPackage['voucher']['price'])); ?> / <?php echo e(number_format($travelPackage['voucher']['masayaPoints'])); ?> pts
                                                </div>
                                                <div class="tooltip-content border">
                                                    Use <b><?php echo e(number_format($travelPackage['voucher']['masayaPoints'])); ?></b> Masaya points to book this tour!
                                                    <?php if(Auth::user()): ?>
                                                        <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>.
                                                    <?php else: ?>
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="fw-bold theme">Log in to purchase Masaya points!</a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6 col-lg-4 p-1 offset-md-4">
                            <?php echo e($paginatedItems->links()); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>




<?php $__env->stopSection(); ?>
<?php $__env->startSection('customPageJS'); ?>

    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        function getTodayDate() {
            const today = new Date();
            return today;
        }

        const existingDate = document.getElementById('desiredDate').value;

        flatpickr("#desiredDate", {
            mode: "single",
            minDate: "today",
            dateFormat: "D M d",
            defaultDate: existingDate || getTodayDate(),
            onChange: function(selectedDates, dateStr, instance) {

                console.log("Selected range:", selectedDates[0]);
            }
        });
    </script>

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('[data-toggle="filter"]').forEach(button => {
                button.addEventListener('click', function() {
                    const filterContainer = this
                        .nextElementSibling;
                    const filterIcon = this.querySelector(
                        '.filter-icon');

                    if (filterContainer.style.display === 'none') {
                        console.log("yes");
                        filterContainer.style.display = 'block';
                        filterIcon.style.transform = 'rotate(180deg)';
                    } else {
                        console.log("no");
                        filterContainer.style.display = 'none';
                        filterIcon.style.transform = 'rotate(0deg)';
                    }
                });
            });
        });
    </script>

    <script>
        $('#btnSearch').on('click', function() {
            submitSearch()
        })

        function submitSearch() {
            document.getElementById('searchLocation').submit()
        }
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/tours/listTour.blade.php ENDPATH**/ ?>