<?php $generalSetting = app('App\Models\GeneralSetting'); ?>
<?php
    $siteSetting = $generalSetting->where('category', 'site_settings')->first();
    $footerSetting = $generalSetting->where('category', 'footer_setting')->first();

    $values = $footerSetting ? (array) $footerSetting->payload : [];

    $allEmpty = collect($values)->every(function ($value) {
        return empty($value) && $value !== 0 && $value !== '0';
    });
    $footerLinks = $footerSetting?->payload ?? [];
    $quickLinks = $footerLinks['quick_links'] ?? [];
    $totalLinks = count($quickLinks);
    $columnsCount = 2;
?>

<style>
    #loom-companion-mv3 {
        display: none !important;
    }
</style>

<!-- footer starts -->
<footer style="background-image: url(<?php echo e(asset('customer/images/background_pattern.png')); ?>); padding: 54px 0 24px 0; padding: 84px 0 24px 0;">
    <div class="section-shape top-0" style="background-image: url(<?php echo e(asset('customer/images/shape8.png')); ?>);"></div>    
    <?php if(!$allEmpty): ?>  
    <div class="footer-upper pt-5">
        <div class="container">
            <div class="row ">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-5 pt-5">                                                              
                    <div id="markdown-preview"
                        data-markdown="<?php echo e(htmlentities($footerSetting->payload['footer_markdown'] ?? '')); ?>">
                    </div>

                </div>
                <div class="col-xl-4 col-lg-3 col-md-6 col-sm-12 mb-5 pt-5">
                    <h3 class="text-white"><?php echo e(__('messages.quick_link')); ?></h3>                    

                    <div class="row ">
                        <?php
                            $chunkedLinks = collect($quickLinks)->chunk(ceil(count($quickLinks) / 2));
                        ?>
                        <?php $__currentLoopData = $chunkedLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-<?php echo e(12 / $chunkedLinks->count()); ?> mb-3">
                                <ul class="d-flex flex-column gap-4">
                                    <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            // Convert link name to translation key
                                            $translationKey = strtolower(str_replace([' ', '&', 'Terms ', 'Conditions'], ['_', '_', 'terms_', 'conditions'], $link['name']));
                                            
                                            // Map specific variations to consistent keys
                                            $keyMapping = [
                                                'hotels' => 'hotels_link',
                                                'tours' => 'tours_link',
                                                'eaty_voucher' => 'eaty_voucher',
                                                'eaty_vouchers' => 'eaty_voucher',
                                                'buy_points' => 'buy_points',
                                                'gift_voucher_how_too' => 'gift_voucher_how_too',
                                                'gift_vouchers' => 'gift_vouchers',
                                                'signup' => 'signup',
                                                'about_us' => 'about_us',
                                                'contact_us' => 'contact_us',
                                                'privacy_policy' => 'privacy_policy',
                                                'terms_conditions' => 'terms_conditions',
                                                'terms__conditions' => 'terms_conditions',
                                                'customer_service' => 'customer_service',
                                                'return_policy' => 'return_policy',
                                                'delivery_information' => 'delivery_information',
                                                'membership' => 'membership',
                                                'community' => 'community',
                                            ];
                                            
                                            $finalKey = $keyMapping[$translationKey] ?? $translationKey;
                                        ?>
                                        <li>
                                            <a href="<?php echo e($link['url']); ?>" class="footer-link">
                                                <span></span>
                                                <?php echo e(__('messages.' . $finalKey, [], null, $link['name'])); ?>

                                            </a>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>
                </div>

                <div class="col-xl-4 col-lg-5 col-md-12 col-sm-12 mb-4">
                    <?php echo $__env->make('customer.components.subscriptionForm', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

            </div>
        </div>
    </div>

    <?php endif; ?>

    <div class="footer-copyright">
        <div class="container">
            <div class="copyright-inner rounded p-3 d-md-flex align-items-center justify-content-between">
                <div class="copyright-text">
                    <p class="m-0 white"><?php echo e($footerSetting->payload['credits_webpage']); ?></p>
                </div>
                <div class="social-links py-1">
                    <?php if($footerSetting && isset($footerSetting->payload['social_links'])): ?>
                        <ul class="d-flex gap-3">
                            <?php $__currentLoopData = $footerSetting->payload['social_links']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $socialLink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(Str::startsWith($socialLink['url'], ['http://', 'https://']) ? $socialLink['url'] : 'https://' . $socialLink['url']); ?>"
                                    target="_blank"
                                    aria-label="<?php echo e($socialLink['name']); ?>">
                                        <i class="fab <?php echo e($socialLink['icon']); ?>" aria-hidden="true"></i>
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php else: ?>
                        <ul>
                            <li><a href="https://www.facebook.com/masayatrip.ph" target="_blank" aria-label="facebook"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                            <li><a href="https://www.instagram.com/masayatrip.ph" target="_blank" aria-label="instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/masaya-trip-inc" target="_blank" aria-label="linkedin"><i class="fab fa-linkedin" aria-hidden="true"></i></a></li>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom CSS -->
    <?php if($footerSetting && $footerSetting->footer_custom_css): ?>
        <style>
            <?php echo $footerSetting->footer_custom_css; ?>

        </style>
    <?php endif; ?>

    <!-- Custom HTML -->
    <?php if($footerSetting && $footerSetting->footer_custom_html): ?>
        <?php echo $footerSetting->footer_custom_html; ?>

    <?php endif; ?>

    <!-- Custom JavaScript -->
    <?php if($footerSetting && $footerSetting->footer_custom_js): ?>
        <script>
            <?php echo $footerSetting->footer_custom_js; ?>

        </script>
    <?php endif; ?>

    <div id="particles-js"></div>
</footer>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const previewEl = document.getElementById('markdown-preview');
        const rawMarkdown = previewEl.dataset.markdown || '';

        // Decode twice to remove &amp; and others
        const parser = new DOMParser();
        let decoded = parser.parseFromString(rawMarkdown, 'text/html').documentElement.textContent;
        decoded = parser.parseFromString(decoded, 'text/html').documentElement.textContent;

        // Replace &nbsp; and non-breaking spaces
        decoded = decoded.replace(/&nbsp;| /g, ' ');

        // Collapse excessive spacing
        decoded = decoded.replace(/\s{2,}/g, ' ');

        previewEl.innerHTML = decoded.trim();
    });
</script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/components/footer.blade.php ENDPATH**/ ?>