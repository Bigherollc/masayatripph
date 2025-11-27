@extends('regularUser/layoutTemplate')
@section('title', 'Diamond Hotel Manila | HW Template')


@section('customPageHeaderJS')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/photoswipe@5.4.2/dist/photoswipe.min.css" rel="stylesheet">
@endsection

@section('customPageCSS')
    <style>
        .navbar{
            top:-90px;
        }
    </style>
@endsection

@section('customBodyClass')
    body-bg
@endsection


@section('content')
    <div class="menu-overlay vh-100 d-none">
        <div class="row m-0 px-md-5 px-0 pt-md-3 pt-3">
            <div class="col mt-3 mb-4 pt-md-0 pt-2">
                <div class="nav-menu">
                    <div id="nav-icon-overlay" class="open">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
            <div class="col p-0">
                <div class="nav-logo">
                    <img src={{asset('images/logo-dh-dark.png')}} class="mx-auto nav-logo-overlay" />
                </div>
            </div>
            <div class="col p-0 my-auto d-flex justify-content-end">
                {{-- <div class="text-center">
                    <a class="button book-now-btn offers-btn hidden-xs" href="javascript:void(0);">
                        Offers
                    </a>
                </div>
                <div class="text-center">
                    <a class="button book-now-btn vouchers-btn hidden-xs" href="/vouchers.html">
                        Vouchers
                    </a>
                </div>
                <div class="text-center">
                    <a class="button book-now-btn hidden-xs open-searchbox-338" href="#">
                        Book now
                    </a>
                </div> --}}
            </div>
        </div>
        <div class="row mt-5 m-0">
            <div class="col-12 menu-content p-0">
                <div class="mx-auto menu-items">
                    <ul class="text-md-center">
                        <li>
                            <a href="javascript:void(0);">STAY</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);">SPA</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">MEETINGS & EVENTS</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">WEDDINGS</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">DINING</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">OFFERS</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">DISCOVER</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">VOUCHERS</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">GALLERY</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">CONTACT US</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">ABOUT US</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">CHRISTMAS</a>    
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar bg-body-tertiary fixed-top ps-4 p-0 nav-down d-md-block d-none">
        <div class="container-fluid p-0 h-100">
            <div class="row d-flex justify-content-between h-100 w-100">
                <div class="col">
                    <div class="nav-menu" style="padding-top:28px;">
                        <div id="nav-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="nav-logo">
                        <img src={{asset('images/logo-dh.png')}} class="nav-logo-img mx-auto" />
                    </div>
                </div>
                <div class="col">

                </div>
            </div>


            {{-- <div class="cta-container d-block h-100" style="">
                <a class="button book-now-btn offers-btn hidden-xs h-100" href="javascript:void(0);">
                    Offers
                </a>

                <a class="button book-now-btn vouchers-btn hidden-xs h-100" href="/vouchers.html">
                    Vouchers
                </a>
                <a class="button book-now-btn hidden-xs h-100" href="#">
                    Book now
                </a>
            </div> --}}
        </div>
    </nav>
    <nav class="navbar-mobile bg-body-tertiary fixed-top ps-4 p-0 nav-down d-md-none d-block">
        <div class="container-fluid p-0 h-100">
            <div class="row d-flex justify-content-between h-100 w-100">
                <div class="col">
                    <div class="nav-menu" style="padding-top:28px;">
                        <div id="nav-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="nav-logo">
                        <img src={{asset('images/logo-dh.png')}} class="nav-logo-img mx-auto" />
                    </div>
                </div>
                <div class="col">

                </div>
            </div>


            {{-- <div class="cta-container d-block h-100" style="">
                <a class="button book-now-btn offers-btn hidden-xs h-100" href="javascript:void(0);">
                    Offers
                </a>

                <a class="button book-now-btn vouchers-btn hidden-xs h-100" href="/vouchers.html">
                    Vouchers
                </a>
                <a class="button book-now-btn hidden-xs h-100" href="#">
                    Book now
                </a>
            </div> --}}
        </div>
    </nav>
    <div class="main-container">
        <div class="banner-wrap bg-black">
            <div class="header-desktop position-absolute p-0 d-none d-lg-flex">
                <div class="nav-menu">
                    <div id="nav-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <div class="nav-logo">
                    <img src={{asset('images/logo-dh.png')}} class="nav-logo-img" />
                </div>
                <div class="cta-container d-block">
                    <a class="button book-now-btn offers-btn hidden-xs" href="javascript:void(0);">
                        Offers
                    </a>

                    <a class="button book-now-btn vouchers-btn hidden-xs" href="/vouchers.html">
                        Vouchers
                    </a>
                    <a class="button book-now-btn hidden-xs open-searchbox-338" href="#">
                        Book now
                    </a>
                </div>
            </div>
            <div class="ratio ratio-16x9 d-none d-md-block">
                <iframe class="banner-video" src="https://player.vimeo.com/video/834458786?autoplay=1&loop=1&background=1&mute=1&badge=0&amp;autopause=0&amp;quality_selector=1&amp;player_id=0&amp;app_id=58479" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" style="position:absolute;top:0;left:0;width:100%;height:100%;"></iframe>
            </div>
        </div>

        {{-- Description Section --}}
        <div class="row intro-content mt-4">
            <div class="inner-intro-content col text-center">
                <h1 class="display-6 custom-font-heading mb-4">THE DIAMOND EXPERIENCE</h1>
                <hr class="hr-main-title">
                <div class="custom-font-body mt-4">
                    <p>
                        Set against the magnificent golden sunset of the Manila Bay is Diamond Hotel Philippines, 
                        <br>
                        a 5-star hotel minutes away from the airport, convention centers, cultural sites, historical landmarks and shopping destinations.
                    </p>
                    <p>
                        Luxurious function rooms are available for corporate events, meetings, weddings and parties.
                    </p>
                    <p>
                        The Health Club and Spa, swimming pool, outdoor whirlpool, and gym are all perfect for a stay filled with recreational and fitness activities.
                    </p>
                    <p>
                        The hotel has a variety of restaurants and bars specializing in different cuisines, offering guests dining options.
                    </p>
                    <p>
                        Guests are assured of comfort, luxury and impeccable service at the Jewel by the Bay.
                    </p>
                    <p>
                        Stay and experience the renowned Diamond Service by the hotel's gracious associates.
                    </p>
                </div>
            </div>
        </div>

        {{-- Highlight Section --}}
        <div class="row intro-content mt-4">
            <div class="col-12 inner-intro-content text-center">
                <h1 class="display-6 custom-font-heading mb-4">WHAT WE OFFER</h1>
                <hr class="hr-main-title">
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-7 col-12 pe-md-4">
                <a href="javascript:void(0);">
                    <div class="highlight-placeholder-img object-fit-cover overflow-hidden">
                        <img src={{asset('images/template/room.jpg')}} class="img-fluid w-100 h-100 zoom-img" />
                    </div>
                    <div class="highlight-placeholder-title-mobile d-block d-md-none w-100 d-flex align-items-center justify-content-center text-white">
                        <div class="box-text text-center">
                            <h1 class="fs-1 custom-font-heading mb-1">STAY</h1>
                            <p class="text-uppercase border-bottom read-more m-auto" style="">Read More</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-5 ps-4 d-none d-md-block">
                <a href="javascript:void(0);">
                    <div class="highlight-placeholder-title w-100 h-100 d-flex align-items-center justify-content-center text-white">
                        <div class="box-text">
                            <h1 class="fs-1 custom-font-heading mb-3 ">STAY</h1>
                            <p class="text-uppercase border-bottom read-more m-auto" style="">Read More</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-5 pe-4 d-none d-md-block">
                <a href="javascript:void(0);">
                    <div class="highlight-placeholder-title w-100 h-100 d-flex align-items-center justify-content-center text-white">
                        <div class="box-text text-center">
                            <h1 class="fs-1 custom-font-heading mb-3">WEDDINGS</h1>
                            <p class="text-uppercase border-bottom read-more m-auto" style="">Read More</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-7 col-12 ps-md-4">
                <a href="javascript:void(0);">
                    <div class="highlight-placeholder-img object-fit-cover overflow-hidden">
                        <img src={{asset('images/template/wedding.jpg')}} class="img-fluid w-100 h-100 zoom-img" />
                    </div>
                    <div class="highlight-placeholder-title-mobile d-block d-md-none w-100 d-flex align-items-center justify-content-center text-white">
                        <div class="box-text text-center">
                            <h1 class="fs-1 custom-font-heading mb-1">WEDDINGS</h1>
                            <p class="text-uppercase border-bottom read-more m-auto" style="">Read More</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12">
                <a href="javascript:void(0);">
                    <div class="highlight-placeholder-title-full w-100 h-100 d-flex align-items-center justify-content-center text-white">
                        <div class="box-text">
                            <h1 class="fs-1 custom-font-heading mb-3">MEETING & EVENTS</h1>
                            <p class="text-uppercase border-bottom read-more m-auto" style="">Read More</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-7 col-12 pe-md-4">
                <a href="javascript:void(0);">
                    <div class="highlight-placeholder-img object-fit-cover overflow-hidden">
                        <img src={{asset('images/template/spa.jpg')}} class="img-fluid w-100 h-100 zoom-img" />
                    </div>
                    <div class="highlight-placeholder-title-mobile d-block d-md-none w-100 d-flex align-items-center justify-content-center text-white">
                        <div class="box-text text-center">
                            <h1 class="fs-1 custom-font-heading mb-1">SPA</h1>
                            <p class="text-uppercase border-bottom read-more m-auto" style="">Read More</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-5 ps-4 d-none d-md-block">
                <a href="javascript:void(0);">
                    <div class="highlight-placeholder-title w-100 h-100 d-flex align-items-center justify-content-center text-white">
                        <div class="box-text">
                            <h1 class="fs-1 custom-font-heading mb-3 text-center">SPA</h1>
                            <p class="text-uppercase border-bottom read-more m-auto" style="">Read More</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-5 pe-4 d-none d-md-block">
                <a href="javascript:void(0);">
                    <div class="highlight-placeholder-title w-100 h-100 d-flex align-items-center justify-content-center text-white">
                        <div class="box-text">
                            <h1 class="fs-1 custom-font-heading mb-3">DINING</h1>
                            <p class="text-uppercase border-bottom read-more m-auto" style="">Read More</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-7 col-12 ps-md-4">
                <a href="javascript:void(0);">
                    <div class="highlight-placeholder-img object-fit-cover overflow-hidden">
                        <img src={{asset('images/template/dining.jpg')}} class="img-fluid w-100 h-100 zoom-img" />
                    </div>
                    <div class="highlight-placeholder-title-mobile d-block d-md-none w-100 d-flex align-items-center justify-content-center text-white">
                        <div class="box-text text-center">
                            <h1 class="fs-1 custom-font-heading mb-1">DINING</h1>
                            <p class="text-uppercase border-bottom read-more m-auto" style="">Read More</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        {{-- Gallery Section --}}
        <div class="row intro-content mt-5">
            <div class="col-12 inner-intro-content text-center">
                <h1 class="display-6 custom-font-heading mb-4 text-uppercase">Gallery</h1>
                <hr class="hr-main-title">
            </div>
        </div>

        <div class="row pb-5">
            <div class="col-12">
                <!-- Swiper -->
                <div class="swiper gallery-swiper" id="my-gallery">
                    <ul class="swiper-wrapper" itemscope itemtype="http://schema.org/ImageGallery">
                        <!-- Slides -->
                        <li id="slide_1" class="swiper-slide" itemprop="associatedMedia" itemscope itemtype="http://schema.org/ImageObject">
                            <a
                            itemprop="contentUrl"
                            href="{{asset('images/template/room.jpg')}}"
                            data-pswp-width="1283"
                            data-pswp-height="853"
                            target="_blank"
                            >
                           <img
                                src="{{asset('images/template/room.jpg')}}"
                                alt=""
                                itemprop="thumbnail" alt="Image 1 description"
                                />
                         </a>
                        </li>
                        <li id="slide_2"  class="swiper-slide" itemprop="associatedMedia" itemscope itemtype="http://schema.org/ImageObject">
                            <a
                            itemprop="contentUrl"
                            href="{{asset('images/template/wedding.jpg')}}"
                            data-pswp-width="1279"
                            data-pswp-height="853"
                            target="_blank"
                            >
                            <img
                                src="{{asset('images/template/wedding.jpg')}}"
                                alt=""
                                itemprop="thumbnail" alt=""
                                />
                            </a>
                        </li>
                        <li id="slide_3"  class="swiper-slide" itemprop="associatedMedia" itemscope itemtype="http://schema.org/ImageObject">
                            <a
                            itemprop="contentUrl"
                            href="{{asset('images/template/conference.jpg')}}"
                            data-pswp-width="1280"
                            data-pswp-height="853"
                            target="_blank"
                            >
                            <img
                                src="{{asset('images/template/conference.jpg')}}"
                                alt=""
                                itemprop="thumbnail" alt=""
                                />
                            </a>
                        </li>

                        <li id="slide_4"  class="swiper-slide" itemprop="associatedMedia" itemscope itemtype="http://schema.org/ImageObject">
                            <a
                            itemprop="contentUrl"
                            href="{{asset('images/template/dining.jpg')}}"
                            data-pswp-width="1920"
                            data-pswp-height="1280"
                            target="_blank"
                            >
                            <img
                                src="{{asset('images/template/dining.jpg')}}"
                                alt=""
                                itemprop="thumbnail" alt=""
                                />
                            </a>
                        </li>

                        <li id="slide_5"  class="swiper-slide" itemprop="associatedMedia" itemscope itemtype="http://schema.org/ImageObject">
                            <a
                            itemprop="contentUrl"
                            href="{{asset('images/template/spa.jpg')}}"
                            data-pswp-width="1279"
                            data-pswp-height="853"
                            target="_blank"
                            >
                            <img
                                src="{{asset('images/template/spa.jpg')}}"
                                alt=""
                                itemprop="thumbnail" alt=""
                                />
                            </a>
                        </li>
                    </ul>
                    <!-- If we need pagination -->
                    <div class="swiper-pagination"></div>
                
                    <!-- If we need navigation buttons -->
                    <div class="swiper-button-prev d-none"></div>
                    <div class="swiper-button-next d-none"></div>
                </div>
            </div>
        </div>

        {{-- Footer Section --}}
        <footer class="footer mt-5 text-light">
            <div class="container">
                    <div class="row">
                        <div class="col-md-4 col-12 mb-md-0 mb-5 pb-3 footer-links">
                            <p class="custom-font-heading fw-bold" style="font-size:20px;">
                                Diamond Hotel Online Shopping
                            </p>
                            <p class="mb-1 fw-light">
                                <a href="javascript:void(0);">
                                    About Diamond Hotel Online Shopping
                                </a>
                            </p>
                            <p class="mb-1 fw-light">
                                <a href="javascript:void(0);">
                                    Contact Us
                                </a>
                            </p>
                            <p class="mb-1 fw-light">
                                <a href="javascript:void(0);">
                                    Privacy Policy
                                </a>
                            </p>
                            <p class="mb-1 fw-light">
                                <a href="javascript:void(0);">
                                    Terms & Conditions
                                </a>
                            </p>
                            <p class="mb-1 fw-light">
                                <a href="javascript:void(0);">
                                    Back to Website
                                </a>
                            </p>
                        </div>
                        <div class="col-md-4 col-12 mb-md-0 mb-5 pb-3 footer-signup">
                            <p class="custom-font-heading fw-bold" style="font-size:20px;">
                                Newsletter Signup
                            </p>
                            <p class="mb-1 fw-light">
                                To receive news & special offers from Diamond Hotel please enter your email below.
                            </p>
    
                            <div class="input-group mb-3 sign-up-form">
                                <input type="text" class="form-control form-control-sm border-0 me-1 input-signup" placeholder="Email Address" aria-label="Email Address" aria-describedby="buttonSignUp">
                                <button class="btn btn-signup" type="button" id="buttonSignUp">Subscribe</button>
                            </div>
                            <span>We'll never share your email address with a third-party.</span>
                        </div>
                        <div class="col-md-4 col-12 mb-md-0 mb-5 pb-3 footer-signup ">
                            <div class="float-md-end">
                                <p class="custom-font-heading fw-bold" style="font-size:20px;">
                                    Connect with us
                                </p>

                                <ul class="social-links">
                                    <li><a href="http://www.facebook.com/diamondhotelph" target="blank_"><i class="fa-brands fa-facebook-f fa-lg"></i></a></li>
                                    <li><a href="http://twitter.com/DiamondHotelPh" target="blank_"><i class="fa-brands fa-x-twitter fa-lg"></i></a></li>
                                    <li><a href="https://www.instagram.com/DiamondHotelPh" target="blank_"><i class="fa-brands fa-instagram fa-lg"></i></a></li>
                                    <li><a href="http://www.pinterest.com/DiamondHotelPh/" target="blank_"><i class="fa-brands fa-pinterest fa-lg"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
            </div>

        </footer>
        <div class="row">
            <div class="col-12 copyright">
                <div class="copyright">Diamond Hotel <b>Online Shopping</b> ©Copyright All Rights Reserved 2023</div>
            </div>
        </div>
    </div>
@endsection


@section('customPageJS')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    {{-- Swiper JS --}}
    <script>
    var swiper = new Swiper(".gallery-swiper", {
        // Responsive breakpoints
        breakpoints: {
            640: {
                slidesPerView: 1,
            },
                768: {
                slidesPerView: 2,
                spaceBetween: 40,
            },
                1024: {
                slidesPerView: 4,
            },
        },
        spaceBetween: 10,
        // centeredSlides: true,
        grabCursor: true,
        // effect: "creative",
        // creativeEffect: {
        //     prev: {
        //     translate: ["-50%", 0, -1],
        //     },
        //     next: {
        //     translate: ["100%", 0, 0],
        //     },
        // },
        // If we need pagination
        loop: true,
        pagination: {
            el: '.swiper-pagination',
            clickable: true, /* false by deafult */
            // dynamicBullets: true,
            renderBullet: function(index, className) {
            return '<span class="' + className + '">' + "</span>";
            // return '<span class="' + className + '">' + (index + 1) + "</span>";
            }
        },
        // Navigation arrows
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        /* remove/comment to stop autoplay   */
        autoplay: { 
            delay: 333000,
            disableOnInteraction: false
        },
        // keyboard control
        keyboard: {
            enabled: true,
        },            
    });
    </script>

    {{-- Photoswipe JS --}}
    <script type="module">

    import PhotoSwipeLightbox from 'https://unpkg.com/photoswipe@5.4.2/dist/photoswipe-lightbox.esm.js';
    import PhotoSwipe from 'https://unpkg.com/photoswipe@5.4.2/dist/photoswipe.esm.js';

        const photo_swipe_options = {
            gallery: '#my-gallery',
            pswpModule: PhotoSwipe,
            // set background opacity
            bgOpacity: 1,
            showHideOpacity: true,
            children: 'a',
            loop: true,
            showHideAnimationType: 'fade', /* options: fade, zoom, none */

            /* Click on image moves to the next slide */
            imageClickAction: 'next',
            tapAction: 'next',

            /* ## Hiding a specific UI element ## */
            zoom: false,
            close: true,
            counter: true,
            arrowKeys: true,
            /* ## Options ## */
            bgOpacity: "0.8",/* deafult: 0.8 */
            wheelToZoom: true, /* deafult: undefined */
        };

        const lightbox = new PhotoSwipeLightbox(photo_swipe_options);

        lightbox.init();

        lightbox.on('change', () => {
            const { pswp } = lightbox;
            swiper.slideTo(pswp.currIndex, 0, false);
            //console.log('Slide index', pswp.currIndex);
            //console.log('Slide object', pswp.currSlide);
            //console.log('Slide object data', pswp.currSlide.data);
        });

        lightbox.on('afterInit', () => {
            const { pswp } = lightbox;
            if(swiper.params.autoplay.enabled){
                swiper.autoplay.stop();
            };
            console.log('afterInit');
        });

        lightbox.on('closingAnimationStart', () => {
            //console.log('closingAnimationStart');
            const { pswp } = lightbox;
            swiper.slideTo(pswp.currIndex, 0, false);
            /* if autoplay enabled == true -> autoplay.start() when close lightbox */
            if(swiper.params.autoplay.enabled){
                swiper.autoplay.start();
            }
        });
    </script>

    <script>
        $(document).ready(function(){
            $('#nav-icon, #nav-icon-overlay').click(function(){
                if ($('#nav-icon-overlay').hasClass('.open') == 1) {
                    $('#nav-icon-overlay').toggleClass('open');
                }else{}
                $('#nav-icon').toggleClass('open');
                $('.menu-overlay').toggleClass('d-none');
            });


            var prev = 0;
            var $window = $(window);
            var nav = $('.navbar');
            var headerDesktop = $('.header-desktop');

            $window.on('scroll', function(){
                var scrollTop = $window.scrollTop();
                nav.toggleClass('show', scrollTop > prev);
                headerDesktop.toggleClass('hide', scrollTop > prev);
                prev = scrollTop;
            });
        });

        
    </script>
@endsection

