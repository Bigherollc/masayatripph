<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Tour Checkout'); ?>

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
    </style>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-tours'); ?>
   <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-checkout'); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <?php
        $translations = [
            'checkout' => $masaya->translateVue('Checkout'),
            'non_cancelation' => $masaya->translateVue('Non-cancelation'),
            'non_cancelation_policy'  =>  $masaya->translateVue('Vouchers are non-cancellable and non-refundable. Please ensure that all details are correct before completing your purchase.'),
        ];
        $trans =  json_decode($transaction)

    ?>
    <section class="trending pt-4 pb-0 bg-grey">
        <div class="container" id="app-tours">
            <div class="row">
                <?php
                    $membershipDiscount = Auth::check() && Auth::user()->hasMembership() ? 10 : 0;
                ?>

                <div class="col-lg-7 mb-4" >
                    <tour-checkout
                    :transaction-id="<?php echo e(json_encode(\Illuminate\Support\Facades\Crypt::decryptString($trans->id))); ?>"
                    :id="'<?php echo e($id); ?>'"
                    :authenticated="<?php echo e(auth()->check() ? 1 : 0); ?>"
                    :translations="<?php echo e(json_encode($translations)); ?>"
                    :currency="<?php echo e(json_encode(session('currency') ?? 'PHP')); ?>"
                    :user="<?php echo e(json_encode(auth()->user())); ?>"
                    >
                        <template #payment-option>
                            <div id="checkout-app">
                                <payment-checkout
                                    ref="paymentCheckout"
                                    :membership-discount="<?php echo e(json_encode($membershipDiscount)); ?>"
                                    :amount="<?php echo e(json_encode($trans->total_price)); ?>"
                                    :masaya-amount="<?php echo e((int) $masayaPoints); ?>"
                                    :currency="<?php echo e(json_encode(session('currency') ?? 'PHP')); ?>"
                                    :order-id="<?php echo e(json_encode(\Illuminate\Support\Str::random(12))); ?>"
                                    :merchant-order-id="<?php echo e(json_encode(now())); ?>"
                                    :success-url="/membership/my-account"
                                    :transaction-id="<?php echo e(json_encode(\Illuminate\Support\Facades\Crypt::decryptString($trans->id))); ?>"
                                    :payment-methods="<?php echo e(json_encode($payment_methods)); ?>"
                                    :membership-discount=<?php echo e($membershipDiscount); ?>

                                />
                            </div>
                        </template>
                    </tour-checkout>
                </div>

                <div class="col-lg-5 mb-4 ps-ld-4">

                    <tour-checkout-detail
                        :masayaPrice="<?php echo e((int) $masayaPoints); ?>"
                        :id="'<?php echo e($id); ?>'"
                        :authenticated="<?php echo e(auth()->check() ? 1 : 0); ?>"
                        :translations="<?php echo e(json_encode($translations)); ?>"
                        :currency="<?php echo e(json_encode(session('currency') ?? 'PHP')); ?>"
                        :membership-discount="<?php echo e($membershipDiscount); ?>"/>

                </div>
            </div>
        </div>
    </section>

    <?php echo $__env->make('masayapoints::partials.insufficient', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>
    <?php echo e(module_vite('build-tours', 'resources/assets/js/app.js')); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/js/app.js'], 'build-checkout'); ?>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('hotels::layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Tours/resources/views/checkout.blade.php ENDPATH**/ ?>