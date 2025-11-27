<?php $masaya = app('App\Services\MasayaServices'); ?>

<style>
    .customInput:focus {
        border: 1px solid #F614CD !important;
        outline: none;
    }

    .iti__country-list {
        display: flex;
        flex-direction: column;
        width: 280px;
        max-height: 500px;
        overflow-y: auto;
        font-size: 12px;
    }

    .iti__country-list .iti__country {
        display: flex;
        align-items: center;
        padding: 8px 10px;
    }

    .iti__country-list .iti__country:hover {
        background-color: #f1f1f1;
    }
</style>

<?php $__env->startPush('css'); ?>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/tl_PH/sdk.js#xfbml=1&version=v22.0&appId=1047230347222219"></script>
<?php $__env->stopPush(); ?>

<?php
    use Modules\GeneralSetting\Models\SocialLogin;

    // Fetch social login providers
    $socialLogins = SocialLogin::where('status', 1)->get();
?>

<div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="d-flex justify-content-end p-3 ">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4">
                <div class="d-flex flex-column justify-content-center align-items-center mb-5">
                    <div class="fs-3 fw-bold text-center text-dark">Register</div>
                    <p>Sign up to book all your services.</p>
                </div>
                
                <?php if(session('response') !== null): ?>
                    <?php if(session('response')['message'] != 'Registration Error' && session('response')['message'] != 'Error'): ?>
                        <div class="alert alert-success mb-5 pt-2 pb-2 theme rounded" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            <?php echo e(session('response')['message']); ?>

                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger mb-5 pb-2 pt-2 px-2 rounded" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon"></i>
                            <small class="font-weight-bold mb-2"><?php echo e($masaya->translate("Can't submit, please check the following error(s) first:")); ?></small><br>
                            <ul>
                                <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li> <small class="text-danger">- <?php echo e($error[0]); ?></small></li><br>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                
                <form action="/me/register" method="POST" id="formRegister">
                    <?php echo csrf_field(); ?>


                    <div class="row g-3">
                        
                        <div class="col-md-6 px-2">
                            <div class=" form-group">
                                <label for="firstName" class="mb-0 text-dark" style="font-size: 14px;">First
                                    Name <b class="text-danger">*</b></label>
                                <input type="text" name="firstName" class="form-control customInput" id="firstName" placeholder="First Name" value="<?php echo e(old('firstName')); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 px-2">
                            
                            <div class="form-group">
                                <label for="lastName" class="mb-0 text-dark" style="font-size: 14px;">Last
                                    Name <b class="text-danger">*</b></label>
                                <input type="text" name="lastName" class="form-control customInput" id="lastName" placeholder="Last Name" value="<?php echo e(old('lastName')); ?>" required>
                            </div>
                        </div>
                        <div class="col-12 px-2">
                            
                            <div class="form-group">
                                <label for="birthday" class="mb-0 text-dark" style="font-size: 14px;">Birthday
                                    <b class="text-danger">*</b></label>
                                <input type="date" name="birthday" class="form-control customInput" id="birthday" placeholder="Birthday" value="<?php echo e(old('birthday')); ?>" required>
                            </div>
                        </div>
                        <div class="col-12">
                            
                            <div class="form-group">
                                <label for="city" class="mb-0 text-dark" style="font-size: 14px;">City
                                    <b class="text-danger">*</b></label>
                                <input type="text" name="city" class="form-control customInput" id="city" placeholder="City" value="<?php echo e(old('city')); ?>" required>
                            </div>
                        </div>
                        <div class="col-12">
                            
                            <div class="form-group">
                                <label for="country" class="mb-0 text-dark" style="font-size: 14px;">Country <b class="text-danger">*</b></label>
                                <input type="text" list="ccountries" name="country" id="country" class="form-control customInput" id="country" placeholder="Country" value="<?php echo e(old('country')); ?>"
                                    required>
                                <datalist id="ccountries">
                                    <?php $__currentLoopData = $masaya->countries(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($country['name']); ?>"><?php echo e($country['name']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </datalist>
                            </div>
                        </div>
                        <div class="col-12">
                            
                            <div class="form-group">
                                <label for="email" class="mb-0 text-dark" style="font-size: 14px;">Email
                                    Address <b class="text-danger">*</b></label>
                                <input type="email" name="email" class="form-control customInput" id="emailRegister" placeholder="Email Address" value="<?php echo e(old('email')); ?>" required>
                            </div>
                        </div>
                        <div class="col-12">
                            
                            <div class="form-group d-flex flex-column">
                                <label for="mobileNumber" class="mb-0 text-dark" style="font-size: 14px;">Mobile
                                    No. <b class="text-danger">*</b></label>
                                <input type="hidden" id="countryCode" name="countryCode" value="+63">
                                <input type="hidden" id="code" name="code" value="ph">
                                <input type="text" name="mobileNumber" class="form-control customInput" id="mobileNumber" placeholder="Mobile No." value="<?php echo e(old('mobileNumber')); ?>" required>
                            </div>
                        </div>
                        <div class="col-12">
                            
                            <div class="form-group">
                                <label for="password" class="mb-0 text-dark" style="font-size: 14px;">Password <b class="text-danger">*</b></label>
                                <input type="password" name="password" class="form-control customInput" id="passwordRegister" placeholder="Password" value="<?php echo e(old('password')); ?>">
                            </div>
                        </div>
                        <div class="col-12">
                            
                            <div class="form-group">
                                <label for="password_confirmation" class="mb-0 text-dark" style="font-size: 14px;">Re-enter Password <b class="text-danger">*</b></label>
                                <input type="password" name="password_confirmation" class="form-control customInput" id="password_confirmation" placeholder="Re-enter Password"
                                    value="<?php echo e(old('password_confirmation')); ?>">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-2 d-flex">
                                <input type="checkbox" class="custom-control-input" id="tncRegister" name="tnc" required>
                                <label class="custom-control-label mb-0 ms-1 lh-1" for="tnc" style="font-size: 14px;">I have read and
                                    accept the
                                    <a href="/terms-and-conditions" target="_blank" class="theme">Terms</a>
                                    and <a href="/privacy-policy" target="_blank" class="theme">Privacy Policy</a>?</label>
                            </div>
                            <small id="tncRegisterError" hidden style="color: red">You must agree to the terms and privacy policy to register.</small>
                        </div>
                        <div class="col-12 mt-5">
                            <div class="comment-btn mb-2 pb-2 text-center border-b">
                                <button type="submit" class="nir-btn w-100" onclick="submitRegister()">Register</button>
                            </div>
                        </div>
                    </div>


                </form>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="d-flex justify-content-end p-3 ">


                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4">
                <div class="d-flex flex-column justify-content-center align-items-center mb-5">
                    <div class="fs-3 fw-bold text-center text-dark">Login</div>
                    <p>Don't have an account?
                        <a href="/register" class="theme fw-bold">Sign up now!</a>
                    </p>
                    
                    
                    <?php $__currentLoopData = $socialLogins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $login): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="d-flex align-items-center">
                            <?php if($login->status && $login->provider === 'google'): ?>
                                <a class="btn btn-light btn-md d-flex align-items-center shadow-sm border rounded-pill px-3 py-1" href="<?php echo e(route('auth.social.redirect', ['social' => 'google'])); ?>">
                                    <img src="https://img.icons8.com/color/24/000000/google-logo.png" alt="Google Logo" class="me-2">
                                    <span class="">Sign-in Google</span>
                                </a>
                            <?php endif; ?>
                            <?php if($login->status && $login->provider === 'facebook'): ?>
                                <a href="<?php echo e(route('auth.social.redirect', ['social' => 'facebook'])); ?>" class="btn btn-primary btn-md d-flex align-items-center rounded-pill px-3 py-1 tw-bg-blue">
                                    <img src="https://img.icons8.com/color/24/000000/facebook.png" alt="Facebook Logo" class="me-2" style="">
                                    <span class="tw-text-white">Log-in to Facebook</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                
                <?php if(session('response') !== null): ?>
                    <?php if(session('response')['message'] != 'Error' && session('response')['message'] != 'Registration Error'): ?>
                        <div class="alert alert-success mb-5 pt-2 pb-2 theme rounded" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            <?php echo e(session('response')['message']); ?>

                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger mb-5 pb-2 pt-2 px-2 rounded" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon"></i>
                            <small class="font-weight-bold mb-2"><?php echo e($masaya->translate("Can't submit, please check the following error(s) first:")); ?></small><br>
                            <ul>
                                <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li> <small class="text-danger">- <?php echo e($error[0]); ?></small></li><br>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php $__errorArgs = ['login'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="alert alert-danger show py-2 px-4 rounded" role="alert">
                        <?php echo e($message); ?>

                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                
                
                <form action="/me/login" method="POST" id="formLogin">
                    <?php echo csrf_field(); ?>
                    <!-- Store current URL for redirect after login -->
                    <input type="hidden" name="intended_url" value="<?php echo e(url()->full()); ?>">
                    
                    <div class="form-group mb-2">
                        <label for="email" class="text-dark mb-0"> Email</label>
                        <input type="email" name="email" class="form-control customInput" id="emailLogin" placeholder="<?php echo e($masaya->translate('Email Address')); ?>"
                            value="<?php echo e(old('email')); ?>" required>

                    </div>
                    <div class="form-group mb-2">
                        <label for="password" class="text-dark mb-0">Password</label>
                        <input type="password" name="password" class="form-control customInput" id="passwordLogin" placeholder="<?php echo e($masaya->translate('Password')); ?>"
                            value="<?php echo e(old('password')); ?>" required>
                    </div>
                    <div class="form-group mb-2">
                        <input type="checkbox" class="custom-control-input" id="exampleCheck">
                        <label class="custom-control-label mb-0" for="exampleCheck1"><?php echo e($masaya->translate('Remember me')); ?></label>
                    </div>
                    <div class="comment-btn text-center mt-5">
                        <button type="submit" class="nir-btn w-100" onclick="submitLogin()"><?php echo e($masaya->translate('Login')); ?></button>
                    </div>
                    <div class="d-flex justify-content-center mt-2 pb-5">
                        <a href="#" style="font-size:14px" id="forgotPassword"><?php echo e($masaya->translate('Forgot password?')); ?>

                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>


<script>
    // Set the intended URL field to the current page when the login modal is opened
    document.addEventListener('DOMContentLoaded', function() {
        const loginModal = document.getElementById('loginModal');
        if (loginModal) {
            loginModal.addEventListener('show.bs.modal', function () {
                const intendedUrlField = document.querySelector('input[name="intended_url"]');
                if (intendedUrlField) {
                    intendedUrlField.value = window.location.href;
                }
            });
        }
    });

    // function submitRegister() {

    //     var tnc = document.getElementById('tncRegister').checked
    //     if (!tnc) {
    //         $('#tncRegisterError').attr('hidden', false)
    //     } else {
    //         $('#tncRegisterError').attr('hidden', true)
    //         document.getElementById('formRegister').submit()
    //     }
    // }
    function submitRegister() {

        console.log(document.getElementById('signUp'))



        // var firstName = document.getElementById('firstName').value.trim();
        // var lastName = document.getElementById('lastName').value.trim();
        // var birthday = document.getElementById('birthday').value.trim();
        // var city = document.getElementById('city').value.trim();
        // var country = document.getElementById('country').value.trim();
        // var email = document.getElementById('emailRegister').value.trim();
        // var mobileNumber = document.getElementById('mobileNumber').value.trim();
        // var password = document.getElementById('passwordRegister').value.trim();
        // var passwordConfirmation = document.getElementById('password_confirmation').value.trim();
        // var tnc = document.getElementById('tncRegister').checked;
        //
        // if (!firstName || !lastName || !birthday || !city || !country || !email || !mobileNumber || !password || !passwordConfirmation) {
        //
        //     return false;
        // }

        document.getElementById('signUp').submit();

        // if (!tnc) {
        //     $('#tncRegisterError').attr('hidden', false);
        //     return false;
        // } else {
        //     $('#tncRegisterError').attr('hidden', true);
        // }


        // if (password !== passwordConfirmation) {
        //     return false;
        // }

    }


    function submitLogin() {
        var email = document.getElementById('emailLogin').value.trim();
        var password = document.getElementById('passwordLogin').value.trim();

        // var emailPattern = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;

        if (email === "" || password === "") {
            return false;
        }
        // if (!emailPattern.test(email)) {
        //     return false;
        // }
        document.getElementById('formLogin').submit();
    }
</script>
<?php $__errorArgs = ['login'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
            backdrop: 'static',
            keyboard: false
        });
        loginModal.show();
    });
</script>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>


<script>
    // Initialize the plugin
    var input = document.querySelector("#mobileNumber");
    var iti = window.intlTelInput(input, {
        initialCountry: "auto",
        separateDialCode: true,
        geoIpLookup: function(callback) {
            fetch('https://ipinfo.io?token=57cb2c4f8d2e69', {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then((resp) => resp.json())
                .then((resp) => callback(resp.country))
                .catch(() => callback('PH'));
        },
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
    });

    // Remove country names with parentheses
    input.addEventListener('open:countrydropdown', function() {
        const countryListItems = document.querySelectorAll(
            '.iti__country-list .iti__country');

        countryListItems.forEach(function(item) {
            const countryName = item.querySelector('.iti__country-name')
                .textContent;
            if (countryName.includes('(') && countryName.includes(')')) {
                item.remove(); // Remove the country from the dropdown list
            }
        });
    });
    var area = document.getElementsByClassName('iti__flag-container')
    area[0].addEventListener('click', function() {
        var areaCode = document.getElementsByClassName('iti__selected-dial-code')
        $('#countryCode').val(areaCode[0].textContent)

        var country = document.querySelector('.iti__active').getAttribute('data-country-code')
        $('#code').val(country)
    })
</script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/login.blade.php ENDPATH**/ ?>