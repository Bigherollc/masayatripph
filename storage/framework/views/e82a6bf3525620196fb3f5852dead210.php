<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Social Logins</h4>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="container">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $socialLogins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $socialLogin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col col-md-4 mb-2">
                                        <span class="badge badge-<?php echo e($socialLogin->status == 1  ? 'success' : 'danger'); ?>">
                                            <?php echo e($socialLogin->status == 1 ? ucfirst($socialLogin->provider) : ucfirst($socialLogin->provider)); ?>

                                        </span>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="container">
                                <!--[if BLOCK]><![endif]--><?php if(session('success')): ?>
                                    <div class="alert alert-success">
                                        <?php echo e(session('success')); ?>

                                    </div>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                                <div x-data="{
                                    socialLogins: <?php echo \Illuminate\Support\Js::from($socialLogins)->toHtml() ?>,
                                    selectedProvider: '',
                                    currentStatus: '',
                                    currentClientId: '',
                                    currentSecret: '',
                                    currentRedirectUrl: '',

                                    updateSelectedProvider: function (provider) {
                                        const selectedLogin = this.socialLogins.find(login => login.provider === provider);
                                        console.log(selectedLogin);
                                        if (selectedLogin) {
                                            this.currentClientId = selectedLogin.client_id;
                                            this.currentSecret = selectedLogin.client_secret;
                                            this.currentStatus = selectedLogin.status;
                                            this.currentRedirectUrl = selectedLogin.redirect_url;
                                        } else {
                                            this.currentClientId = '';
                                            this.currentSecret = '';
                                            this.currentRedirectUrl = '';
                                            this.currentStatus = '';
                                        }
                                    },

                                    saveChanges: function() {
                                        console.log({
                                            provider: this.selectedProvider,
                                            client_id: this.currentClientId,
                                            client_secret: this.currentSecret,
                                            redirect_url: this.currentRedirectUrl,
                                            status: this.currentStatus
                                        });

                                        const formData = {
                                            provider: this.selectedProvider,
                                            client_id: this.currentClientId,
                                            client_secret: this.currentSecret,
                                            redirect_url: this.currentRedirectUrl,
                                            status: this.currentStatus
                                        };

                                        // Make the API call
                                        axios.post('/api/v1/social-login', formData)
                                            .then(response => {
                                                console.log('Success:', response.data);
                                                // Refresh the page
                                                window.location.reload();
                                            })
                                            .catch(error => {
                                                console.error('Error:', error);
                                                alert('An error occurred: ' + (error.response?.data?.message || 'Unknown error'));
                                        });
                                    }
                                }"
                                >
                                    <div class="form-group">
                                        <label for="provider">Provider</label>
                                        <select x-model="selectedProvider" name="provider" class="form-control" @change="updateSelectedProvider(selectedProvider)">
                                            <option value="" selected>Select Provider</option>
                                            <option value="google">Google</option>
                                            <option value="facebook">Facebook</option>
                                        </select>
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['provider'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="text-danger"><?php echo e($message); ?></span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>

                                    <div class="form-group">
                                        <label for="client_id">Client ID </label>
                                        <input type="text" id="client_id" class="form-control" x-model="currentClientId">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['client_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="text-danger"><?php echo e($message); ?></span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>

                                    <div class="form-group">
                                        <label for="client_secret">Client Secret </label>
                                        <input type="text" x-model="currentSecret" class="form-control">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['client_secret'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="text-danger"><?php echo e($message); ?></span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>

                                    <div class="form-group">
                                        <label for="redirect_url">Redirect URI </label>
                                        <input type="text" x-model="currentRedirectUrl" class="form-control">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['redirect_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="text-danger"><?php echo e($message); ?></span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>

                                    <div class="form-group">
                                        <label>Status</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" x-model.number="currentStatus" id="active" name="status" :value="1">
                                            <label class="form-check-label" for="active">Active</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" x-model.number="currentStatus" id="inactive" name="status" value="0">
                                            <label class="form-check-label" for="inactive">Inactive</label>
                                        </div>
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="text-danger"><?php echo e($message); ?></span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>

                                    <button type="button" class="btn btn-primary" @click="saveChanges">Save Changes</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('js'); ?>

<?php $__env->stopPush(); ?>

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/GeneralSetting/resources/views/livewire/social_login_setting.blade.php ENDPATH**/ ?>