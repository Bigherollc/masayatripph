@inject('generalSetting', 'App\Models\GeneralSetting')
@php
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
@endphp

<style>
    #loom-companion-mv3 {
        display: none !important;
    }
</style>

<!-- footer starts -->
<footer style="background-image: url({{ asset('customer/images/background_pattern.png') }}); padding: 54px 0 24px 0; padding: 84px 0 24px 0;">
    <div class="section-shape top-0" style="background-image: url({{ asset('customer/images/shape8.png') }});"></div>    
    @if(!$allEmpty)  
    <div class="footer-upper pt-5">
        <div class="container">
            <div class="row ">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-5 pt-5">                                                              
                    <div id="markdown-preview"
                        data-markdown="{{ htmlentities($footerSetting->payload['footer_markdown'] ?? '') }}">
                    </div>

                </div>
                <div class="col-xl-4 col-lg-3 col-md-6 col-sm-12 mb-5 pt-5">
                    <h3 class="text-white">{{ __('messages.quick_link') }}</h3>                    

                    <div class="row ">
                        @php
                            $chunkedLinks = collect($quickLinks)->chunk(ceil(count($quickLinks) / 2));
                        @endphp
                        @foreach ($chunkedLinks as $chunk)
                            <div class="col-md-{{ 12 / $chunkedLinks->count() }} mb-3">
                                <ul class="d-flex flex-column gap-4">
                                    @foreach ($chunk as $link)
                                        @php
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
                                        @endphp
                                        <li>
                                            <a href="{{ $link['url'] }}" class="footer-link">
                                                <span></span>
                                                {{ __('messages.' . $finalKey, [], null, $link['name']) }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="col-xl-4 col-lg-5 col-md-12 col-sm-12 mb-4">
                    @include('customer.components.subscriptionForm')
                </div>

            </div>
        </div>
    </div>

    @endif

    <div class="footer-copyright">
        <div class="container">
            <div class="copyright-inner rounded p-3 d-md-flex align-items-center justify-content-between">
                <div class="copyright-text">
                    <p class="m-0 white">{{ $footerSetting->payload['credits_webpage'] }}</p>
                </div>
                <div class="social-links py-1">
                    @if($footerSetting && isset($footerSetting->payload['social_links']))
                        <ul class="d-flex gap-3">
                            @foreach($footerSetting->payload['social_links'] as $socialLink)
                                <li>
                                    <a href="{{ Str::startsWith($socialLink['url'], ['http://', 'https://']) ? $socialLink['url'] : 'https://' . $socialLink['url'] }}"
                                    target="_blank"
                                    aria-label="{{ $socialLink['name'] }}">
                                        <i class="fab {{ $socialLink['icon'] }}" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <ul>
                            <li><a href="https://www.facebook.com/masayatrip.ph" target="_blank" aria-label="facebook"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                            <li><a href="https://www.instagram.com/masayatrip.ph" target="_blank" aria-label="instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/masaya-trip-inc" target="_blank" aria-label="linkedin"><i class="fab fa-linkedin" aria-hidden="true"></i></a></li>
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Custom CSS -->
    @if($footerSetting && $footerSetting->footer_custom_css)
        <style>
            {!! $footerSetting->footer_custom_css !!}
        </style>
    @endif

    <!-- Custom HTML -->
    @if($footerSetting && $footerSetting->footer_custom_html)
        {!! $footerSetting->footer_custom_html !!}
    @endif

    <!-- Custom JavaScript -->
    @if($footerSetting && $footerSetting->footer_custom_js)
        <script>
            {!! $footerSetting->footer_custom_js !!}
        </script>
    @endif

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
