<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Masaya Trip')</title>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('images/masaya-favicon.png', false) }}">
    <!-- Bootstrap core CSS -->
    <link href="{{ asset('customer/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <!--Custom CSS-->
    <link href="{{ asset('customer/css/style.css') }}" rel="stylesheet" type="text/css">
    <!--Plugin CSS-->
    <link href="{{ asset('customer/css/plugin.css') }}" rel="stylesheet" type="text/css">
    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('customer/fonts/line-icons.css') }}" type="text/css">
</head>

<body>
    <div class="container vh-100 d-flex flex-column justify-content-center align-items-center">
        <img src="{{ asset('images/masaya-logo.png') }}" class="img-fluid" alt="image" style="height: 3rem">
        <div class="w-100 d-flex justify-content-center align-items-center mt-5">
            <img style="max-width: 20rem;" src="{{ asset('images/landingAssets/construction.png', false) }}" alt="Construction" class="Construction">.
        </div>
        <h2 class="lh-1 mt-3 text-center">503 - Service Unavailable</h2>
        <p class="mb-4 text-center">The service is currently unavailable. Please try again later.</p>
        <a href="/" class="nir-btn-black">Go Back to Home</a>
    </div>

</body>

</html>
