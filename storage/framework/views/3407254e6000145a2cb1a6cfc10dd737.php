<div class="">
    <style>
        /* Preference tab hover effects */
        .preference-tab-button {
            transition: color 150ms linear !important;
            background: #ffffff !important;
        }
        
        .preference-tab-button:hover {
            color: #F614CD !important;
        }
    </style>
    <div class="card-body">
        <div class="row">
            <div class="col d-flex ">
                <button wire:click="switchTab('language-region')" class="preference-tab-button pb-1 me-4 border-primary  <?php echo e($activeTab === 'language-region' ? 'border-bottom-2 ' : ''); ?>">Region and Language</button>
                <button wire:click="switchTab('currency')" class="preference-tab-button pb-1 border-primary  <?php echo e($activeTab === 'currency' ? 'border-bottom-2' : ''); ?>">Currency</button>
            </div>
        </div>
        <div class="row mt-2">
            <!--[if BLOCK]><![endif]--><?php if($activeTab === 'language-region'): ?>
                <div class="col">
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('preference::language', []);

$__html = app('livewire')->mount($__name, $__params, 'lw-2685802176-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                </div>
            <?php elseif($activeTab === 'currency'): ?>
                <div class="col">
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('preference::currency', []);

$__html = app('livewire')->mount($__name, $__params, 'lw-2685802176-1', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Preference/resources/views/livewire/preference.blade.php ENDPATH**/ ?>