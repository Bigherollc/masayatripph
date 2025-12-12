@extends('customer.components.layout')

@section('title', 'Masaya Trip - Transportation Booking')

@section('customPageCSS')
    <!-- Inject Tailwind for specific utility needs but rely on Bootstrap for main layout to match Home -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#F52AB6",
                        secondary: "#FFD4F0",
                    },
                },
            },
            corePlugins: {
               preflight: false, // Disable preflight to avoid conflict with Bootstrap
            }
        };
    </script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet"/>
    <style>
        /* Copied from landingPage.blade.php to match Home Design */
        .custom-font-h5 { font-weight: 500; font-size: 16px; }
        .custom-font-h6 { font-weight: 400; font-size: 14px; }
        .custom-font-h7 { font-weight: 400; font-size: 12px; }

        .hero {
            position: relative;
            height: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-bottom: 60px;
        }

        .hero-gradient {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .hero-video {
            position: relative;
            height: 70vh;
            width: 100%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .hero-video img {
             min-width: 100%;
             min-height: 100%;
             object-fit: cover;
        }

        .hero-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: absolute;
            z-index: 5;
            max-width: 720px;
        }

        .search-container {
            z-index: 10 !important;
            margin-top: 16px;
        }

        @media (min-width: 992px) {
            .hero {
                position: relative;
                height: 70vh;
                margin-bottom: 120px;
            }
            .search-container {
                margin-top: 0;
                position: absolute;
                top: 100%;
                left: 50%;
                transform: translate(-50%, -50%);
            }
        }
        
        /* Custom Tab Styling to mimic Homepage Search Component */
        .search-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 0;
            border-bottom: none;
             position: absolute;
             top: -45px;
             left: 50%;
             transform: translateX(-50%);
             background: white;
             border-radius: 10px 10px 0 0;
             padding: 0 10px;
             box-shadow: 0 -4px 10px rgba(0,0,0,0.05);
        }
        .search-tab-item {
            padding: 10px 20px;
            color: #6c757d;
            font-weight: 500;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s;
             border-bottom: 3px solid transparent;
        }
        .search-tab-item:hover {
            color: #F52AB6; /* Theme color */
        }
        .search-tab-item.active {
            color: #F52AB6;
            border-bottom: 3px solid #F52AB6;
        }

        /* Filter Sidebar Styles (retained) */
        .filter_section { max-height: 300px; overflow: hidden; }
        .filter_section:hover { overflow-y: auto; }
        .filter_section::-webkit-scrollbar { width: 8px; }
        .filter_section::-webkit-scrollbar-thumb { background-color: rgba(246, 20, 205, 0.55); border-radius: 6px; }
        .filter_section::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 6px; }
        
        /* Custom Input Styles override */
        .customInput {
            border: 1px solid #dcdcdc !important;
            height: 56.1px !important;
        }
        
        /* Global Font Fix */
        body {
            /* Ensure we use the theme's font, not Tailwind's default */
            font-family: 'Poppins', sans-serif !important; 
        }
    </style>
@endsection

@section('content')
    <div class="hero">
        <div class="hero-video">
             <!-- Use the image from code.html or specific transport image -->
            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXC70xTQx44alxvG6HFgWhRTvkAYPO5TA7C7UfYptWQmPqGQfVCHpmHiz5157WPSOEb9YLy90TomaxdEfsRDftGzRU-MowcL7SgUP4oMMBB3Mr5q1mhGuzS9Z_i0_xyC62JCuMCJkiFowUhDu6b5PgydptDkv97YsRlSGL1QpxDinuyvW3VOzWGv60nQb9_HsgQMiKQFvP2oItLNdKo1xDnACnakTu8AzKAsQ-JJdASLlChsKXabNj8OZtlUZf6odjwTwjXLId18fs" alt="Masaya Trip Transport" />
            
            <div class="hero-gradient"></div>
            <div class="hero-content">
                <div class="text-white text-uppercase" style="letter-spacing: 2px;">Masaya trip</div>
                <div class="fs-1 fw-bold text-white text-center display-4">
                    Ride With Comfort.
                </div>
            </div>
        </div>

        {{-- Search Container --}}
        <div class="container search-container w-100">
            <!-- Tabs Positioned Above -->
             <div class="search-tabs d-none d-md-flex">
                <a href="{{ route('listHotel') }}" class="search-tab-item">
                    <span class="material-icons-outlined">hotel</span> Hotels
                </a>
                <a href="/listTour" class="search-tab-item">
                    <span class="material-icons-outlined">landscape</span> Tours
                </a>
                <a href="#" class="search-tab-item active">
                    <span class="material-icons-outlined">directions_car</span> Transport
                </a>
                <a href="/listDining" class="search-tab-item">
                    <span class="material-icons-outlined">restaurant</span> Dining
                </a>
            </div>

            <div class="bg-white p-4 shadow rounded position-relative">
                <form action="{{ route('customer.transportation.list') }}" method="GET">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-5">
                            <label class="form-label text-muted small fw-bold text-uppercase">From</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><span class="material-icons-outlined text-primary">fmd_good</span></span>
                                <input type="text" class="form-control customInput border-start-0 bg-light" placeholder="City, airport, or station">
                            </div>
                        </div>
                        <div class="col-md-5">
                             <label class="form-label text-muted small fw-bold text-uppercase">To</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><span class="material-icons-outlined text-muted">place</span></span>
                                <input name="location" value="{{ request('location') }}" type="text" class="form-control customInput border-start-0 bg-light" placeholder="Where do you want to go?">
                            </div>
                        </div>
                        <div class="col-md-2 text-center pt-4">
                            <button type="submit" class="btn btn-primary rounded-circle p-3 shadow-lg" style="background-color: #F52AB6; border-color: #F52AB6;">
                                <span class="material-icons-outlined text-white">search</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8" style="z-index: 10;">
        <div class="row">
            {{-- Filter Sidebar --}}
            <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pe-0 pe-lg-2 pt-2">
                <div class="w-100 bg-white border rounded" style="z-index: 1">
                    <div class="w-100 p-3 border-b">
                        <div class="custom-font-h1 text-start">Filter by</div>
                    </div>
                    
                    {{-- Car Type --}}
                    <div class="w-100 p-3 border-b">
                        <div class="custom-font-h2 text-start">Car Type</div>
                        <div class="mt-2 filter_section">
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" class="category-checkbox" name="car_type[]" value="sedan">
                                    <small>Economy Sedan</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" class="category-checkbox" name="car_type[]" value="suv">
                                    <small>SUV / Van</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" class="category-checkbox" name="car_type[]" value="luxury">
                                    <small>Luxury</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Seats --}}
                    <div class="w-100 p-3 border-b">
                        <div class="custom-font-h2 text-start">Seats</div>
                        <div class="mt-2 text-start">
                           <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" class="category-checkbox" name="seats[]" value="1-5">
                                    <small>1-5 Seats</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" class="category-checkbox" name="seats[]" value="6-7">
                                    <small>6-7 Seats</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" class="category-checkbox" name="seats[]" value="8+">
                                    <small>8+ Seats</small>
                                </div>
                            </div>
                        </div>
                    </div>
                     {{-- Rating --}}
                    <div class="w-100 p-3 border-b">
                        <div class="custom-font-h2 text-start">Rating</div>
                         <div class="mt-2">
                            @for ($i = 5; $i >= 1; $i--)
                                <div class="d-flex gap-2 mb-1">
                                    <input type="checkbox" name="rating[]" value="{{$i}}" class="mr-1">
                                    <div>
                                        @for ($j = 1; $j <= 5; $j++)
                                            <span class="material-icons-outlined text-sm {{ $j <= $i ? 'text-yellow-400' : 'text-gray-300' }}">star</span>
                                        @endfor
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            {{-- Results Grid --}}
             <div class="col-sm-12 col-lg-9 p-2">
                 <div class="d-flex justify-content-between align-items-center mb-4">
                     <h2 class="text-2xl font-bold flex items-center gap-2 m-0">
                        <span class="w-2 h-8 bg-primary rounded-full inline-block"></span>
                        Popular Routes
                    </h2>
                    <span class="text-gray-500 text-sm">Showing {{ $transportations->firstItem() ?? 0 }}-{{ $transportations->lastItem() ?? 0 }} of {{ $transportations->total() }} results</span>
                 </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($transportations as $transportation)
                        @php
                            $image = $transportation->voucher->voucherImage->where('isPrimary', 1)->first() ?? $transportation->voucher->voucherImage->first();
                            $imagePath = $image ? getImageResource($image->imagePath) : asset('images/no-image-available.png');
                        @endphp
                        <a href="{{ route('customer.transportation.show', $transportation->id) }}" class="group relative rounded-xl overflow-hidden cursor-pointer shadow-md hover:shadow-xl transition-all duration-300 block bg-white border no-underline text-dark" style="text-decoration: none;">
                            <div class="absolute inset-0 bg-black/30 group-hover:bg-black/20 transition-colors z-10"></div>
                            <img alt="{{ $transportation->voucher->name }}" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500" src="{{ $imagePath }}">
                            <div class="absolute bottom-0 left-0 p-4 z-20 w-full text-white">
                                <div class="flex justify-between items-end">
                                    <div class="text-start">
                                        <p class="text-xs font-medium text-gray-200 mb-1">{{ $transportation->transportationCategory->name ?? 'Transportation' }}</p>
                                        <h3 class="text-lg font-bold">
                                            {{ $transportation->startingPoint }} <span class="text-primary-300 mx-1">→</span> {{ $transportation->endPoint }}
                                        </h3>
                                    </div>
                                    <span class="bg-white/20 backdrop-blur-md px-3 py-1 rounded-full text-sm font-semibold">from {{ session('currency') ?? 'PHP' }} {{ number_format($transportation->voucher->price, 2) }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full text-center py-10">
                            <div class="bg-white p-6 rounded-lg shadow-sm">
                                <h4 class="text-xl text-gray-500">No transportation options found for your search.</h4>
                            </div>
                        </div>
                    @endforelse
                </div>
                
                <div class="mt-8 flex justify-center">
                     {{-- Pagination --}}
                     <div class="pagination-wrapper">
                         {{ $transportations->appends(request()->input())->links('pagination::bootstrap-5') }}
                     </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer CTA similar to code.html but adapted -->
    <section class="bg-white py-5">
         <div class="container text-center">
                <h2 class="mb-4 font-bold text-2xl">Why book transport with Masaya?</h2>
                <div class="row g-4">
                    <div class="col-md-4">
                         <div class="p-4 border rounded hover:shadow-lg transition-all">
                             <span class="material-icons-outlined text-5xl text-danger mb-3">verified_user</span>
                             <h4 class="font-bold">Reliable & Safe</h4>
                             <p class="text-muted">Verified professionals for your safety.</p>
                         </div>
                    </div>
                    <div class="col-md-4">
                         <div class="p-4 border rounded hover:shadow-lg transition-all">
                             <span class="material-icons-outlined text-5xl text-primary mb-3">sell</span>
                             <h4 class="font-bold">Best Price</h4>
                             <p class="text-muted">Transparent pricing with no hidden fees.</p>
                         </div>
                    </div>
                    <div class="col-md-4">
                         <div class="p-4 border rounded hover:shadow-lg transition-all">
                             <span class="material-icons-outlined text-5xl text-success mb-3">support_agent</span>
                             <h4 class="font-bold">24/7 Support</h4>
                             <p class="text-muted">We are here to help you anytime.</p>
                         </div>
                    </div>
                </div>
         </div>
    </section>
@endsection

@section('customPageJS')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr("#date", {
        mode: "range",
        minDate: "today",
        enableTime: true,
        dateFormat: "D M d, Y H:i",
        time_24hr: true,
        showMonths: window.innerWidth < 768 ? 1 : 2,
    });
</script>
@endsection
