<?php $__env->startSection('title', 'Masaya Trip - Membership'); ?>
<?php $__env->startSection('customPageCSS'); ?>
    <style>

        .hero {
            position: relative;
            height: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-bottom: 60px;

        }

        .hero-gradient {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .hero-video {
            position: relative;
            height: 70vh;
            /* Full viewport height */
            width: 100%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-video video {
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .hero-carousel {
            height: 70vh;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }


        .hero-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: absolute;
            z-index: 5;
            max-width: 720px;
        }


        .customSearch label {
            font-size: 15px;

        }

        .customSearch span {
            font-size: 15px;
        }


        @media (min-width: 992px) {

            .hero {
                position: relative;
                height: 70vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                width: 100%;
                margin-bottom: 120px;

            }

        }


        .hotel-custom-dropdown input {
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .hotel-custom-dropdown input:focus {
            border: 0px solid;
            outline: none;

        }


        .destination-card-content h1 {
            font-size: 42px;
        }


        @media (max-width: 768px) {
            .destination-card {
                height: 20rem;
            }

            .destination-description {
                bottom: 5%;
            }


        }

        @media (max-width: 425px) {

            .destination-card-content h1 {
                font-size: 32px;
            }

        }


        .destination-card:hover .destination-description {
            bottom: 5%;
        }

        .destination-card:hover .destination-backdrop {
            backdrop-filter: blur(5px);
        }


        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00;
        }


        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }

            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }


        #hotel-list .list-item:last-child {
            border-bottom: none !important;

        }

        .hero {
            height: 45vh;
            margin-bottom: unset;
        }

        .nav-tabs{
            margin-bottom: 20px 
            !important;
        }
        .nav-tabs > li.nav-item button {
            color: #f693e4 !important;
            border-radius: 10px;
            padding: 15px;
            margin: 0;
            line-height: inherit;
            border: 0 !important;
            display: inline-block;
            width: 100%;
        }

        .nav-tabs > li.nav-item button {
            text-transform: uppercase;
            font-weight: 500;
        }

        .nav-tabs > li.nav-item button.active {
            color: #f614cd !important;
            background: #ffffff;
            text-decoration: underline;
        }


        .nav-tabs > li.nav-item button.active:hover {
            color: #f614cd !important;
            background: #ffffff;
            text-decoration: underline;
        }

        .nav-tabs > li.nav-item button:hover {
            color: #f614cd !important;
            background: #ffffff;
            text-decoration: underline;
        }

        .nav-tabs > li.nav-item button i {
            color: inherit !important;
        }

        .nav-tabs > li.nav-item button.active i {
            color: #f614cd;
        }


        .nav-tabs > li.nav-item button:hover i {
            color: #f614cd;
        }

    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    

    <div class="hero">
        <div class="hero-video">
            <?php if(!empty($banners) && count($banners)): ?>
                <?php if($banners[0]['banner'] == 'video'): ?>
                    <video autoplay muted loop id="vid">
                        <source src="<?php echo e(Storage::url($banners[0]['path'])); ?>" type="video/mp4">
                    </video>
                <?php else: ?>
                    <div id="heroCarousel" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="carousel-item " data-bs-interval="5000">
                                    <div class="hero-carousel"
                                         style="background-image: url('https://images.squarespace-cdn.com/content/v1/569e766e69492e9dd5373ef6/1462270073092-BDJLTMJTG5ULR05OUJMI/paris-alexander--web_25.jpg?format=1500w');">
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <video autoplay muted loop id="vid">
                    <source src="<?php echo e(asset('customer/images/tour.mp4')); ?>" type="video/mp4">
                </video>

            <?php endif; ?>

            <div class="hero-gradient"></div>
            <div style="width: 100%; height: 100%; max-width: unset;align-items: start; justify-content: end"
                 class=" hero-content tw-flex tw-items-end py-8">
                <div class="container">
                    <div class="fs-1 text-white ">
                        <?php echo e(config('app.name')); ?> Gift Voucher
                    </div>
                    <div class="text-white">
                        Give an easy, fun, and meaningful gift that can be used for various <?php echo e(config('app.name')); ?>

                        products.
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="container pb-8">
        <div class="row pt-8">
            <div class="col msytrpgvov2-usp-header">
                <h2>Why Choose <?php echo e(config('app.name')); ?> Gift Voucher?</h2>
                <div class="msytrpgvov2-usp-header__content">
                    <p>- Because it’s fun and easy. For you and for them. -</p>
                </div>
            </div>
        </div>
        <?php
            $details = [
                [
                   'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2020/02/10/1581324655800-53efa78d8ef57ba4b140fbc4551be472.svg?tr=q-75',
                   'title' => 'A Practical Gift',
                   'description' => 'Give your loved ones extra discounts for various products like Tours, Hotel, Tours + Hotel, and Dining.'
                ],
                 [
                   'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2020/02/10/1581334282482-9c31ef4fc7cd12ae24b71f0802f502b0.svg?tr=q-75',
                   'title' => 'Customizable Amount',
                   'description' => 'Pick your desired voucher value, from anywhere between PHP300 to PHP10,000.'
                ],
                 [
                   'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2020/02/10/1581334289461-0443325fb1db4f051f4b241f6fe67c3d.svg?tr=q-75',
                   'title' => 'Easy Delivery',
                   'description' => 'Send your gift voucher via email for quick delivery, or print it yourself to give in person.'
                ]
            ]
        ?>
        <div class="row msytrpgvov2-usp__container">
            <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4 mb-4">
                    <div class="msytrpgvov2-usp-item">
                        <img src="<?php echo e($detail['image']); ?>">
                        <h4><?php echo e($detail['title']); ?></h4>
                        <p><?php echo e($detail['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="msytrpgvov2-teaser">
            <div class="col text-center">
                <div class="tw-mx-auto position-relative">
                    <img src="<?php echo e(asset('images/landingAssets/epicBanner.jpg')); ?>" class="msytrpgvov2-teaser__cover reward-banner" alt="epic rewards banner">
                    <div class="position-absolute text-white top-0 right-0 left-0 w-100  h-100 d-flex justify-content-center align-items-center" style="background-image: linear-gradient(rgba(104, 113, 118, 0.6), rgba(104, 113, 118, 0.6))">
                        <div class="msytrpgvov2-teaser__content">
                            <h2 class="msytrpgvov2-teaser__title"><?php echo e(config('app.name')); ?> Gift Voucher for Business</h2>
                            <p>Reward your customers and employees with a simple yet meaningful gift they’ll love.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 text-center">
                <h2 class="msytrpgvo-contentUse-title"> Using <?php echo e(config('app.name')); ?> Gift Voucher</h2>
            </div>
            <?php
                $links = [
                    ['link'=> '/gift-voucher#important-information', 'label' => 'Important Information'],
                    ['link'=> '/gift-voucher#how-to-use', 'label' => 'How to use'],
                ];
                $vouchers = [
                    ['title' => 'Voucher Expires','description' => 'Within 1 year'],
                    ['title' => 'Voucher Is Valid For','description' => 'Tours, Hotel, Tours + Hotel, and Dining'],
                    ['title' => 'Voucher Is Limited For','description' => 'One-time usage only'],
                ];
            ?>
            <div class="col-12">
                <div class="row d-flex justify-content-center">
                    <ul class="nav nav-tabs d-flex flex-row justify-content-center" id="myTab" role="tablist">
                        <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="nav-item msytrp-tab__btn" role="presentation">
                                <button class="nav-link <?php echo e($index === 0 ? 'active' : ''); ?>" id="<?php echo e(\Illuminate\Support\Str::slug($link['label'])); ?>-tab" data-bs-toggle="tab" data-bs-target="#<?php echo e(\Illuminate\Support\Str::slug($link['label'])); ?>" type="button" role="tab" aria-controls="<?php echo e(\Illuminate\Support\Str::slug($link['label'])); ?>" aria-selected="true">
                                    <span><?php echo e($link['label']); ?></span>
                                </button>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <hr style="width: 70%;">
                </div>
                <div class="tab-content " id="myTabContent">
                    <div class="tab-pane show active" id="important-information" role="tabpanel" aria-labelledby="important-information">
                        <div class="p-3 tw-rounded">
                            <div class="msytrpgvo-bound-container">
                                <?php $__currentLoopData = $vouchers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="msytrpgvo-bound">
                                        <div class="msytrpgvo-bound-icon">
                                            <img src="https://ik.imagekit.io/tvlk/image/imageResource/2019/04/05/1554455540817-16c336ce5b0ff8b36ba9c95bc1379f96.png?tr=q-75" class="img-fluid">
                                        </div>
                                        <div class="msytrpgvo-bound-text">
                                            <div class="msytrpgvo-bound-title"><?php echo e($voucher['title']); ?></div>
                                            <div><span class="msytrpgvo-bound-span"><?php echo e($voucher['description']); ?></span></div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <div class="simple-text" data-name="masya-gift-voucher-terms">
                                <div class="simple-text-p">
                                    <ol>
                                        <li><?php echo e(config('app.name')); ?> Gift Voucher (hereinafter shall be referred to as “<strong>Voucher</strong>”) is an electronic voucher in the form of a unique electronic code with a certain nominal value issued by <?php echo e(config('app.name')); ?> with local currency and can be used by user(s) to transact on the <?php echo e(config('app.name')); ?> platform within the specified territory.</li>
                                        <li>Valid for <strong>Tours, Hotel, Tours + Hotel, and Dining products</strong>. <?php echo e(config('app.name')); ?> reserves the right to change the products eligible for Voucher redemption.</li>
                                        <li>Users must be logged in to redeem the Voucher. Then Voucher code must be entered during the order process to apply the discount.</li>
                                        <li>Each Voucher code can be used only (<strong>once</strong>) and requires a transaction value higher than its nominal value. If the transaction value is lower than the Voucher's nominal value, the remaining balance is (non-refundable).</li>
                                        <li>Multiple Voucher codes can be used in one booking or separate bookings. Vouchers can be combined with other promotions.</li>
                                        <li>Vouchers cannot be used for add-ons (e.g., insurance, extra baggage), reschedule fees, installment fees, or other extra charges.</li>
                                        <li>Valid for all available payment methods.</li>
                                        <li>Each Voucher is valid from its issuance date until its expiration date, with a maximum validity of (one) year.</li>
                                        <li>Expired Vouchers cannot be extended or renewed.</li>
                                        <li>Used Vouchers are non-refundable and non-reschedulable, except for involuntary cases (e.g., airline flight cancellations).</li>
                                        <li>Vouchers cannot be exchanged for cash.</li>
                                        <li>Users earn <?php echo e(config('app.name')); ?> Points based on the discounted price unless combined with other promos.</li>
                                        <li><?php echo e(config('app.name')); ?> reserves the right to modify the terms and conditions of the Voucher. Any unauthorized selling/buying of Vouchers outside <?php echo e(config('app.name')); ?> or authorized partners is considered user negligence.</li>
                                        <li><?php echo e(config('app.name')); ?> has the right to reject or cancel bookings using the Voucher at its sole discretion. The reasons for rejection or cancellation may include but are not limited to:
                                            <div class="row terms-section">
                                                <p>Violation of terms and conditions.</p>
                                                <p>Trade/economic sanctions, embargoes, or regulatory prohibitions.</p>
                                                <p>Fraud, theft, or suspicion of criminal activity.</p>
                                                <p>Suspicious ordering or unavailabipty of services.</p>
                                                <p>Providing inaccurate or misleading information.</p>
                                                <p>Credit card transaction issues.</p>
                                                <p>Inappropriate behavior, threats, or communication issues.</p>
                                                <p>History of violating <?php echo e(config('app.name')); ?> terms.</p>
                                                <p>Being on government or international watch psts.</p>
                                            </div>
                                        </li>
                                        <li>Users removed from <?php echo e(config('app.name')); ?> platform ("<strong>Removed Users</strong>") may not use the platform under another name or account.</li>
                                        <li><?php echo e(config('app.name')); ?> may cancel or reject reservations in case of a "<strong>Real Mistake</strong>," such as an incorrect price listing. Refunds will be provided without additional charges in the event of a Real Mistake.</li>
                                        <li>More details can be found at <a style="font-family: 'Godwit', sans-serif !important; color: #f614cd" href="https://www.<?php echo e(config('app.name')); ?>.com/en-id/help/gift-voucher"><?php echo e(config('app.name')); ?> Gift Voucher Help Page</a>.</li>
                                    </ol>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="how-to-use" role="tabpanel" aria-labelledby="how-to-use">
                        <?php
                            $steps = [
                                [
                                'number' => 1,
                                'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2019/02/05/1549397591305-8986f63abf91418491f723940bb9229e.png?tr=q-75,w-386',
                                'title' => 'Choose Product',
                                'description' => 'Log in/register on Masaya Trip Inc. site or App and choose a product.'
                                ],
                                [
                                'number' => 2,
                                'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2019/02/05/1549397594597-17eb2c9749b0b357315016a8849adef7.png?tr=q-75,w-386',
                                'title' => 'Complete Details',
                                'description' => 'Fill in the booking form, review and make sure your details are correct.'
                                ],
                                [
                                'number' => 3,
                                'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2019/02/05/1549397597664-a84b7710110945abbe687dce81c0c7ed.png?tr=q-75,w-386',
                                'title' => 'Proceed to Payment',
                                'description' => 'Continue to payment page and choose the payment method you prefer.'
                                ],      
                                [
                                'number' => 4,
                                'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2019/02/05/1549397600898-813db6b7f7e22faa5a5ad354f28c8e09.png?tr=q-75,w-386',
                                'title' => 'Enter Gift Voucher Code',
                                'description' => 'After selecting payment method, enter and apply the gift voucher code on “Coupon” section.'
                                ],
                                [
                                'number' => 5,
                                'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2019/02/05/1549397604776-ce246a5731eda7d189615b62122a2543.png?tr=q-75,w-386',
                                'title' => 'Complete Payment',
                                'description' => 'Click/tap Pay to complete your transaction.'
                                ]
                            ]
                        ?>
                        <div>
                            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="featureStep">
                                    <div class="row flex">
                                        <div class="col-5 featureStep-col1">
                                            <img src="<?php echo e($step['image']); ?>" class="img-fluid" style="width:100%">
                                        </div>

                                        <div class="col-6 featureStep-col2">
                                            <div class="featureStep-content" data-step="<?php echo e($step['number']); ?>">
                                                <h3><?php echo e($step['title']); ?></h3>
                                                <p class="fw-medium"><?php echo e($step['description']); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/GiftVoucher/resources/views/index.blade.php ENDPATH**/ ?>