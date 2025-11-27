<!-- login registration modal -->
<div class="modal fade log-reg" id="currencySelector" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">

                <p>Currency Selector</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-2">
                <?php
                    // $currencies = [
                    //     'USD',
                    //     'PHP',
                    //     'AUD',
                    //     'BGN',
                    //     'BRL',
                    //     'CAD',
                    //     'CHF',
                    //     'CNY',
                    //     'CZK',
                    //     'DKK',
                    //     'EUR',
                    //     'GBP',
                    //     'HKD',
                    //     'HUF',
                    //     'IDR',
                    //     'ILS',
                    //     'INR',
                    //     'ISK',
                    //     'JPY',
                    //     'KRW',
                    //     'MXN',
                    //     'MYR',
                    //     'NOK',
                    //     'NZD',
                    //     'PLN',
                    //     'RON',
                    //     'SEK',
                    //     'SGD',
                    //     'THB',
                    //     'TRY',
                    //     'ZAR',
                    // ];
                    $currencies = [
                        'USD', // US Dollar
                        'PHP', // Philippine Peso
                        'CNY', // Chinese Yuan (RMB)
                        'JPY', // Japanese Yen
                        'IDR', // Indonesian Rupiah
                        'KRW', // South Korean Won
                    ];

                ?>
                <form action="">
                    <div class="row justify-items-center">
                        <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-4 mb-2" style="align-items: flex-start">
                                <button value="<?php echo e($currency); ?>" class="btn btn-sm <?php if(Session::get('currency') == $currency): ?> <?php echo e('nir-btn white'); ?> <?php endif; ?>" style="display: inline-block; width:100%"
                                    onclick="selectCurrency(this.value)">
                                    
                                    <span style="text-transform: uppercase"><?php echo e($currency); ?></span>
                                </button>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    function selectCurrency(val) {
        $.ajax({
            type: 'GET',
            url: '/currency/' + val,
            success: function(data) {
                location.reload()
            }
        });
    }
</script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/currency.blade.php ENDPATH**/ ?>