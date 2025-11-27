<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Masaya Points'); ?>
<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .custom-font-h1 {
            font-weight: 600 !important;
            font-size: 32px;
            color: black !important;
        }

        .custom-font-h2 {
            font-weight: 500;
            font-size: 20px;
        }

        .custom-font-h3 {
            font-weight: 500;
            font-size: 16px;
        }

        .custom-font-h5 {
            font-weight: 500;

        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        .custom-font-h7 {
            font-size: 12px;
        }

        .discount-container {
            height: 4rem;
        }

        .coin {
            width: 22px;
            height: 22px;
            background-color: #000;
            border-radius: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }


        .breaker {
            margin: 42px 0;
        }

        .breaker span {
            position: absolute;
            width: 100%;
            height: 1px;
            background-color: #F614CD;
            z-index: 1;
        }

        .breaker div {
            background: #ffffff;
            position: absolute;

            z-index: 2;
            padding: 0 8px;
            border-right: 1px solid #F614CD;
            border-left: 1px solid #F614CD;
        }

        .custom-button {
            border: 1px solid #F614CD;
            border-radius: 10px;
            padding: 6px 12px;
            color: #F614CD;
            transition: all 0.2s ease-in-out;
        }

        .custom-button:hover {
            background: #F614CD;
            color: white;
        }

        .custom-button.active {
            background: #F614CD;
            color: white;
        }

        .custom-offcanvas {
            width: 100%;
            max-width: 720px;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section class="pt-1">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end">
                <div class="fs-2 text-dark custom-font-h5"><?php echo e($masaya->translate('Masaya Points')); ?></div>

                <div class="d-flex gap-1 text-dark align-items-center">
                    <img src="<?php echo e(asset('images/masayaPoints/coinFront.png')); ?>" class="img-fluid" ; style="max-height: 20px;" alt="Points">
                    <div class="custom-font-h5"><?php echo e(!empty($masayaPoints) ? number_format($masayaPoints[0]['masayaPoints']) : 0); ?></div>
                </div>
            </div>
            <div class="custom-font-h6 mt-1" style="max-width: 20rem;">
                Buy Masaya Points to book hotels, tours, and more. Start exploring today!
                <a class="theme fw-bold" data-bs-toggle="offcanvas" href="#offCanvasMasayaPoints" role="button" aria-controls="offCanvasMasayaPoints">
                    Learn more
                </a>.
            </div>
            <div class="d-flex flex-wrap gap-2 my-3">
                <a href="#money" class="custom-button " id="moneyBtn"><?php echo e($masaya->translate('Pay with Cash')); ?></a>
                <a href="#epicPoints" class="custom-button " id="epicPointsBtn"><?php echo e($masaya->translate('Pay with Epic Points')); ?></a>
            </div>
            <div class="row">
                <div class="col-sm-6 col-md-4 col-lg-3 p-2">
                    <a href="/masayaPoints/checkout/1000?tid=<?php echo e($tid); ?>&type=<?php echo e($type); ?>" class="redirectLink" id="1000">
                        <div class="position-relative border bg-white shadow-s p-3 rounded overflow-hidden">
                            <div class="d-flex align-items-center gap-1">
                                <img src="<?php echo e(asset('images/masaya-favicon.png')); ?>" style="width:24px;" alt="">
                                <div class="text-dark custom-font-h5">Masaya Points</div>
                            </div>
                            <div class="position-relative discount-container">
                                <div class="fs-2 fw-bold text-dark theme">1000-3000</div>
                            </div>
                            <div class="d-flex justify-content-center mb-2">
                                <img src="<?php echo e(asset('images/masayaPoints/masayaPoints.png')); ?>" class="img-fluid" ; style="max-height: 170px;" alt="Points">
                            </div>
                            <div class="position-absolute bottom-0 start-0 w-100">
                                <button class="w-100 py-1 custom-font-h5 bg-theme text-white">
                                    <span class="moneyPrice"> <?php echo e($masaya->convert($value * 1000)); ?></span>
                                    <span class="epicPointsPrice d-none"><?php echo e(number_format(1000 * $epicPointValue)); ?> EPIC POINTS</span>
                                </button>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3 p-2">
                    <a href="/masayaPoints/checkout/4000?tid=<?php echo e($tid); ?>&type=<?php echo e($type); ?>" class="redirectLink" id="4000">
                        <div class="position-relative border bg-white shadow-s p-3 rounded overflow-hidden">
                            <div class="d-flex align-items-center gap-1">
                                <img src="<?php echo e(asset('images/masaya-favicon.png')); ?>" style="width:24px;" alt="">
                                <div class="text-dark custom-font-h5">Masaya Points</div>
                            </div>
                            <div class="position-relative discount-container">
                                <div class="fs-2 fw-bold text-dark theme">4000 - 10000</div>
                                <div class="position-absolute bottom-0 start-0">
                                    <div class="text-dark custom-font-h5">15% Bonus</div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center mb-2">
                                <img src="<?php echo e(asset('images/masayaPoints/masayaPoints.png')); ?>" class="img-fluid" ; style="max-height: 170px;" alt="Points">
                            </div>
                            <div class="position-absolute bottom-0 start-0 w-100">
                                <button class="w-100 py-1 custom-font-h5 bg-theme text-white">
                                    <span class="moneyPrice"><?php echo e($masaya->convert($value * 4000)); ?></span>
                                    <span class="epicPointsPrice d-none"><?php echo e(number_format(4000 * $epicPointValue)); ?> EPIC POINTS</span>
                                </button>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3 p-2">
                    <a href="/masayaPoints/checkout/11000?tid=<?php echo e($tid); ?>&type=<?php echo e($type); ?>" class="redirectLink" id="11000">
                        <div class="position-relative border bg-white shadow-s p-3 rounded overflow-hidden">
                            <div class="d-flex align-items-center gap-1">
                                <img src="<?php echo e(asset('images/masaya-favicon.png')); ?>" style="width:24px;" alt="">
                                <div class="text-dark custom-font-h5">Masaya Points</div>
                            </div>
                            <div class="position-relative discount-container">
                                <div class="fs-2 fw-bold text-dark theme"> > 10000</div>
                                <div class="position-absolute bottom-0 start-0">
                                    <div class="text-dark custom-font-h5">25% Bonus</div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center mb-2">
                                <img src="<?php echo e(asset('images/masayaPoints/masayaPoints.png')); ?>" class="img-fluid" ; style="max-height: 170px;" alt="Points">
                            </div>
                            <div class="position-absolute bottom-0 start-0 w-100">
                                <button class="w-100 py-1 custom-font-h5 bg-theme text-white">
                                    <span class="moneyPrice"><?php echo e($masaya->convert($value * 11000)); ?></span>
                                    <span class="epicPointsPrice d-none"><?php echo e(number_format(11000 * $epicPointValue)); ?> EPIC POINTS</span>
                                </button>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>


    <div class="offcanvas offcanvas-end custom-offcanvas" tabindex="-1" id="offCanvasMasayaPoints" aria-labelledby="offCanvasMasayaPointsLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title fs-2" id="offCanvasMasayaPointsLabel">Masaya Points</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="text-dark fs-5">
                Unlock the full potential of Masaya Points with these simple steps:
            </div>
            <div class="row py-5">
                <div class="col-2 px-1">
                    <img src="<?php echo e(asset('images/masayaPoints/1.jpeg')); ?>" class="rounded" alt="Coin">
                </div>
                <div class="col-10 px-1">
                    <div class="fs-2 text-dark fw-bold theme">Earn Points</div>
                    <p class="custom-font-h6">Accumulate points effortlessly through your bookings, referrals, or participation in special promotions.</p>
                </div>
                <div class="col-2 px-1 mt-5">
                    <img src="<?php echo e(asset('images/masayaPoints/2.jpeg')); ?>" class="rounded" alt="Coin">
                </div>
                <div class="col-10 px-1 mt-5">
                    <div class="fs-2 text-dark fw-bold theme">Buy Points</div>
                    <p class="custom-font-h6">Running low? Purchase additional points anytime to enhance your travel experiences or secure that perfect service.</p>
                </div>
                <div class="col-2 px-1 mt-5">
                    <img src="<?php echo e(asset('images/masayaPoints/3.jpeg')); ?>" class="rounded" alt="Coin">
                </div>
                <div class="col-10 px-1 mt-5">
                    <div class="fs-2 text-dark fw-bold theme">Use Points</div>
                    <p class="custom-font-h6">Redeem your points for a variety of exciting options like booking hotels, purchasing tour tickets, or accessing other premium services.</p>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customPageJS'); ?>
    <script>
        var tid = "<?php echo $tid; ?>";
        var type = "<?php echo $type; ?>";

        function updatePriceDisplay() {
            const moneyPrices = document.querySelectorAll('.moneyPrice');
            const epicPointsPrices = document.querySelectorAll('.epicPointsPrice');
            const redirectLink = document.querySelectorAll('.redirectLink');
            const hash = window.location.hash;

            document.getElementById('moneyBtn').classList.remove('active');
            document.getElementById('epicPointsBtn').classList.remove('active');

            if (hash === '#epicPoints') {
                moneyPrices.forEach(price => price.classList.add('d-none'));
                epicPointsPrices.forEach(price => price.classList.remove('d-none'));
                document.getElementById('epicPointsBtn').classList.add('active');
                redirectLink.forEach(link => link.href = '/masayaPoints/checkout/' + link.id + '/?mop=epic&tid=' + tid + '&type=' + type)
            } else {
                moneyPrices.forEach(price => price.classList.remove('d-none'));
                epicPointsPrices.forEach(price => price.classList.add('d-none'));
                document.getElementById('moneyBtn').classList.add('active');
                redirectLink.forEach(link => link.href = '/masayaPoints/checkout/' + link.id + '/?mop=money&tid=' + tid + '&type=' + type)
            }
        }


        document.getElementById('moneyBtn').addEventListener('click', () => {
            window.location.hash = 'money';
            updatePriceDisplay();
        });

        document.getElementById('epicPointsBtn').addEventListener('click', () => {
            window.location.hash = 'epicPoints';
            updatePriceDisplay();
        });

        window.addEventListener('load', updatePriceDisplay);
        window.addEventListener('hashchange', updatePriceDisplay);
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/masayaPoints/index.blade.php ENDPATH**/ ?>