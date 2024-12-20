<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>@yield('title', 'OOZ Deals')</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="https://ems-dev-test.s3.ap-southeast-1.amazonaws.com/vms/logo-sm.png">

        <!-- App css -->
        <link rel="stylesheet" type="text/css" href={{asset('css/three-dots.css')}}>
        <link rel="stylesheet" type="text/css" href={{asset('css/cookiealert.css')}}>
        <link rel="stylesheet" type="text/css" href={{asset('css/newPage.css')}}>

        <!-- App js -->
        <script src={{asset('js/app.js')}}></script>

        {{-- CUSTOM UI SETTINGS --}}
        @inject('vms', 'App\Services\VMSServices')
            <link href={{asset('css/app.css')}} rel="stylesheet" type="text/css" />
            <style>
                #navBar {
                    background-color:#03243b;
                }
                #tabs {
                    background-color: #11344d !important; 
                }
            </style>


        {{-- Additional Page Specific Header JS --}}
        @yield('customPageHeaderJS')

        {{-- Additional Page Specific CSS --}}
        @yield('customPageCSS')

        <script>
        function validateMobileNumber() {
            // Get the input value
            var mobileNumber = document.getElementById("mobileNumber").value;

            // Define a regular expression pattern for a valid mobile number
            var pattern = /^09\d{9}$/;

            // Test if the input matches the pattern and contains only numeric characters
            if (pattern.test(mobileNumber) && /^\d+$/.test(mobileNumber)) {
                // Valid mobile number
                // alert("Valid mobile number: " + mobileNumber);
            } else {
                // Invalid mobile number
                alert("Invalid mobile number. Please enter a 11-digit number starting with '09' and containing only numeric characters.");
            }
        }
    </script>
    </head>

    <body class="@yield('customBodyClass')" id="body">
        <div id="loading">
            <div class="row w-100 h-100 p-0 m-0">
                <div class="col text-center mx-auto my-auto">
                    <div class="text-center mx-auto mb-1" style="max-width:150px;">
                        <img class="img-fluid" src="https://ems-dev-test.s3.ap-southeast-1.amazonaws.com/vms/logo-sm.png">
                    </div>
                    <p class="h2 fw-bold text-white">OOZ Deals</p>
                    <div class="dot-flashing mx-auto my-auto"></div>
                </div>
            </div>
        </div>

        @yield('content')

        <section id="before-footer">
            <div class="bg-grey">
                <div class="container">
                    <div class="row justify justify-content-center">
                        <div class="col-12 col-lg-9 col-xl-8">
                            <form class="">
                                
                                <div class="card card-footer">
                                    <div class="row justify-content-center">
                                    <div class="col-md-9 col-11">
                                    <div class="row mt-0">
                                        <div class="col-md-12 ">
                                            <h4 class="text-center heading">Be a member</h4>
                                            <p class="text-center sub-heading">Register Now! and Enjoy our great deals and discounts</p>
                                        </div>
                                    </div>

                                </div>
                                </div>
                                </div>
                            </form>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>
            <!-- FOOTER SECTION -->
        <!-- Footer -->
        <footer class="text-center text-white" style="background-color: #212020;">
          <!-- Grid container -->
          <div class="container">
            <!-- Section: Links -->
            <section class="mt-0">
              <!-- Grid row-->
              <div class="row text-center d-flex justify-content-center pt-5">
                <!-- Grid column -->
                <div class="col-md-2">
                  <h6 class="text-uppercase font-weight-bold">
                    <a
                      href="#!"
                      class="text-white text-decoration-none"
                    >
                      About us
                    </a>
                  </h6>
                </div>
                <!-- Grid column -->
  
                <!-- Grid column -->
                <div class="col-md-2">
                  <h6 class="text-uppercase font-weight-bold">
                    <a
                      href="#!"
                      class="text-white text-decoration-none"
                    >
                      Products
                    </a>
                  </h6>
                </div>
                <!-- Grid column -->
  
                <!-- Grid column -->
                <div class="col-md-2 ">
                  <h6 class="text-uppercase font-weight-bold">
                    <a
                      href="#!"
                      class="text-white text-decoration-none"
                    >
                      Awards
                    </a>
                  </h6>
                </div>
                <!-- Grid column -->
  
                <!-- Grid column -->
                <div class="col-md-2">
                  <h6 class="text-uppercase font-weight-bold">
                    <a
                      href="#!"
                      class="text-white text-decoration-none"
                    >
                      Help
                    </a>
                  </h6>
                </div>
                <!-- Grid column -->
  
                <!-- Grid column -->
                <div class="col-md-2">
                  <h6 class="text-uppercase font-weight-bold">
                    <a
                      href="#!"
                      class="text-white text-decoration-none"
                    >
                      Contact
                    </a>
                  </h6>
                </div>
                <!-- Grid column -->
              </div>
              <!-- Grid row-->
            </section>
            <!-- Section: Links -->
  
            <hr class="my-5" />
  
            <!-- Section: Social -->
            <section id="social-footer" class="text-center mb-5">
              <a href="" class="me-4 text-decoration-none">
                <i class="bi bi-facebook"></i>
              </a>
              <a href="" class="me-4 text-decoration-none">
                <i class="bi bi-twitter"></i>
              </a>
              <a href="" class="me-4 text-decoration-none">
                <i class="bi bi-instagram"></i>
              </a>
              <a href="" class="me-4 text-decoration-none">
                <i class="bi bi-google"></i>
              </a>
              <a href="" class="me-4 text-decoration-none">
                <i class="bi bi-youtube"></i>
              </a>
            </section>
            <!-- Section: Social -->
          </div>
          <!-- Grid container -->
  
          <!-- Copyright -->
          <div
            class="text-center p-3"
            style="background-color: rgba(0, 0, 0, 0.2);"
          >
            © 202 Copyright:
            <a class="text-white text-decoration-none" href="#">
              ONE OVER ZERO
            </a>
          </div>
          <!-- Copyright -->
        </footer>
        <!-- Footer -->
      <!-- END OF FOOTER SECTION -->

        {{-- Additional Page Specific JS --}}
        @yield('customPageJS')

        {{-- Cookie Alert --}}
        {{-- <div class="alert text-center cookiealert" role="alert">
            <b>Do you like cookies?</b> &#x1F36A; We use cookies to ensure you get the best experience on our website. <a href="/privacy-policy" target="_blank">Learn more</a>

            <button type="button" class="btn btn-primary btn-sm acceptcookies">
                I Agree
            </button>
        </div> --}}
        
        
        {{-- End Cookie Alert --}}
        <script src={{asset('js/cookiealert.js')}}></script>

        <script>
            $(window).on('load', function() {
                $('#loading').fadeOut("slow");
            });
            // const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
            // const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl, 
            //     {
            //         html: true,
            //         trigger: 'focus',
            //         sanitize: false
            //     }
            // ))
        </script>

        <script>
            $(document).ready(function(){
                // Nav Tabs
                tabs = document.getElementById('tabs');
  
                // Get the element's background color
                tabsColor = window.getComputedStyle(tabs, null).getPropertyValue('background-color');

                // Call lightOrDark function to get the brightness (light or dark)
                tabBrightness = lightOrDark(tabsColor);
                
                // If the background color is dark, add the light-text class to it
                if(tabBrightness == 'dark') {
                    $('#navItems>li>a').addClass('light-text')
                }
                else {
                    $('#navItems>li>a').addClass('dark-text')
                }

                // Nav bar
                navBar = document.getElementById('navBar');
                navBarColor = window.getComputedStyle(navBar, null).getPropertyValue('background-color');
                navBarBrightness = lightOrDark(navBarColor);
                if(navBarBrightness == 'dark') {

                    $('#brandNav').addClass('light-text')
                    $('#cartNav').addClass('light-text')
                    $('.nav-text').addClass('light-text')
                }
                else {
                    
                    $('#brandNav').addClass('dark-text')
                    $('#cartNav').addClass('dark-text')
                    $('.nav-text').addClass('dark-text')
                }
            })
            function lightOrDark(color) {

            // Check the format of the color, HEX or RGB?
            if (color.match(/^rgb/)) {

                // If HEX --> store the red, green, blue values in separate variables
                color = color.match(/^rgba?\((\d+),\s*(\d+),\s*(\d+)(?:,\s*(\d+(?:\.\d+)?))?\)$/);

                r = color[1];
                g = color[2];
                b = color[3];
            } 
            else {

                // If RGB --> Convert it to HEX: http://gist.github.com/983661
                color = +("0x" + color.slice(1).replace( 
                    color.length < 5 && /./g, '$&$&'
                )
                        );

                r = color >> 16;
                g = color >> 8 & 255;
                b = color & 255;
            }

            // HSP (Highly Sensitive Poo) equation from http://alienryderflex.com/hsp.html
            hsp = Math.sqrt(
                0.299 * (r * r) +
                0.587 * (g * g) +
                0.114 * (b * b)
            );

            // Using the HSP value, determine whether the color is light or dark
            if (hsp>127.5) {

            return 'light';
            } 
            else {

            return 'dark';
            }
        }
        </script>
    </body>

</html>

