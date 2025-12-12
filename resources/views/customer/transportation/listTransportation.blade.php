@extends('customer.components.layout')

@section('title', 'Masaya Trip - Transportation Booking')

@section('customPageCSS')
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#F52AB6", 
                        secondary: "#FFD4F0",
                        "primary-dark": "#D01E96",
                        "background-light": "#F9FAFB",
                        "background-dark": "#111827",
                        "surface-light": "#FFFFFF",
                        "surface-dark": "#1F2937",
                        "text-light": "#1F2937",
                        "text-dark": "#F3F4F6",
                    },
                    borderRadius: {
                        DEFAULT: "0.5rem",
                    },
                },
            },
        };
    </script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet"/>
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

         /* Hide the scrollbar by default */
        .filter_section {
            max-height: 300px;
            overflow: hidden; 
        }
        
        /* Show scrollbar on hover */
        .filter_section:hover {
            overflow-y: auto; 
        }
        
        /* Custom Scrollbar Styles */
        .filter_section::-webkit-scrollbar { width: 8px; }
        .filter_section::-webkit-scrollbar-thumb { background-color: rgba(246, 20, 205, 0.55); border-radius: 6px; }
        .filter_section::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 6px; }
        .filter_section::-webkit-scrollbar-thumb:hover { background-color: rgba(246, 20, 205, 0.71); }

        .transportation-page {
            /* Inherit global font */
        }
        
        .animate-fade-in-up {
            animation: fade-in-up 0.8s ease-out forwards;
        }
        .animate-bounce-slow {
             animation: bounce 3s infinite;
        }
        @keyframes fade-in-up {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(-5%); animation-timing-function: cubic-bezier(0.8, 0, 1, 1); }
            50% { transform: translateY(0); animation-timing-function: cubic-bezier(0, 0, 0.2, 1); }
        }
    </style>
@endsection

@section('content')
<div class="transportation-page bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark transition-colors duration-300">
    <main class="relative mb-5">
        <div class="absolute top-0 left-0 w-full h-[500px] z-0">
            <img alt="Scenic road trip landscape" class="w-full h-full object-cover brightness-75" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXC70xTQx44alxvG6HFgWhRTvkAYPO5TA7C7UfYptWQmPqGQfVCHpmHiz5157WPSOEb9YLy90TomaxdEfsRDftGzRU-MowcL7SgUP4oMMBB3Mr5q1mhGuzS9Z_i0_xyC62JCuMCJkiFowUhDu6b5PgydptDkv97YsRlSGL1QpxDinuyvW3VOzWGv60nQb9_HsgQMiKQFvP2oItLNdKo1xDnACnakTu8AzKAsQ-JJdASLlChsKXabNj8OZtlUZf6odjwTwjXLId18fs"/>
            <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-transparent to-background-light dark:to-background-dark"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 flex flex-col items-center">
            <div class="text-center mb-8 animate-fade-in-up">
                <span class="text-white text-lg font-medium tracking-wide drop-shadow-md">Masaya trip</span>
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mt-2 drop-shadow-lg leading-tight">
                    Ride with comfort.
                </h1>
            </div>
            
            <div class="w-full max-w-5xl">
                <div class="flex justify-center mb-0 relative top-1 z-20">
                    <div class="bg-surface-light dark:bg-surface-dark rounded-t-xl shadow-lg inline-flex overflow-hidden">
                         <a href="{{ route('listHotel') }}" class="flex items-center px-6 py-3 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors no-underline">
                            <span class="material-icons-outlined mr-2 text-xl">hotel</span>
                            <span class="font-medium">Hotels</span>
                        </a>
                        <a href="/listTour" class="flex items-center px-6 py-3 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors no-underline">
                            <span class="material-icons-outlined mr-2 text-xl">landscape</span>
                            <span class="font-medium">Tours</span>
                        </a>
                        <button class="flex items-center px-6 py-3 text-primary border-b-2 border-primary bg-white dark:bg-gray-800">
                            <span class="material-icons-outlined mr-2 text-xl">directions_car</span>
                            <span class="font-medium">Transport</span>
                        </button>
                        <a href="/listDining" class="flex items-center px-6 py-3 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors no-underline">
                            <span class="material-icons-outlined mr-2 text-xl">restaurant</span>
                            <span class="font-medium">Dining</span>
                        </a>
                    </div>
                </div>

                <form action="{{ route('customer.transportation.list') }}" method="GET">
                    <div class="bg-surface-light dark:bg-surface-dark rounded-xl shadow-2xl p-6 md:p-8">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center mb-6">
                            <div class="md:col-span-11 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="relative group">
                                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1 ml-1">From</label>
                                    <div class="flex items-center border border-gray-200 dark:border-gray-600 rounded-lg px-4 py-3 bg-gray-50 dark:bg-gray-700 group-focus-within:ring-2 group-focus-within:ring-primary group-focus-within:border-primary transition-all">
                                        <span class="material-icons-outlined text-primary mr-3">fmd_good</span>
                                        <input class="w-full bg-transparent border-none p-0 text-text-light dark:text-text-dark focus:ring-0 placeholder-gray-400 font-medium" placeholder="City, airport, or station" type="text">
                                    </div>
                                </div>
                                <div class="relative group">
                                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1 ml-1">To</label>
                                    <div class="flex items-center border border-gray-200 dark:border-gray-600 rounded-lg px-4 py-3 bg-gray-50 dark:bg-gray-700 group-focus-within:ring-2 group-focus-within:ring-primary group-focus-within:border-primary transition-all">
                                        <span class="material-icons-outlined text-gray-400 mr-3">place</span>
                                        <input name="location" value="{{ request('location') }}" class="w-full bg-transparent border-none p-0 text-text-light dark:text-text-dark focus:ring-0 placeholder-gray-400 font-medium" placeholder="Where do you want to go?" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="md:col-span-1 flex justify-center pt-6">
                                <button type="submit" class="p-3 rounded-full bg-primary hover:bg-primary-dark text-white transition-colors shadow-lg">
                                    <span class="material-icons-outlined">search</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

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
                     <h2 class="text-2xl font-bold text-text-light dark:text-text-dark flex items-center gap-2 m-0">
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
                        <a href="{{ route('customer.transportation.show', $transportation->id) }}" class="group relative rounded-xl overflow-hidden cursor-pointer shadow-md hover:shadow-xl transition-all duration-300 block bg-white">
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

    <section class="bg-white dark:bg-gray-800 py-16 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-bold text-text-light dark:text-text-dark mb-4">Why book transport with Masaya?</h2>
                <p class="text-gray-600 dark:text-gray-400">We ensure your journey is as comfortable as your destination.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-background-light dark:bg-background-dark p-6 rounded-2xl text-center hover:shadow-lg transition-all duration-300 border border-transparent hover:border-primary/20">
                    <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4 text-red-500">
                        <span class="material-icons-outlined text-3xl">verified_user</span>
                    </div>
                    <h3 class="text-lg font-bold mb-2 text-text-light dark:text-text-dark">Reliable &amp; Safe</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">All our drivers are verified professionals with tracked vehicles for your safety.</p>
                </div>
                <div class="bg-background-light dark:bg-background-dark p-6 rounded-2xl text-center hover:shadow-lg transition-all duration-300 border border-transparent hover:border-primary/20">
                    <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center mx-auto mb-4 text-blue-500">
                        <span class="material-icons-outlined text-3xl">sell</span>
                    </div>
                    <h3 class="text-lg font-bold mb-2 text-text-light dark:text-text-dark">Best Price Guarantee</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Transparent pricing with no hidden fees. Find a cheaper price and we'll match it.</p>
                </div>
                <div class="bg-background-light dark:bg-background-dark p-6 rounded-2xl text-center hover:shadow-lg transition-all duration-300 border border-transparent hover:border-primary/20">
                    <div class="w-16 h-16 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-4 text-green-500">
                        <span class="material-icons-outlined text-3xl">support_agent</span>
                    </div>
                    <h3 class="text-lg font-bold mb-2 text-text-light dark:text-text-dark">24/7 Support</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Our customer support team is available around the clock to assist you.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('customPageJS')
{{-- Flatpickr already loaded in layout if used globally, otherwise re-add or rely on standard input --}}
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
