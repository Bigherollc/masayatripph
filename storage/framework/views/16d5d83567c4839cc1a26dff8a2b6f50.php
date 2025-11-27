<?php $__env->startSection('title', 'Masaya Trip - Dining'); ?>
<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .custom-font-h1 {
            font-weight: 500;
            font-size: 16px;
            color: #000000;
        }

        .custom-font-h2 {
            font-weight: 500;
            font-size: 14px;
            color: #000000;
        }

        .custom-font-h7 {
            font-weight: 400;
            font-size: 12px;
        }

        .headerBg {
            position: relative;
            /* background-image: url(<?php echo e(asset('images/header/header1.png')); ?>); */
            background-color: white
            /* background-repeat: no-repeat; */
            background-position: center;
            background-size: cover;
            min-height: 20rem;
            /* min-height: 20rem; */

        }

        .headerBg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* background-color: rgba(0, 0, 0, 0.3); */
            z-index: 1;
        }



        /* Hide the scrollbar by default */
        .filter_section {
            max-height: 300px;
            overflow: hidden; /* Hide the scrollbar */
        }

        /* Show scrollbar on hover */
        .filter_section:hover {
            overflow-y: auto; /* Enable vertical scrolling when hovered */
        }

        /* Targeting the scrollbar track */
        .filter_section::-webkit-scrollbar {
            width: 8px; /* Width of the scrollbar */
        }

        /* Styling the scrollbar thumb */
        .filter_section::-webkit-scrollbar-thumb {
            background-color: rgba(246, 20, 205, 0.55); /* Thumb color */
            border-radius: 6px; /* Rounded corners */
        }

        /* Styling the scrollbar track */
        .filter_section::-webkit-scrollbar-track {
            background: #f1f1f1; /* Track color */
            border-radius: 6px; /* Optional: Rounded corners for the track */
        }

        /* Hover effect for the thumb */
        .filter_section::-webkit-scrollbar-thumb:hover {
            background-color: rgba(246, 20, 205, 0.71); /* Change thumb color on hover */
        }


        .search-container {
            background: rgba(255, 255, 255, 0.8);
            /* white with 30% opacity */
            backdrop-filter: blur(5px);
            /* adjust the blur amount as needed */
            z-index: 10 !important;
            border: rgba(255, 255, 255, 0.7) 1px solid;

        }

        .custom-label {

            font-weight: 500;
        }

        .custom-zIndex-11 {
            z-index: 11 !important;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .customSearch label {
            font-size: 15px;

        }

        .customSearch span {
            font-size: 15px;
        }

        .hotel-custom-dropdown {
            position: relative;
            top: 0;
        }

        .hotel-custom-select {
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            cursor: pointer;
            transition: 0.3s;
        }


        .hotel-custom-caret {
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 6px solid black;
            transition: 0.3s;
        }

        .hotel-custom-caret-rotate {
            transform: rotate(180deg);
        }

        .hotel-custom-menu {
            background: white;
            position: absolute;
            top: 4em;
            left: 50%;
            width: 100%;
            transform: translateX(-50%);
            opacity: 0;
            display: none;
            transition: 0.2s;
            z-index: 1;
        }

        .hotel-custom-menu-open {
            display: block;
            opacity: 1;

        }

        .hotel-custom-dropdown input {
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .hotel-custom-dropdown input:focus {
            border: 0px solid;
            outline: none;

        }

        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00
        }

        .card-bg-img {
            position: relative;
            width: 100%;
            height: 200px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        span.relative.z-0.inline-flex.shadow-sm.rounded-md {
            display: none;
        }

        p.text-sm.text-gray-700.leading-5 {
            display: none;
        }

        #hotel-list {
            max-height: 250px;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 999;
            padding-right: 8px;
            scrollbar-width: thin;
            scrollbar-color: #ccc transparent;
        }


        #hotel-list::-webkit-scrollbar {
            width: 8px;
        }

        #hotel-list::-webkit-scrollbar-track {
            background: transparent;
        }

        #hotel-list::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 4px;
            border: 2px solid transparent;
        }


        #hotel-list::-webkit-scrollbar-thumb:hover {
            background-color: #aaa;
        }


        .list-item {
            display: block;
        }

        .list-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        .animate__fadeIn {
            animation: fadeIn 0.3s;
        }

        .animate__fadeOut {
            animation: fadeOut 0.3s forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }

            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }

        .list-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        #hotel-list .list-item:last-child {
            border-bottom: none !important;

        }

        .wrapper {
            position: relative;
        }

        .wrapper .container {
            position: relative;
            width: 100%;
            margin-top: 30px;
        }

        input[type="range"] {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            width: 100%;
            outline: none;
            position: absolute;
            margin: auto;
            top: 0;
            bottom: 0;
            background-color: transparent;
            pointer-events: none;
        }

        /* Add consistent height to the slider track for proper alignment */
        .slider-track {
            width: 100%;
            height: 5px; /* Ensures the track has a visible height */
            position: absolute;
            margin: auto;
            top: 0;
            bottom: 0;
            left: 0;
            border-radius: 5px;
        }

        input[type="range"]::-webkit-slider-runnable-track {
            -webkit-appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        input[type="range"]::-moz-range-track {
            -moz-appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        input[type="range"]::-ms-track {
            appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        /* Style for slider thumbs */
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            height: 16px; /* Ensures the thumb is large enough to be clickable */
            width: 16px; /* Matches the thumb's width */
            background-color: #3264fe;
            cursor: pointer;
            margin-top: -5px; /* Aligns the thumb vertically with the track */
            margin-left: -24px; /* Aligns the thumb vertically with the track */
            pointer-events: auto;
            border-radius: 50%;
        }

        input[type="range"]::-moz-range-thumb {
            -webkit-appearance: none;
            height: 16px; /* Same height as the Webkit thumb */
            width: 16px; /* Same width as the Webkit thumb */
            cursor: pointer;
            margin-left: -30px;
            border-radius: 50%;
            background-color: #3264fe;
            pointer-events: auto;
        }

        input[type="range"]::-ms-thumb {
            appearance: none;
            height: 16px; /* Matches the thumb size for consistency */
            width: 16px;
            cursor: pointer;
            border-radius: 50%;
            background-color: #3264fe;
            pointer-events: auto;
        }

        /* Active state styling for thumb */
        input[type="range"]:active::-webkit-slider-thumb {
            background-color: #ffffff;
            border: 3px solid #3264fe; /* Adds a border for better feedback on drag */
        }

        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.6); /* Semi-transparent overlay */
            z-index: 9999; /* Ensures the loader is on top */
            display: flex;
            justify-content: center;
            align-items: center;
            pointer-events: none; /* Prevent blocking interactions with page elements */
            display: none; /* Initially hide the loader */
        }

        #loader.show {
            display: flex; /* Show loader when class "show" is added */
        }

        #status-page {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3; /* Light gray border */
            border-top: 5px solid #3498db; /* Blue spinner color */
            border-radius: 50%; /* Circular shape */
            animation: spin 1s linear infinite; /* Infinite rotation animation */
        }

        .occupancy-btn {
            font-size: 15px;
            font-weight: 300;
            background-color: #fff;
            border: 1px solid #f1f1f1;
            border-radius: 10px;
            padding: 12px 20px;
            color: #777;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
    </style>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-dining'); ?>
    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo e(env('GOOGLE_MAPS_API_KEY')); ?>&libraries=places"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div id="dining-app">
        <dining
            :translations="<?php echo e(json_encode([
                'popular' => __('messages.popular'),
                'loading' => __('messages.loading'),
                'searching_restaurants_please_wait' => __('messages.searching_restaurants_please_wait'),
                'no_restaurant_match' => __('messages.no_restaurant_match'),
                'reservations' => __('messages.reservations'),
                'received_ratings_from_guests' => __('messages.received_ratings_from_guests'),
                'no_reviews_yet' => __('messages.no_reviews_yet'),
                'select_location' => __('messages.select_location'),
                'your_location' => __('messages.your_location'),
                'search_restaurants_at' => __('messages.search_restaurants_at'),
                'search' => __('messages.search'),
                'popular_restaurants_near_you' => __('messages.popular_restaurants_near_you'),
                'no_restaurants_match' => __('messages.no_restaurants_match'),

                // City translations
                'singapore' => __('messages.singapore'),
                'hong_kong' => __('messages.hong_kong'),
                'kuala_lumpur' => __('messages.kuala_lumpur'),
                'bangkok' => __('messages.bangkok'),
                'manila' => __('messages.manila'),
                'cebu' => __('messages.cebu'),
                'davao' => __('messages.davao'),
                'baguio' => __('messages.baguio'),
                'pattaya' => __('messages.pattaya'),
            ])); ?>"
        />
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customPageJS'); ?>
     <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/js/app.js'], 'build-dining'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('masayapoints::layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dining/resources/views/client/index.blade.php ENDPATH**/ ?>