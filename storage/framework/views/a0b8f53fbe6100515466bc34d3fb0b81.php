<?php $__env->startSection('title', 'Masaya Trip - Dining'); ?>
<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .headerBg {
            position: relative;
            background-image: url('https://wallpaper.forfun.com/fetch/f3/f33575d66100db4c3830ca1f53b1efa5.jpeg');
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
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }


        .custom-truncated {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            text-overflow: ellipsis;
            white-space: normal;
        }

        .custom-font-h5 {
            font-weight: 500;
            font-size: 16px;
        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        .accordion-button:not(.collapsed) {
            background-color: transparent;
        }

        .accordion-button:hover,
        .accordion-button:focus {
            background-color: transparent;
            box-shadow: none;
        }

        .accordion-button {
            border: none;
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
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('customer.components.comingSoon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <section class="d-none trending pt-2">

        <div class="container">
            
            <div class="border shadow-sm rounded bg-white px-4 py-5">
                <div class="row align-items-end g-2">
                    <div class="col-md-6 h-100 px-1">
                        <label for="location">Location</label>
                        <input id="location" class="form-control customSelect customInput rounded" list="datalistOptions" id="" placeholder="eg: Manila">
                        <datalist id="datalistOptions">
                            <option value="San Francisco">
                            <option value="New York">
                            <option value="Seattle">
                            <option value="Los Angeles">
                            <option value="Chicago">
                        </datalist>
                    </div>
                    
                    <div class="col-md-3 h-100 px-1">
                        <label for="sortby">Sorted by</label>
                        <div class="click-menu w-100 d-flex align-items-center justify-content-between">
                            <div class="sortby d-flex align-items-center justify-content-between w-100 ">
                                <select class="niceSelect customInput" name="sortBy" id="sortBy">
                                    <option value="">Recomendation</option>
                                    <option value="">Lowest price</option>
                                    <option value="">Most booked</option>
                                    <option value="">Recently added</option>
                                    <option value="">Top Rated</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 h-100 px-1">
                        <div class="d-flex align-items-end h-100">
                            <button type="button" class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center rounded" style="height: 56.1px " onclick="search()">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>

                                <div class="">Search</div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4 g-3">
                <div class="col-sm-12 col-md-4 col-lg-3 px-2">
                    <div class="relative trend-item rounded border box-shadow">
                        <a href="">
                            <div class="trend-image position-relative">
                                <img src="https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" style="height: 200px;" alt="image"
                                    class=" img-fluid">
                                <div class="color-overlay">
                                </div>
                            </div>
                        </a>
                        
                        <div class="trend-content p-3 position-relative">

                            <small class="theme ">Dining |
                                Philippines</small>
                            <div class="d-flex">
                                <a class="text-truncate w-100 fs-5 " style="font-weight:550;" href="">
                                    Din Tai Fung Xiaolongbao
                                </a>
                            </div>

                            <div class="tooltip-main d-flex align-items-center gap-1 mb-3">
                                <div class="rating">
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                </div>

                                <div style="font-size:12px">
                                    (2000+)</div>
                                <div class="tooltip-content-auto border">
                                    No review yet
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <div class="custom-sm-card">
                                    Valid for 21 days
                                </div>
                            </div>

                            <div class="d-flex flex-column gap-1">
                                <small style="font-size:12px">From</small>
                                <div class="tooltip-main">
                                    <div class="fs-6 lh-1 fw-bold theme">
                                        ₱ 170.00 / 1000pts</div>
                                    <div class="tooltip-content border">
                                        Use <b>1000</b> Masaya points to book this restaurant!
                                        <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>.
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>


    </section>




<?php $__env->stopSection(); ?>
<?php $__env->startSection('customPageJS'); ?>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#date", {

            minDate: "today",
            dateFormat: "D M d",
            onChange: function(selectedDates, dateStr, instance) {

                console.log("Selected date:", selectedDates[0]);
            }
        });
    </script>



<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/dining/listDining.blade.php ENDPATH**/ ?>