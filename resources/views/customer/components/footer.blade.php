@inject('generalSetting', 'App\Models\GeneralSetting')
@php
    $siteSetting = $generalSetting->where('category', 'site_settings')->first();
    $footerSetting = $generalSetting->where('category', 'footer_setting')->first();
@endphp

<style>
    #loom-companion-mv3 {
        display: none !important;
    }
</style>

<!-- footer starts -->
<footer style="background-image: url({{ asset('customer/images/background_pattern.png') }}); padding: 54px 0 24px 0; padding: 84px 0 24px 0;">
    <div class="section-shape top-0" style="background-image: url({{ asset('customer/images/shape8.png') }});"></div>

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
                        {{-- <p class="mt-3 mb-5 white pe-3 ">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Odio suspendisse leo neque
                            iaculis molestie sagittis maecenas aenean eget molestie sagittis.
                        </p> --}}
                        @if($footerSetting)
                        <ul class="d-flex flex-column gap-3 mt-2">
                            <li class="text-white"><strong>Phone Number:</strong> {{ $footerSetting->payload['contact_phone'] }}</li>
                            <li class="text-white"><strong>Location:</strong> {{ $footerSetting->payload['contact_location'] }}</li>
                            <li class="text-white"><strong>Email:</strong> <a href="mailto:{{ $footerSetting->payload['contact_email'] }}" class="text-white">{{ $footerSetting->payload['contact_email'] }}</a></li>
                            <li class="text-white"><strong>Website:</strong> <a href="{{ Str::startsWith($footerSetting->payload['contact_website'], ['http://', 'https://']) ? $footerSetting->payload['contact_website'] : 'https://' . $footerSetting->payload['contact_website'] }}" class="text-white">{{ $footerSetting->payload['contact_website'] }}</a></li>
                        </ul>
                        @else
                        <ul class="d-flex flex-column gap-3 mt-2">
                            <li class="text-white"><strong>Phone Number:</strong> +63 917 1131791 /+63 2 88019702</li>
                            <li class="text-white"><strong>Location:</strong> Unit 604 Alabang Business Tower, 1216 Acacia Avenue, Madrigal Business Park, Ayala Alabang, Muntinlupa City, 1780</li>
                            <li class="text-white"><strong>Email:</strong> <a href="mailto:booking@masayatrip.com" class="text-white">booking@masayatrip.com</a></li>
                            <li class="text-white"><strong>Website:</strong> <a href="https://www.masayatrip.com/" class="text-white">www.masayatrip.com</a></li>
                        </ul>
                        @endif

                    </div>
                </div>
                <div class="col-xl-4 col-lg-3 col-md-6 col-sm-12 mb-5 pt-5">
                    <h3 class="text-white">Quick link</h3>

                    <div class="row ">
                        <div class="col-md-4 mb-3">
                            <ul class="d-flex flex-column gap-4">
                                <li>
                                    <a class="footer-link" href="{{ Module::has('Hotels') ? '/hotels' : '/listHotel' }}">
                                        <span></span>
                                        Hotel
                                    </a>
                                </li>
                                <li><a class="footer-link" href="/listDestination"> <span></span>Destination</a></li>
                                <li><a class="footer-link" href="/listVisa"><span></span>Visa</a></li>
                                <li><a class="footer-link" href="/dining"><span></span>Dining</a></li>

                            </ul>
                        </div>
                        <div class="col-md-8 mb-3">
                            <ul class="d-flex flex-column gap-4">
                                <li><a class="footer-link" href="/community"><span></span>Community</a></li>
                                <li><a class="footer-link" href="/privacy-policy"><span></span>Privacy Policy</a></li>
                                <li><a class="footer-link" href="/terms-and-conditions"><span></span>Terms &amp; Conditions</a></li>
                                <li>
                                    @if (Auth::user())
                                        <a class="footer-link text-white" href="/membership/my-account#masaya-points"><span></span>Buy Masaya Point</a>
                                    @else
                                        <a class="footer-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal"><span></span>Buy Masaya Point</a>
                                    @endif

                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5 col-md-12 col-sm-12 mb-4">
                    @include('customer.components.subscriptionForm')
                </div>

            </div>
        </div>
    </div>

    <div class="footer-copyright">
        <div class="container">
            <div class="copyright-inner rounded p-3 d-md-flex align-items-center justify-content-between">
                <div class="copyright-text">
                    @if($footerSetting)
                        <p class="m-0 white">{{ $footerSetting->payload['credits_webpage'] }}</p>
                    @else
                    <p class="m-0 white">2024 Masaya Trip Inc. All rights reserved.</p>
                    @endif

                </div>
                <div class="social-links py-1">
                    @if($footerSetting)
                    <ul>
                        <li><a href="{{ Str::startsWith($footerSetting->payload['social_facebook'], ['http://', 'https://']) ? $footerSetting->payload['social_facebook'] : 'https://' . $footerSetting->payload['social_facebook'] }}" target="_blank" aria-label="facebook"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                        <li><a href="{{ Str::startsWith($footerSetting->payload['social_instagram'], ['http://', 'https://']) ? $footerSetting->payload['social_instagram'] : 'https://' . $footerSetting->payload['social_instagram'] }}" target="_blank" aria-label="instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                        <li><a href="{{ Str::startsWith($footerSetting->payload['social_linkedin'], ['http://', 'https://']) ? $footerSetting->payload['social_linkedin'] : 'https://' . $footerSetting->payload['social_linkedin'] }}" target="_blank" aria-label="linkedin"><i class="fab fa-linkedin" aria-hidden="true"></i></a></li>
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
    <div id="particles-js"></div>
</footer>
