<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>@yield('title', 'Diamond Hotel Manila')</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta content="OOZ  name="description" />
        <meta content="Diamond Hotel Manila" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="https://ems-dev-test.s3.ap-southeast-1.amazonaws.com/vms/logo-sm.png">

        <!-- App css -->
        <link rel="stylesheet" type="text/css" href={{asset('css/three-dots.css')}}>
        <link rel="stylesheet" type="text/css" href={{asset('css/cookiealert.css')}}>

        <!-- App js -->
        <script src={{asset('js/app.js')}}></script>

        {{-- CUSTOM UI SETTINGS --}}
        <link href={{asset('css/app.css')}} rel="stylesheet" type="text/css" />
        <link href={{asset('css/template.css')}} rel="stylesheet" type="text/css" />

        {{-- Additional Page Specific Header JS --}}
        @yield('customPageHeaderJS')

        {{-- Additional Page Specific CSS --}}
        @yield('customPageCSS')

        <style>
        </style>


    </head>

    <body class="@yield('customBodyClass')" id="body">
        {{-- <div id="loading">
            <div class="row w-100 h-100 p-0 m-0">
                <div class="col text-center mx-auto my-auto">
                    <div class="text-center mx-auto mb-1" style="max-width:150px;">
                        <img class="img-fluid" src="https://ems-dev-test.s3.ap-southeast-1.amazonaws.com/vms/logo-sm.png">
                    </div>
                    <p class="h2 fw-bold text-white">OOZ Deals</p>
                    <div class="dot-flashing mx-auto my-auto"></div>
                </div>
            </div>
        </div> --}}

        @yield('content')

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
        {{-- <script src={{asset('js/cookiealert.js')}}></script> --}}

        <script>
            $(window).on('load', function() {
                $('#loading').fadeOut("slow");
            });
        </script>

        <script>
            $(document).ready(function(){
            })
        </script>
    </body>

</html>
