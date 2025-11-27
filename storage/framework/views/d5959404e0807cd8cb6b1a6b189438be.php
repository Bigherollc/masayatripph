<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Voucher Checkout'); ?>
<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }
         .cover-image-main {
            height: 10rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .cover-image {
            height: 100%;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        
        .main {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-grow: 1;
            text-align: center;
            padding: 1rem;
        }

        .icon {
            width: 4rem;
            height: 4rem;
            color: #10b981;
        }

        .button {
            margin-top: 1.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 2.5rem;
            padding: 0 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #fff;
            background-color: #2563eb;
            border-radius: 0.375rem;
            text-decoration: none;
        }

        .button:hover {
            background-color: #1d4ed8;
        }

        .details {
            margin-top: 1.5rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
            padding: 1rem;
            width: 100%;
            max-width: 24rem;
        }

        .details div {
            display: flex;
            justify-content: space-between;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .details div:first-child {
            margin-top: 0;
        }
    </style>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-dining'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <?php
        $transactionDate = \Carbon\Carbon::parse($transactionDetails->updated_at)->format('F d, Y h:i A');
        $amountPaid = strtolower($transactionDetails->paymentMethod) === 'masaya points'
        ? $transactionDetails->amountPaid . ' masaya points'
        : (strtolower($transactionDetails->currency) === 'php'
            ? '₱' . number_format($transactionDetails->amountPaid, 2)
            : $transactionDetails->currency . ' ' . number_format($transactionDetails->amountPaid, 2));
    ?>
    <section class="trending pt-4 pb-0">
        <div class="container">
            <div id="dining-app">
                <div class="row">
                    <main class="main mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M9 12l2 2 4-4" />
                        </svg>
                        <h3 class="text-2xl font-semibold">Payment Successful</h3>
                        <p class="mt-2 text-gray-500">Thank you <?php echo e(auth()->user()->firstName); ?> for your purchase!</p>
                        <div class="details">
                            <div>
                                <span>Restaurant:</span>
                                <span class="font-medium"><?php echo e($transaction->userVouchers->first()->voucherRestaurant->restaurant->name); ?></span>
                            </div>
                            <div>
                                <span>Voucher:</span>
                                <span class="font-medium"><?php echo e($transaction->userVouchers->first()->voucherRestaurant->name); ?></span>
                            </div>
                            <div>
                                <span>Discount:</span>
                                <span class="font-medium"><?php echo e($transaction->userVouchers->first()->discount); ?></span>
                            </div>
                            <div>
                                <span>Amount Paid:</span>
                                <span class="font-medium"><?php echo e($amountPaid ?? '-'); ?></span>
                            </div>
                            <div>
                                <span>Date & Time:</span>
                                <span class="font-medium"><?php echo e($transactionDate); ?></span>
                            </div>
                            <div>
                                <span>Reference Number:</span>
                                <span class="font-medium"><?php echo e($transactionDetails->transactionNumber); ?></span>
                            </div>
                        </div>
                        <a href="/membership/my-account#dining-vouchers" class="button">View Vouchers</a>
                    </main>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/js/app.js'], 'build-dining'); ?>
    <script>
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('hotels::layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dining/resources/views/client/payment-success.blade.php ENDPATH**/ ?>