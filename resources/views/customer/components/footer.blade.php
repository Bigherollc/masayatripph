@inject('generalSetting', 'App\Models\GeneralSetting')
@php
    $siteSetting = $generalSetting->where('category', 'site_settings')->first();
    $footerSetting = $generalSetting->where('category', 'footer_setting')->first();

    $values = (array) $footerSetting->payload;

    $allEmpty = collect($values)->every(function ($value) {
        return empty($value) && $value !== 0 && $value !== '0';
    });
    $footerLinks = $footerSetting->payload ?? [];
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
    {{$allEmpty ? 'All empty' : 'not empty'}}
    @if(!$allEmpty)  
    <div class="footer-upper pt-5">
        <div class="container">
            <div class="row ">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-5 pt-5">                                                              
                    <div class="footer-about">
                        <a href="/">
                            @if ($siteSetting && isset($siteSetting->payload['footer_light_logo']))
                                <img src="{{ Storage::disk('wasabi')->temporaryUrl($siteSetting->payload['footer_light_logo'], now()->addMinutes(30)) }}"
                                    alt="image">
                            @else
                                <img src="{{ asset('images/masaya-logo.png') }}" class="footer-logo" alt="image">
                            @endif
                        </a>
                       @if ($footerSetting)
                            <ul class="d-flex flex-column gap-3 mt-2">
                                @if (!empty($footerSetting->payload['contact_phone']))
                                    <li class="text-white">
                                        <strong>{{ __('messages.phone_number') }}:</strong>
                                        {{ $footerSetting->payload['contact_phone'] }}
                                    </li>
                                @endif

                                @if (!empty($footerSetting->payload['contact_location']))
                                    <li class="text-white">
                                        <strong>{{ __('messages.location') }}:</strong>
                                        {{ $footerSetting->payload['contact_location'] }}
                                    </li>
                                @endif

                                @if (!empty($footerSetting->payload['contact_email']))
                                    <li class="text-white">
                                        <strong>{{ __('messages.email') }}:</strong>
                                        <a href="mailto:{{ $footerSetting->payload['contact_email'] }}" class="text-white">
                                            {{ $footerSetting->payload['contact_email'] }}
                                        </a>
                                    </li>
                                @endif

                                @if (!empty($footerSetting->payload['contact_website']))
                                    <li class="text-white">
                                        <strong>{{ __('messages.website') }}:</strong>
                                        <a href="{{ Str::startsWith($footerSetting->payload['contact_website'], ['http://', 'https://']) 
                                                    ? $footerSetting->payload['contact_website'] 
                                                    : 'https://' . $footerSetting->payload['contact_website'] }}"
                                        class="text-white">
                                            {{ $footerSetting->payload['contact_website'] }}
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        @else
                            <ul class="d-flex flex-column gap-3 mt-2">
                                <li class="text-white">
                                    <strong>{{ __('messages.phone_number') }}:</strong>
                                    +63 917 1131791 / +63 2 88019702
                                </li>
                                <li class="text-white">
                                    <strong>{{ __('messages.location') }}:</strong>
                                    Unit 604 Alabang Business Tower, 1216 Acacia Avenue, Madrigal Business Park, Ayala Alabang, Muntinlupa City, 1780
                                </li>
                                <li class="text-white">
                                    <strong>{{ __('messages.email') }}:</strong>
                                    <a href="mailto:booking@masayatrip.com" class="text-white">booking@masayatrip.com</a>
                                </li>
                                <li class="text-white">
                                    <strong>{{ __('messages.website') }}:</strong>
                                    <a href="https://www.masayatrip.com/" class="text-white">www.masayatrip.com</a>
                                </li>
                            </ul>
                        @endif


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
                    <p class="m-0 white">{{ __('messages.default_copyright') }}</p>
                </div>
                <div class="social-links py-1">
                    @if(isset($footerSetting->payload['social_links']))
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
