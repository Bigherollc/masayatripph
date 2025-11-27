<?php $__env->startSection('customPageCSS'); ?>

<link rel="stylesheet" type="text/css" href="<?php echo e(asset('modules/paymentgateway/scss/_payment_settings.scss')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('modules/paymentgateway/css/payment-gateway.css')); ?>" />

        <style>
            .payment_method_form {
                background: transparent;
                padding: 20px;
                border-radius: 16px;
                /*box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);*/
                /*margin-top: 20px;*/
            }
            /* The switch container */
            @-moz-document url-prefix() {
                label.primary-btn {
                    display: inline-block;
                    margin-bottom: .5rem;
                    margin-top: .5rem;
                }
            }
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        /* Hide the default checkbox */
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        /* The slider */
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        /* The slider handle/knob */
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        /* Colors when checked */
        input:checked + .slider {
            background-color: #2196F3;
        }

        input:focus + .slider {
            box-shadow: 0 0 1px #2196F3;
        }

        /* Move the handle/knob when checked */
        input:checked + .slider:before {
            transform: translateX(26px);
        }
    </style>


<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <div class="card px-5 mt-5">
                    <div class="card-title">
                        <div class="main-title mb-25">
                            <h3 class="mb-0 font-weight-bold">Activation</h3>
                        </div>
                    </div>
                        <div class="row">

                            <div class="col-md-5 col-sm-6 col-xs-12">

                                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('payment-gateway::payment-method-list', []);

$__html = app('livewire')->mount($__name, $__params, 'lw-1863205179-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                            </div>
                            <div class="col-md-7 col-sm-6 col-xs-12">
                                <section class="admin-visitor-area up_st_admin_visitor">
                                    <div class="container-fluid p-0">
                                        <div class="row" id="form_list_div">
                                            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('payment-gateway::payment-method-config-form', ['activeGateways' => $gateway_activations]);

$__html = app('livewire')->mount($__name, $__params, 'lw-1863205179-1', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                </div>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
    <?php $__env->startSection('customPageJS'); ?>
        <script>
            document.addEventListener('change', function(event) {
                if (event.target.classList.contains('file-input')) {
                    let fileInput = event.target;
                    let file = fileInput.files[0];
                    let previewId = fileInput.dataset.preview; // Get the preview image ID
                    let previewImage = document.getElementById(previewId);
                    let container = fileInput.closest('.primary_file_uploader'); // Find the nearest wrapper
                    let textInput = container.querySelector('.primary-input'); // Select the text input inside

                    let reader = new FileReader();

                    if (file) {
                        reader.readAsDataURL(file);
                    }

                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        if (textInput) {
                            textInput.value = file.name;
                        }
                    };
                }
            });

        </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/PaymentGateway/resources/views/index.blade.php ENDPATH**/ ?>