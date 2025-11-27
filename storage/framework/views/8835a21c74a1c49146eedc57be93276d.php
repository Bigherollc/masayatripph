<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Profile'); ?>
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

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <section class="trending pt-0">
        <div class="container ">
            <div class="row ">
                <div class="col">
                    <a href="/membership/my-account" class="tw-text-pink-400 tw-underline"><i class="fa fa-arrow-left"></i> Account overview</a>
                </div>
            </div>
            <div class="row tw-pt-8">
                <div class="col">
                    <div class="mb-1 fs-3"><?php echo e($masaya->translate('Your profile')); ?></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3  pt-2">
                    <div id="profile" class="px-4 py-3"
                         style="border-left: 5px #F614CD solid; background-color: rgba(246, 20, 205, 0.1);">
                        <a href="#containerProfile" id="profileBtn">
                            Profile
                        </a>
                    </div>
                    <div id="masayaPoints" class="px-4 py-3">
                        <a href="#containerMasayaPoints" id="masayaPointsBtn">
                            Masaya Points
                        </a>
                    </div>
                    <div id="customPassword" class="px-4 py-3">
                        <a href="#containerPassword" id="passwordBtn">
                            Password
                        </a>
                    </div>
                </div>
                <div class="col-md-9 tw-pl-6">
                    <?php if(session('response') !== null): ?>
                        <?php if(session('response')['message'] != 'Validation Error'): ?>
                            <div class="alert alert-success mb-5 pt-2 pb-2 bg-theme px-5 py-2 text-white rounded"
                                 role="alert">
                                <i data-feather="info" class="align-self-center menu-icon "></i>
                                <?php echo e(session('response')['message']); ?>

                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger mb-5 pb-2 pt-2 px-5 py-2 rounded" role="alert">
                                <i data-feather="info" class="align-self-center menu-icon"></i> <span
                                    class="font-weight-bold"><?php echo e($masaya->translate("Can't submit, please check the following error(s) first:")); ?></span><br>
                                <ul>
                                    <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li> <?php echo e($error[0]); ?></li><br>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <div id="#containerProfile">
                        <?php echo $__env->make('customer.profile.profile', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                    <div id="#containerMasayaPoints" class="d-none pt-2 p-5">
                        <div class="row gy-4">
                            <div class="col-12">
                                <div
                                    class=" border rounded d-flex flex-column flex-lg-row gap-3 align-items-lg-center justify-content-between">
                                    <div class="p-4 py-lg-6">
                                        <div class="fs-4 lh-1 text-dark"><?php echo e($masaya->translate('Masaya Points')); ?></div>
                                        <div
                                            class="mb-3 custom-font-h6 opacity-50"><?php echo e($masaya->translate('Your Rewards Balance')); ?></div>
                                        <div class="fs-2 fw-bold theme mb-5" style="z-index: 10">
                                            <?php echo e(!empty($profile['masaya_points']) ? number_format($profile['masaya_points'][0]['masayaPoints']) : 0); ?>

                                            <?php echo e($masaya->translate('Points')); ?></div>
                                        <a href="/masayaPoints"
                                           class="nir-btn w-100 float-left"><?php echo e($masaya->translate('Buy Masaya Points')); ?></a>
                                    </div>
                                    <img class="d-none d-md-block" src="<?php echo e(asset('images/pointsSvg/bookNow.svg')); ?>"
                                         style="width: 18rem;" alt="">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="border rounded d-flex flex-column flex-lg-row gap-3 align-items-lg-center">
                                    <img src="<?php echo e(asset('images/pointsSvg/bookHotel.svg')); ?>" style="width: 18rem;"
                                         alt="">

                                    <div class="p-4 py-lg-6">
                                        <div
                                            class="fs-4 lh-1 text-dark"><?php echo e($masaya->translate('Earn Masaya Points')); ?></div>
                                        <div class="mb-3 custom-font-h6 opacity-50">
                                            <?php echo e($masaya->translate('Book a Hotel, Earn Rewards!')); ?>

                                        </div>

                                        <p class="pb-3">
                                            <?php echo e($masaya->translate('Earn Masaya Points by booking your next stay at any of our partner hotels. The more you stay, the more points you earn!')); ?></p>

                                        <a href="/"
                                           class="bg-theme px-5 py-2 text-white rounded"><?php echo e($masaya->translate('Book a Hotel')); ?></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="border rounded d-flex flex-column flex-lg-row gap-3 align-items-lg-center">
                                    <img src="<?php echo e(asset('images/pointsSvg/stay.svg')); ?>" style="width: 18rem;" alt="">
                                    <div class="p-4 py-lg-6">
                                        <div
                                            class="fs-4 lh-1 text-dark"><?php echo e($masaya->translate('Stay and Collect')); ?></div>
                                        <div class="mb-3 custom-font-h6 opacity-50">
                                            <?php echo e($masaya->translate('Maximize Your Rewards')); ?>

                                        </div>
                                        <p class="pb-3">
                                            <?php echo e($masaya->translate('Enjoy a relaxing stay at our partner hotels and earn Masaya Points with every booking. Use your points for exciting rewards!')); ?>

                                        </p>
                                        <a href="<?php echo e(Module::has('Hotels') ? '/hotels' : '/listHotel'); ?>"
                                           class="bg-theme px-5 py-2 text-white rounded"><?php echo e($masaya->translate('Partner Hotels')); ?></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="#containerPassword" class="d-none">
                        <div class="row">
                            <div class="col-12">
                                <div class="px-5 rounded">
                                    <div class="p-3">
                                        <div class="fs-3 text-dark">
                                            <?php echo e($masaya->translate('Change Password')); ?>

                                        </div>
                                        <p style="max-width: 40rem">
                                            <?php echo e($masaya->translate("For your security, it's recommended to change your password regularly. Update your password now to ensure your account remains protected.")); ?>

                                        </p>
                                        <form
                                            action="/profile/changePassword/<?php echo e(Crypt::encryptString($profile['id'])); ?>"
                                            id="changePasswordForm" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <div class="row justity-content-center tw-pt-12">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label
                                                            for="oldPassword"><?php echo e($masaya->translate('Old Password')); ?></label>
                                                        <input type="password" name="oldPassword" class="form-control"
                                                               id="oldPassword" value="" required>
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label
                                                            for="newPassword"><?php echo e($masaya->translate('New Password')); ?></label>
                                                        <input type="password" name="newPassword" class="form-control"
                                                               id="newPassword" value="" required>
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label
                                                            for="confirmPassword"><?php echo e($masaya->translate('Confirm Password')); ?></label>
                                                        <input type="password" name="confirmPassword"
                                                               class="form-control"
                                                               id="confirmPassword" value="" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="float-end">
                                                <button class="nir-btn w-100"
                                                        id="btnChangePassword"><?php echo e($masaya->translate('Change Password')); ?></button>
                                            </div>
                                        </form>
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
    <script>
        $('#btnUpdateProfile').on('click', function () {
            document.getElementById('formProfile').submit()
        })
        $('#btnChangePassword').on('click', function () {
            document.getElementById('changePasswordForm').submit()
        })
    </script>

    <script>
        document.getElementById("profileBtn").addEventListener("click", function () {
            showProfile();
        });
        document.getElementById("masayaPointsBtn").addEventListener("click", function () {
            showMasayaPoints()
        });
        document.getElementById("passwordBtn").addEventListener("click", function () {
            showPassword();
        });

        function showProfile() {
            document.getElementById("#containerProfile").classList.remove("d-none");
            document.getElementById("#containerMasayaPoints").classList.add("d-none");
            document.getElementById("#containerPassword").classList.add("d-none");


            document.getElementById("profile").style.borderLeft = "5px #F614CD solid";
            document.getElementById("profile").style.backgroundColor = "rgba(246, 20, 205, 0.1)";
            document.getElementById("masayaPoints").style.borderLeft = "none";
            document.getElementById("masayaPoints").style.backgroundColor = "transparent";
            document.getElementById("customPassword").style.borderLeft = "none";
            document.getElementById("customPassword").style.backgroundColor = "transparent";
        }

        function showMasayaPoints() {
            document.getElementById("#containerMasayaPoints").classList.remove("d-none");
            document.getElementById("#containerProfile").classList.add("d-none");
            document.getElementById("#containerPassword").classList.add("d-none");

            document.getElementById("masayaPoints").style.borderLeft = "5px #F614CD solid";
            document.getElementById("masayaPoints").style.backgroundColor = "rgba(246, 20, 205, 0.1)";
            document.getElementById("profile").style.borderLeft = "none";
            document.getElementById("profile").style.backgroundColor = "transparent";
            document.getElementById("customPassword").style.borderLeft = "none";
            document.getElementById("customPassword").style.backgroundColor = "transparent";
        }

        function showPassword() {
            document.getElementById("#containerPassword").classList.remove("d-none");
            document.getElementById("#containerMasayaPoints").classList.add("d-none");
            document.getElementById("#containerProfile").classList.add("d-none");

            document.getElementById("customPassword").style.borderLeft = "5px #F614CD solid";
            document.getElementById("customPassword").style.backgroundColor = "rgba(246, 20, 205, 0.1)";
            document.getElementById("masayaPoints").style.borderLeft = "none";
            document.getElementById("masayaPoints").style.backgroundColor = "transparent";
            document.getElementById("profile").style.borderLeft = "none";
            document.getElementById("profile").style.backgroundColor = "transparent";
        }
    </script>
    <script>
        window.onload = function () {
            if (window.location.hash == '#containerProfile') {
                showProfile();
            } else if (window.location.hash == '#containerMasayaPoints') {
                showMasayaPoints()
            } else if (window.location.hash == '#containerPassword') {
                showPassword()
            }
        };
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/profile/index.blade.php ENDPATH**/ ?>