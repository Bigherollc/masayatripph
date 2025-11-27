<?php $__env->startSection('title', 'Masaya Trip - Register'); ?>
<?php $masaya = app('App\Services\MasayaServices'); ?>


<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .text-red-500{
            color: red;
        }

        .sib-sms-select__number-input {
            border: 1px solid #f1f1f1 !important;
            border-radius: 10px !important;
        }

        .btn-facebook {
            color: #fff;
            background-color: #3b5998;
            border-color: rgba(0,0,0,0.2);
        }

        .btn-social {
            position: relative;
            padding-left: 44px;
            text-align: left;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-social:hover {
            color: #eee;
        }

        .btn-social :first-child {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 40px;
            padding: 7px;
            font-size: 1.6em;
            text-align: center;
            border-right: 1px solid rgba(0,0,0,0.2);
        }
    </style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>

    <!-- Log In page -->
    <div class="container py-14 px-4">
        <div class="mx-7">

            <div class=" px-4">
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
                

                <?php if($errors->has('message') && $errors->first('message') == 'Too many requests.'): ?>
                    <div class="alert alert-danger mb-5 pb-2 pt-2 px-2 rounded" role="alert">
                        <i data-feather="alert-triangle" class="align-self-center menu-icon"></i>
                        <small class="font-weight-bold mb-2">Too many requests. Please try again later.</small>
                    </div>
                <?php endif; ?>

                <form action="/me/register" method="POST" id="signUp">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">

                        
                        <div class="col-md-6 px-2">
                            <div class=" form-group">
                                <label for="firstName" class="mb-0 text-dark" style="font-size: 14px;">First
                                    Name <b class="text-danger">*</b></label>
                                <input type="text" name="firstName" class="form-control customInput" id="firstName" placeholder="First Name" value="<?php echo e(old('firstName')); ?>" required>
                            </div>
                            <?php $__errorArgs = ['firstName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small class="text-red-500"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-6 px-2">
                            
                            <div class="form-group">
                                <label for="lastName" class="mb-0 text-dark" style="font-size: 14px;">Last
                                    Name <b class="text-danger">*</b></label>
                                <input type="text" name="lastName" class="form-control customInput" id="lastName" placeholder="Last Name" value="<?php echo e(old('lastName')); ?>" required>
                                <?php $__errorArgs = ['lastName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-red-500"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                        </div>
                        <div class="col-md-12 px-2">
                            
                            <div class="form-group">
                                <label for="email" class="mb-0 text-dark" style="font-size: 14px;">Email
                                    Address <b class="text-danger">*</b></label>
                                <input type="email" name="email" class="form-control customInput" id="emailRegister" placeholder="Email Address" value="<?php echo e(old('email')); ?>" required>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-red-500"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                        </div>
                        <div class="col-md-6 px-2">
                            
                            <div class="form-group">
                                <label for="password" class="mb-0 text-dark" style="font-size: 14px;">Password <b class="text-danger">*</b></label>
                                <input type="password" name="password" class="form-control customInput" id="passwordRegister" placeholder="Password" value="<?php echo e(old('password')); ?>">
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-red-500"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="col-md-6 px-2">
                            
                            <div class="form-group">
                                <label for="password_confirmation" class="mb-0 text-dark" style="font-size: 14px;">Re-enter Password <b class="text-danger">*</b></label>
                                <input type="password" name="password_confirmation" class="form-control customInput" id="password_confirmation" placeholder="Re-enter Password"
                                       value="<?php echo e(old('password_confirmation')); ?>">
                                <?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <small class="text-red-500"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="col-md-6 px-2">
                            

                            <div class="form-group d-flex flex-column">
                                <label for="mobileNumber" class="mb-0 text-dark" style="font-size: 14px;">
                                    Mobile No. <b class="text-danger">*</b>
                                </label>
                                <div class="sib-sms-input" data-placeholder="Mobile" data-required="1" data-country-code="PH" data-value="" data-attributename="mobile">
                                    <div class="entry__field">
                                        <select class="input" id="countryCode" name="countryCode" data-required="true">
                                            <option value="+63" selected>
                                                +63 PH
                                            </option>
                                            <option value="+93">
                                                +93 AF
                                            </option>
                                            <option value="+358">
                                                +358 AX
                                            </option>
                                            <option value="+355">
                                                +355 AL
                                            </option>
                                            <option value="+213">
                                                +213 DZ
                                            </option>
                                            <option value="+1684">
                                                +1684 AS
                                            </option>
                                            <option value="+376">
                                                +376 AD
                                            </option>
                                            <option value="+244">
                                                +244 AO
                                            </option>
                                            <option value="+1264">
                                                +1264 AI
                                            </option>
                                            <option value="+672">
                                                +672 AQ
                                            </option>
                                            <option value="+1268">
                                                +1268 AG
                                            </option>
                                            <option value="+54">
                                                +54 AR
                                            </option>
                                            <option value="+374">
                                                +374 AM
                                            </option>
                                            <option value="+297">
                                                +297 AW
                                            </option>
                                            <option value="+61">
                                                +61 AU
                                            </option>
                                            <option value="+43">
                                                +43 AT
                                            </option>
                                            <option value="+994">
                                                +994 AZ
                                            </option>
                                            <option value="+1242">
                                                +1242 BS
                                            </option>
                                            <option value="+973">
                                                +973 BH
                                            </option>
                                            <option value="+880">
                                                +880 BD
                                            </option>
                                            <option value="+1246">
                                                +1246 BB
                                            </option>
                                            <option value="+375">
                                                +375 BY
                                            </option>
                                            <option value="+32">
                                                +32 BE
                                            </option>
                                            <option value="+501">
                                                +501 BZ
                                            </option>
                                            <option value="+229">
                                                +229 BJ
                                            </option>
                                            <option value="+1441">
                                                +1441 BM
                                            </option>
                                            <option value="+975">
                                                +975 BT
                                            </option>
                                            <option value="+591">
                                                +591 BO
                                            </option>
                                            <option value="+599">
                                                +599 BQ
                                            </option>
                                            <option value="+387">
                                                +387 BA
                                            </option>
                                            <option value="+267">
                                                +267 BW
                                            </option>
                                            <option value="+47">
                                                +47 BV
                                            </option>
                                            <option value="+55">
                                                +55 BR
                                            </option>
                                            <option value="+246">
                                                +246 IO
                                            </option>
                                            <option value="+673">
                                                +673 BN
                                            </option>
                                            <option value="+359">
                                                +359 BG
                                            </option>
                                            <option value="+226">
                                                +226 BF
                                            </option>
                                            <option value="+257">
                                                +257 BI
                                            </option>
                                            <option value="+855">
                                                +855 KH
                                            </option>
                                            <option value="+237">
                                                +237 CM
                                            </option>
                                            <option value="+1">
                                                +1 CA
                                            </option>
                                            <option value="+34">
                                                +34 IC
                                            </option>
                                            <option value="+238">
                                                +238 CV
                                            </option>
                                            <option value="+1345">
                                                +1345 KY
                                            </option>
                                            <option value="+236">
                                                +236 CF
                                            </option>
                                            <option value="+34">
                                                +34 EA
                                            </option>
                                            <option value="+235">
                                                +235 TD
                                            </option>
                                            <option value="+56">
                                                +56 CL
                                            </option>
                                            <option value="+86">
                                                +86 CN
                                            </option>
                                            <option value="+61">
                                                +61 CX
                                            </option>
                                            <option value="+61">
                                                +61 CC
                                            </option>
                                            <option value="+57">
                                                +57 CO
                                            </option>
                                            <option value="+269">
                                                +269 KM
                                            </option>
                                            <option value="+242">
                                                +242 CG
                                            </option>
                                            <option value="+243">
                                                +243 CD
                                            </option>
                                            <option value="+682">
                                                +682 CK
                                            </option>
                                            <option value="+506">
                                                +506 CR
                                            </option>
                                            <option value="+225">
                                                +225 CI
                                            </option>
                                            <option value="+385">
                                                +385 HR
                                            </option>
                                            <option value="+53">
                                                +53 CU
                                            </option>
                                            <option value="+599">
                                                +599 CW
                                            </option>
                                            <option value="+357">
                                                +357 CY
                                            </option>
                                            <option value="+420">
                                                +420 CZ
                                            </option>
                                            <option value="+45">
                                                +45 DK
                                            </option>
                                            <option value="+253">
                                                +253 DJ
                                            </option>
                                            <option value="+1767">
                                                +1767 DM
                                            </option>
                                            <option value="+1809">
                                                +1809 DO
                                            </option>
                                            <option value="+1829">
                                                +1829 DO
                                            </option>
                                            <option value="+1849">
                                                +1849 DO
                                            </option>
                                            <option value="+593">
                                                +593 EC
                                            </option>
                                            <option value="+20">
                                                +20 EG
                                            </option>
                                            <option value="+503">
                                                +503 SV
                                            </option>
                                            <option value="+240">
                                                +240 GQ
                                            </option>
                                            <option value="+291">
                                                +291 ER
                                            </option>
                                            <option value="+372">
                                                +372 EE
                                            </option>
                                            <option value="+251">
                                                +251 ET
                                            </option>
                                            <option value="+500">
                                                +500 FK
                                            </option>
                                            <option value="+298">
                                                +298 FO
                                            </option>
                                            <option value="+679">
                                                +679 FJ
                                            </option>
                                            <option value="+358">
                                                +358 FI
                                            </option>
                                            <option value="+33">
                                                +33 FR
                                            </option>
                                            <option value="+594">
                                                +594 GF
                                            </option>
                                            <option value="+689">
                                                +689 PF
                                            </option>
                                            <option value="+262">
                                                +262 TF
                                            </option>
                                            <option value="+241">
                                                +241 GA
                                            </option>
                                            <option value="+220">
                                                +220 GM
                                            </option>
                                            <option value="+995">
                                                +995 GE
                                            </option>
                                            <option value="+49">
                                                +49 DE
                                            </option>
                                            <option value="+233">
                                                +233 GH
                                            </option>
                                            <option value="+350">
                                                +350 GI
                                            </option>
                                            <option value="+30">
                                                +30 GR
                                            </option>
                                            <option value="+299">
                                                +299 GL
                                            </option>
                                            <option value="+1473">
                                                +1473 GD
                                            </option>
                                            <option value="+590">
                                                +590 GP
                                            </option>
                                            <option value="+1671">
                                                +1671 GU
                                            </option>
                                            <option value="+502">
                                                +502 GT
                                            </option>
                                            <option value="+44">
                                                +44 GG
                                            </option>
                                            <option value="+224">
                                                +224 GN
                                            </option>
                                            <option value="+245">
                                                +245 GW
                                            </option>
                                            <option value="+592">
                                                +592 GY
                                            </option>
                                            <option value="+509">
                                                +509 HT
                                            </option>
                                            <option value="+672">
                                                +672 HM
                                            </option>
                                            <option value="+379">
                                                +379 VA
                                            </option>
                                            <option value="+504">
                                                +504 HN
                                            </option>
                                            <option value="+852">
                                                +852 HK
                                            </option>
                                            <option value="+36">
                                                +36 HU
                                            </option>
                                            <option value="+354">
                                                +354 IS
                                            </option>
                                            <option value="+91">
                                                +91 IN
                                            </option>
                                            <option value="+62">
                                                +62 ID
                                            </option>
                                            <option value="+98">
                                                +98 IR
                                            </option>
                                            <option value="+964">
                                                +964 IQ
                                            </option>
                                            <option value="+353">
                                                +353 IE
                                            </option>
                                            <option value="+44">
                                                +44 IM
                                            </option>
                                            <option value="+972">
                                                +972 IL
                                            </option>
                                            <option value="+39">
                                                +39 IT
                                            </option>
                                            <option value="+1876">
                                                +1876 JM
                                            </option>
                                            <option value="+81">
                                                +81 JP
                                            </option>
                                            <option value="+44">
                                                +44 JE
                                            </option>
                                            <option value="+962">
                                                +962 JO
                                            </option>
                                            <option value="+7">
                                                +7 KZ
                                            </option>
                                            <option value="+254">
                                                +254 KE
                                            </option>
                                            <option value="+686">
                                                +686 KI
                                            </option>
                                            <option value="+850">
                                                +850 KP
                                            </option>
                                            <option value="+82">
                                                +82 KR
                                            </option>
                                            <option value="+965">
                                                +965 KW
                                            </option>
                                            <option value="+996">
                                                +996 KG
                                            </option>
                                            <option value="+856">
                                                +856 LA
                                            </option>
                                            <option value="+371">
                                                +371 LV
                                            </option>
                                            <option value="+961">
                                                +961 LB
                                            </option>
                                            <option value="+266">
                                                +266 LS
                                            </option>
                                            <option value="+231">
                                                +231 LR
                                            </option>
                                            <option value="+218">
                                                +218 LY
                                            </option>
                                            <option value="+423">
                                                +423 LI
                                            </option>
                                            <option value="+370">
                                                +370 LT
                                            </option>
                                            <option value="+352">
                                                +352 LU
                                            </option>
                                            <option value="+853">
                                                +853 MO
                                            </option>
                                            <option value="+389">
                                                +389 MK
                                            </option>
                                            <option value="+261">
                                                +261 MG
                                            </option>
                                            <option value="+265">
                                                +265 MW
                                            </option>
                                            <option value="+60">
                                                +60 MY
                                            </option>
                                            <option value="+960">
                                                +960 MV
                                            </option>
                                            <option value="+223">
                                                +223 ML
                                            </option>
                                            <option value="+356">
                                                +356 MT
                                            </option>
                                            <option value="+692">
                                                +692 MH
                                            </option>
                                            <option value="+596">
                                                +596 MQ
                                            </option>
                                            <option value="+222">
                                                +222 MR
                                            </option>
                                            <option value="+230">
                                                +230 MU
                                            </option>
                                            <option value="+262">
                                                +262 YT
                                            </option>
                                            <option value="+52">
                                                +52 MX
                                            </option>
                                            <option value="+691">
                                                +691 FM
                                            </option>
                                            <option value="+373">
                                                +373 MD
                                            </option>
                                            <option value="+377">
                                                +377 MC
                                            </option>
                                            <option value="+976">
                                                +976 MN
                                            </option>
                                            <option value="+382">
                                                +382 ME
                                            </option>
                                            <option value="+1664">
                                                +1664 MS
                                            </option>
                                            <option value="+212">
                                                +212 MA
                                            </option>
                                            <option value="+258">
                                                +258 MZ
                                            </option>
                                            <option value="+95">
                                                +95 MM
                                            </option>
                                            <option value="+264">
                                                +264 NA
                                            </option>
                                            <option value="+674">
                                                +674 NR
                                            </option>
                                            <option value="+977">
                                                +977 NP
                                            </option>
                                            <option value="+31">
                                                +31 NL
                                            </option>
                                            <option value="+687">
                                                +687 NC
                                            </option>
                                            <option value="+64">
                                                +64 NZ
                                            </option>
                                            <option value="+505">
                                                +505 NI
                                            </option>
                                            <option value="+227">
                                                +227 NE
                                            </option>
                                            <option value="+234">
                                                +234 NG
                                            </option>
                                            <option value="+683">
                                                +683 NU
                                            </option>
                                            <option value="+672">
                                                +672 NF
                                            </option>
                                            <option value="+1670">
                                                +1670 MP
                                            </option>
                                            <option value="+47">
                                                +47 NO
                                            </option>
                                            <option value="+968">
                                                +968 OM
                                            </option>
                                            <option value="+92">
                                                +92 PK
                                            </option>
                                            <option value="+680">
                                                +680 PW
                                            </option>
                                            <option value="+970">
                                                +970 PS
                                            </option>
                                            <option value="+507">
                                                +507 PA
                                            </option>
                                            <option value="+675">
                                                +675 PG
                                            </option>
                                            <option value="+595">
                                                +595 PY
                                            </option>
                                            <option value="+51">
                                                +51 PE
                                            </option>
                                            <option value="+64">
                                                +64 PN
                                            </option>
                                            <option value="+48">
                                                +48 PL
                                            </option>
                                            <option value="+351">
                                                +351 PT
                                            </option>
                                            <option value="+1787">
                                                +1787 PR
                                            </option>
                                            <option value="+974">
                                                +974 QA
                                            </option>
                                            <option value="+383">
                                                +383 XK
                                            </option>
                                            <option value="+262">
                                                +262 RE
                                            </option>
                                            <option value="+40">
                                                +40 RO
                                            </option>
                                            <option value="+7">
                                                +7 RU
                                            </option>
                                            <option value="+250">
                                                +250 RW
                                            </option>
                                            <option value="+590">
                                                +590 BL
                                            </option>
                                            <option value="+290">
                                                +290 SH
                                            </option>
                                            <option value="+1869">
                                                +1869 KN
                                            </option>
                                            <option value="+1758">
                                                +1758 LC
                                            </option>
                                            <option value="+590">
                                                +590 MF
                                            </option>
                                            <option value="+508">
                                                +508 PM
                                            </option>
                                            <option value="+1784">
                                                +1784 VC
                                            </option>
                                            <option value="+685">
                                                +685 WS
                                            </option>
                                            <option value="+378">
                                                +378 SM
                                            </option>
                                            <option value="+239">
                                                +239 ST
                                            </option>
                                            <option value="+966">
                                                +966 SA
                                            </option>
                                            <option value="+221">
                                                +221 SN
                                            </option>
                                            <option value="+381">
                                                +381 RS
                                            </option>
                                            <option value="+248">
                                                +248 SC
                                            </option>
                                            <option value="+232">
                                                +232 SL
                                            </option>
                                            <option value="+65">
                                                +65 SG
                                            </option>
                                            <option value="+1721">
                                                +1721 SX
                                            </option>
                                            <option value="+421">
                                                +421 SK
                                            </option>
                                            <option value="+386">
                                                +386 SI
                                            </option>
                                            <option value="+677">
                                                +677 SB
                                            </option>
                                            <option value="+252">
                                                +252 SO
                                            </option>
                                            <option value="+27">
                                                +27 ZA
                                            </option>
                                            <option value="+500">
                                                +500 GS
                                            </option>
                                            <option value="+211">
                                                +211 SS
                                            </option>
                                            <option value="+34">
                                                +34 ES
                                            </option>
                                            <option value="+94">
                                                +94 LK
                                            </option>
                                            <option value="+249">
                                                +249 SD
                                            </option>
                                            <option value="+597">
                                                +597 SR
                                            </option>
                                            <option value="+47">
                                                +47 SJ
                                            </option>
                                            <option value="+268">
                                                +268 SZ
                                            </option>
                                            <option value="+46">
                                                +46 SE
                                            </option>
                                            <option value="+41">
                                                +41 CH
                                            </option>
                                            <option value="+963">
                                                +963 SY
                                            </option>
                                            <option value="+886">
                                                +886 TW
                                            </option>
                                            <option value="+992">
                                                +992 TJ
                                            </option>
                                            <option value="+255">
                                                +255 TZ
                                            </option>
                                            <option value="+66">
                                                +66 TH
                                            </option>
                                            <option value="+670">
                                                +670 TL
                                            </option>
                                            <option value="+228">
                                                +228 TG
                                            </option>
                                            <option value="+690">
                                                +690 TK
                                            </option>
                                            <option value="+676">
                                                +676 TO
                                            </option>
                                            <option value="+1868">
                                                +1868 TT
                                            </option>
                                            <option value="+216">
                                                +216 TN
                                            </option>
                                            <option value="+90">
                                                +90 TR
                                            </option>
                                            <option value="+993">
                                                +993 TM
                                            </option>
                                            <option value="+1649">
                                                +1649 TC
                                            </option>
                                            <option value="+688">
                                                +688 TV
                                            </option>
                                            <option value="+256">
                                                +256 UG
                                            </option>
                                            <option value="+380">
                                                +380 UA
                                            </option>
                                            <option value="+971">
                                                +971 AE
                                            </option>
                                            <option value="+44">
                                                +44 GB
                                            </option>
                                            <option value="+1">
                                                +1 US
                                            </option>
                                            <option value="+246">
                                                +246 UM
                                            </option>
                                            <option value="+598">
                                                +598 UY
                                            </option>
                                            <option value="+998">
                                                +998 UZ
                                            </option>
                                            <option value="+678">
                                                +678 VU
                                            </option>
                                            <option value="+58">
                                                +58 VE
                                            </option>
                                            <option value="+84">
                                                +84 VN
                                            </option>
                                            <option value="+1284">
                                                +1284 VG
                                            </option>
                                            <option value="+1340">
                                                +1340 VI
                                            </option>
                                            <option value="+681">
                                                +681 WF
                                            </option>
                                            <option value="+212">
                                                +212 EH
                                            </option>
                                            <option value="+967">
                                                +967 YE
                                            </option>
                                            <option value="+260">
                                                +260 ZM
                                            </option>
                                            <option value="+263">
                                                +263 ZW
                                            </option>
                                        </select>
                                    </div>
                                    <div class="entry__field" style="width: 100%">
                                        <input id="mobileNumber" value="<?php echo e(old('mobileNumber')); ?>" type="text" class="form-control customInput" name="mobileNumber" autocomplete="off" placeholder="Mobile No." data-required="true" required />
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6 px-2">
                            
                            <div class="form-group">
                                <label for="birthday" class="mb-0 text-dark" style="font-size: 14px;">Birthday
                                    <b class="text-danger">*</b></label>
                                <input type="date" name="birthday" class="form-control customInput" id="birthday" placeholder="Birthday" value="<?php echo e(old('birthday')); ?>" required>
                                <?php $__errorArgs = ['birthday'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-red-500"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="col-md-6 px-2">
                            
                            <div class="form-group">
                                <label for="city" class="mb-0 text-dark" style="font-size: 14px;">City
                                    <b class="text-danger">*</b></label>
                                <input type="text" name="city" class="form-control customInput" id="city" placeholder="City" value="<?php echo e(old('city')); ?>" required>
                                <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-red-500"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="col-md-6 px-2">
                            
                            <div class="form-group">
                                <label for="country" class="mb-0 text-dark" style="font-size: 14px;">Country <b class="text-danger">*</b></label>
                                <input type="text" list="ccountries" name="country" id="country" class="form-control customInput" id="country" placeholder="Country" value="<?php echo e(old('country')); ?>"
                                       required>
                                <datalist id="ccountries">
                                    <?php $__currentLoopData = $masaya->countries(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($country['name']); ?>"><?php echo e($country['name']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </datalist>
                                <?php $__errorArgs = ['country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-red-500"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <?php
                            $defaultMembership = Modules\Membership\Models\MembershipPlan::findOrFail(getGeneralSetting('default_plan'));
                        ?>
                        <div class="col-12 px-2 pt-4">
                            <div class="form-group mb-2 d-flex">
                                <input type="checkbox" class="custom-control-input" name="is_member">
                                <input type="hidden" name="plan_id" value="<?php echo e($defaultMembership->id); ?>">
                                <label class="custom-control-label mb-0 ms-1 lh-1" for="is_member" style="font-size: 14px;">
                                    Sign up as a member?
                                </label>
                            </div>
                            <div class="form-group mb-2 mr-2">
                                <?php echo e($defaultMembership->name); ?> Membership
                                <?php $__currentLoopData = $defaultMembership->privileges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="d-flex mt-2 mb-1">
                                    <?php if($feature->icon): ?>
                                        <span style="font-size: 15px;margin-right: 15px; margin-top: 4px"
                                              class="<?php echo e($feature->icon); ?> mr-2"></span>
                                    <?php else: ?>
                                        <span style="font-size: 6px;margin-right: 25px; margin-top: 4px"
                                              class="fa fa-circle mr-2"></span>
                                    <?php endif; ?>
                                    <p style="font-size: 15px"><?php echo e($feature->name); ?></p>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        <div class="col-md-6 px-2">
                            <div class="form-group mb-2 d-flex">
                                <input type="checkbox" class="custom-control-input" id="tncRegister" name="tnc" required>
                                <label class="custom-control-label mb-0 ms-1 lh-1" for="tnc" style="font-size: 14px;">I have read and
                                    accept the
                                    <a href="/terms-and-conditions" target="_blank" class="theme">Terms</a>
                                    and <a href="/privacy-policy" target="_blank" class="theme">Privacy Policy</a>?</label>
                            </div>
                            <small id="tncRegisterError" hidden style="color: red">You must agree to the terms and privacy policy to register.</small>
                        </div>
                        <input type="hidden" name="recaptcha_token" name="g-recaptcha-response" id="g-recaptcha-response">
                        <?php if($errors->has('recaptcha_token')): ?>
                            <span class="text-danger"><?php echo e($errors->first('recaptcha')); ?></span>
                        <?php endif; ?>
                        <div class="col-12 mt-5">
                            <div class="comment-btn mb-2 pb-2 border-b">
                                <button type="button"
                                    data-sitekey="<?php echo e(config('services.recaptcha.sitekey')); ?>"
                                    data-callback='onSubmit'
                                    data-action='submit'
                                    onclick="onSubmit()"
                                class="nir-btn " >Register</button>
                            </div>
                        </div>
                    </div>


                </form>
            </div>

        </div>
    </div>
    <!--end container-->
    <!-- End Log In page -->
<?php $__env->stopSection(); ?>


<script src="https://www.google.com/recaptcha/api.js?render=<?php echo e(config('services.recaptcha.sitekey')); ?>"></script>
<script>

    function onSubmit(token) {
        document.getElementById("signUp").submit();
    }


    grecaptcha.ready(function () {
        grecaptcha.execute('<?php echo e(config('services.recaptcha.sitekey')); ?>', { action: 'form_submit' })
            .then(function (token) {
                document.getElementById('g-recaptcha-response').value = token;
                console.log('Recaptcha token generated:', token);
            });
    });
</script>


<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/auth/register.blade.php ENDPATH**/ ?>