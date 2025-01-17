@extends('customer.components.layout')

@section('title', 'Masaya Trip - Destinations')
@section('customPageCSS')
    <style>
        .custom-font-h5 {
            font-weight: 500;
            font-size: 16px;
        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        .header-content {
            max-width: 600px;
        }

        .custom-truncated {
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
        }

        .cover-image-main {
            height: 20rem;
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
    </style>
@endsection
@section('content')
    <!-- @include('customer.components.comingSoon') -->

    {{-- Remove d-none --}}
    <div class=" position-relative d-flex justify-content-center">
        <div id="list-visa-header" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="5000">
                    <div class="cover-image-main"
                        style="background-image: url('https://images.squarespace-cdn.com/content/v1/569e766e69492e9dd5373ef6/1462270073092-BDJLTMJTG5ULR05OUJMI/paris-alexander--web_25.jpg?format=1500w');">
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="5000">
                    <div class="cover-image-main"
                        style="background-image: url('https://www.thewanderinglens.com/wp-content/uploads/2018/01/header.jpg');">
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="5000">
                    <div class="cover-image-main"
                        style="background-image: url('https://images.unsplash.com/photo-1499856871958-5b9627545d1a?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxleHBsb3JlLWZlZWR8Mnx8fGVufDB8fHx8fA%3D%3D');">
                    </div>
                </div>
            </div>
        </div>
        <div class="position-absolute bottom-0 container text-white mb-3">
            <div class="fs-1 fw-bold lh-1">
                Types of Visa
            </div>
            <p class="mt-1 ">
                Your Essential Guide to International Travel and Residency.
            </p>
        </div>
    </div>
    {{-- Remove d-none --}}
    <section class="trending  pt-3 pb-5">
        <div class="container">
            <div class="row g-3">
                <div class="col-sm-6 col-md-4 col-lg-3 px-2 ">
                    <div class="trend-item rounded border box-shadow h-100">
                        <a href="">
                            <div class="trend-image position-relative">
                                <img src="{{ asset('https://images.pexels.com/photos/2260784/pexels-photo-2260784.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1') }}"
                                    style="height: 200px;" alt="image" class=" img-fluid">
                                <div class="color-overlay">
                                </div>
                            </div>
                            <div class="text-dark p-3">
                                <div class=" custom-font-h5">Tourist Visa</div>
                                <p class="mt-1 custom-truncated " style="font-size:12px;">For leisure
                                    travel, sightseeing, and holiday purposes.</p>
                            </div>

                        </a>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3 px-2 ">
                    <div class="trend-item rounded border box-shadow h-100">
                        <a href="">
                            <div class="trend-image position-relative">
                                <img src="{{ asset('https://images.pexels.com/photos/5368745/pexels-photo-5368745.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1') }}"
                                    style="height: 200px;" alt="image" class=" img-fluid">
                                <div class="color-overlay">
                                </div>
                            </div>
                            <div class="text-dark p-3">
                                <div class=" custom-font-h5">Family/Spouse Visa</div>
                                <p class="mt-1 custom-truncated " style="font-size:12px;">For joining a
                                    family member or spouse already residing in the host country.</p>
                            </div>

                        </a>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3 px-2 ">
                    <div class="trend-item rounded border box-shadow h-100">
                        <a href="">
                            <div class="trend-image position-relative">
                                <img src="{{ asset('https://images.pexels.com/photos/1381415/pexels-photo-1381415.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1') }}"
                                    style="height: 200px;" alt="image" class=" img-fluid">
                                <div class="color-overlay">
                                </div>
                            </div>
                            <div class="text-dark p-3">
                                <div class=" custom-font-h5">Business Visa</div>
                                <p class="mt-1 custom-truncated " style="font-size:12px;">For attending
                                    meetings, conferences, or conducting business activities (not for
                                    employment in the country).</p>
                            </div>

                        </a>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3 px-2 ">
                    <div class="trend-item rounded border box-shadow h-100">
                        <a href="">
                            <div class="trend-image position-relative">
                                <img src="{{ asset('https://images.pexels.com/photos/3973947/pexels-photo-3973947.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1') }}"
                                    style="height: 200px;" alt="image" class=" img-fluid">
                                <div class="color-overlay">
                                </div>
                            </div>
                            <div class="text-dark p-3">
                                <div class=" custom-font-h5">Student Visa</div>
                                <p class="mt-1 custom-truncated " style="font-size:12px;">For students
                                    enrolled in educational institutions abroad (universities, schools,
                                    language courses).</p>
                            </div>

                        </a>
                    </div>
                </div>


            </div>
        </div>
    </section>

    <script>
        document.getElementById('visa-appointment-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content'),
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Step completed! Proceeding to step ' + data.next_step);
                        // Load the next step dynamically
                    }
                });
        });
    </script>
@endsection
@section('customPageJS')

@endsection
