@extends('customer.components.layout')

@section('title', 'Masaya Trip - Voucher')
@section('customPageCSS')
    <style>
        .headerBg {
            position: relative;
            background-image: url('https://wallpaper.forfun.com/fetch/f3/f33575d66100db4c3830ca1f53b1efa5.jpeg');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;

        }

        .headerBg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .cover-image-main {
            height: 25rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .cover-image-main::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .carousel-caption {
            z-index: 1 !important;
        }

        .rating-main {
            position: relative;
            cursor: pointer;
            display: inline-block;
        }

        .tooltip-content {
            visibility: hidden;
            width: 200px;
            background-color: white;
            color: black;
            text-align: center;
            border-radius: 5px;
            font-size: 12px;
            padding: 16px;
            position: absolute;
            z-index: 1;
            text-align: start;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;

        }

        .rating-main:hover .tooltip-content {
            visibility: visible;
            opacity: 1;
        }

        .custom-truncated {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
        }
    </style>
@endsection
@section('content')
    <div id="carouselExampleAutoplaying"
        class="carousel slide w-100 carousel-fade"
        data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="cover-image-main"
                    style="background-image: url('https://images.squarespace-cdn.com/content/v1/569e766e69492e9dd5373ef6/1462270073092-BDJLTMJTG5ULR05OUJMI/paris-alexander--web_25.jpg?format=1500w');">
                </div>
                <div class="carousel-caption text-start ">

                    <div class="fs-1 fw-bold lh-1">Exclusive
                        Hotel Voucher
                    </div>
                    <p class="mt-1 ">
                        Save up to 50% on your next
                        stay!
                    </p>
                </div>
            </div>
            <div class="carousel-item">
                <div class="cover-image-main"
                    style="background-image: url('https://www.thewanderinglens.com/wp-content/uploads/2018/01/header.jpg');">
                </div>
                <div class="carousel-caption text-start ">

                    <div class="fs-1 fw-bold lh-1">Exclusive
                        Hotel Voucher
                    </div>
                    <p class="mt-1 ">
                        Save up to 50% on your next
                        stay!
                    </p>
                </div>
            </div>
            <div class="carousel-item">
                <div class="cover-image-main"
                    style="background-image: url('https://images.unsplash.com/photo-1499856871958-5b9627545d1a?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxleHBsb3JlLWZlZWR8Mnx8fGVufDB8fHx8fA%3D%3D');">
                </div>
                <div class="carousel-caption text-start ">

                    <div class="fs-1 fw-bold lh-1">Exclusive
                        Hotel Voucher
                    </div>
                    <p class="mt-1 ">
                        Save up to 50% on your next
                        stay!
                    </p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button"
            data-bs-target="#carouselExampleAutoplaying"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon"
                aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button"
            data-bs-target="#carouselExampleAutoplaying"
            data-bs-slide="next">
            <span class="carousel-control-next-icon"
                aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <section class="trending pt-1 pb-5">
        <div class="container">
            <div class="row p-2">
                <div class="col-md-4 col-lg-3  p-1">
                    <div
                        class="trend-item rounded border box-shadow">
                        <a href="">
                            <div
                                class="trend-image position-relative">
                                <img src="{{ asset('images/template/manila.jpg') }}"
                                    style="height: 200px;"
                                    alt="image"
                                    class=" img-fluid">
                                <div class="color-overlay">
                                </div>
                            </div>
                        </a>
                        <div
                            class="trend-content p-3 position-relative">
                            <small
                                class="theme text-truncate w-100">
                                Acacia Hotel Manila</small>
                            <div class=" d-flex">
                                <a class="text-truncate w-100 fs-5"
                                    style="font-weight:550;"
                                    href="">Local
                                    Deals - Up to 25% off</a>
                            </div>
                            <p class="mt-1 custom-truncated"
                                style="font-size:12px;">
                                Lorem ipsum dolor sit amet
                                consectetur adipisicing elit.
                                Labore, ipsam. Sequi quaerat
                                possimus enim sit quidem
                                necessitatibus ratione explicabo
                                ex quasi illo eum eos dolore,
                                tenetur sint, saepe debitis
                                minus.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3  p-1">
                    <div
                        class="trend-item rounded border box-shadow">
                        <a href="">
                            <div
                                class="trend-image position-relative">
                                <img src="{{ asset('images/template/manila.jpg') }}"
                                    style="height: 200px;"
                                    alt="image"
                                    class=" img-fluid">
                                <div class="color-overlay">
                                </div>
                            </div>
                        </a>
                        <div
                            class="trend-content p-3 position-relative">
                            <small
                                class="theme text-truncate w-100">
                                Brittany Hotel BGC</small>
                            <div class=" d-flex">
                                <a class="text-truncate w-100 fs-5"
                                    style="font-weight:550;"
                                    href="">
                                    Deals - Up to 40% off
                                </a>
                            </div>
                            <p class="mt-1 custom-truncated"
                                style="font-size:12px;">
                                Lorem ipsum dolor sit amet
                                consectetur adipisicing elit.
                                Labore, ipsam. Sequi quaerat
                                possimus enim sit quidem
                                necessitatibus ratione explicabo
                                ex quasi illo eum eos dolore,
                                tenetur sint, saepe debitis
                                minus.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>


@endsection
