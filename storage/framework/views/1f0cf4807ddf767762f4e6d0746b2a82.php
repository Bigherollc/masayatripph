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
    </style>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-dining'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-checkout'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <?php
        $translations = [
            'checkout' => $masaya->translateVue('Checkout'),
            'non_cancelation' => $masaya->translateVue('Non-cancelation'),
            'non_cancelation_policy'  =>  $masaya->translateVue('Vouchers are non-cancellable and non-refundable. Please ensure that all details are correct before completing your purchase.'),
        ];
        $trans = json_decode($transaction);
        $voucher = json_decode($voucher_restaurant);
    ?>
    <section class="trending pt-4 pb-0 bg-grey">
        <div class="container">
            <div id="dining-app">
                <div class="row">
                    <div class="col-lg-7 mb-4" >
                        <checkout
                            :translations="<?php echo e(json_encode($translations)); ?>"
                            :transaction="<?php echo e(json_encode($transaction)); ?>"
                            currency="<?php echo e($currency); ?>"

                            :authenticated="<?php echo e(auth()->check() ? 1 : 0); ?>"
                            :payment_gateways="<?php echo e($payment_gateways); ?>"
                            :auth="<?php echo e(json_encode($user)); ?>"
                        >
                            <template #payment-option>
                                <div id="checkout-app">
                                    <payment-checkout
                                        :masaya-purchase-ratio="<?php echo e(json_encode($masayaPurchaseRatio)); ?>"
                                        :amount="<?php echo e(json_encode($trans->totalPrice)); ?>"
                                        :masaya-amount="<?php echo e(json_encode($masaya_points)); ?>"
                                        currency="<?php echo e($currency); ?>"

                                        :order-id="<?php echo e(json_encode(\Illuminate\Support\Str::random(12))); ?>"
                                        :merchant-order-id="<?php echo e(json_encode(now())); ?>"
                                        :transaction-id="<?php echo e(json_encode($trans->id)); ?>"
                                        :payment-methods="<?php echo e(json_encode($payment_methods)); ?>"
                                        :membership-discount=<?php echo e($membershipDiscount); ?>

                                        booking-type="dining"
                                    />
                                </div>
                            </template>
                        </checkout>
                    </div>
                    <div class="col-lg-5 mb-4 ps-ld-4">
                        <checkout-detail
                            :membership-discount="<?php echo e($membershipDiscount); ?>"
                            :transaction="<?php echo e(json_encode($transaction)); ?>"
                            :user_voucher="<?php echo e(json_encode($user_voucher)); ?>"
                            :voucher_restaurant="<?php echo e(json_encode($voucher_restaurant)); ?>"
                            :restaurant="<?php echo e(json_encode($restaurant)); ?>"
                            
                            :restaurant_images="<?php echo e(json_encode($restaurant_images)); ?>"
                            :masaya_points="<?php echo e(json_encode($masaya_points)); ?>"
                            :translations="<?php echo e(json_encode($translations)); ?>"
                            currency="<?php echo e($currency); ?>"

                        />
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php echo $__env->make('masayapoints::partials.insufficient', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>
     <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/js/app.js'], 'build-dining'); ?>
     <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/js/app.js'], 'build-checkout'); ?>
    <script>
        window.addEventListener("load", (e) => {
            localStorage.removeItem('totalDiscount')
            localStorage.removeItem('totalVoucher')
        })

        window.addEventListener('DOMContentLoaded', function () {
            const content = document.getElementById('booking-content');
            const labelWrapper = document.getElementById('booking-toggle-label-wrapper');

            if (content.scrollHeight > content.clientHeight) {
                labelWrapper.classList.add('show');
            }
        });

        let hasAppliedDiscount = false;

        window.addEventListener('checkoutUpdated', function(event) {
            if (hasAppliedDiscount || event.detail.key !== 'totalDiscount') return;

                const element = document.getElementById("total_price");
                const masayaElement = document.getElementById("masaya_point");
                const masayaValue = parseFloat(localStorage.getItem('discountedMasaya'));
                console.log(masayaValue, 'masaya')

                const rawText = element.textContent || '';
                const numericValue = parseFloat(rawText.replace(/[^\d.-]/g, ''));

                const discount = parseFloat(localStorage.getItem('totalDiscount'));
                const currencyMatch = rawText.match(/[^0-9.,\s-]+/);
                const currencySymbol = currencyMatch ? currencyMatch[0] : '';

                if (!isNaN(discount)) {
                    element.textContent = currencySymbol + '' +(numericValue - discount).toFixed(2);
                    hasAppliedDiscount = true;
                }

                masayaElement.textContent = `${masayaValue} Masaya Points`;
        });
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('hotels::layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dining/resources/views/client/checkout.blade.php ENDPATH**/ ?>