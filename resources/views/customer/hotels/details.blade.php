@extends('customer.components.layout')
@section('title', 'Masaya Trip - Rooms')
@section('customPageCSS')
<style>
    .disabled{
        background-color:#eceaea 
    }
    .datepicker {
        text-align: center
    }
</style>
@endsection
@section('content')
<!-- BreadCrumb Starts -->  
<section class="breadcrumb-main pb-20 pt-14" style="background-image: url(/customer/images/bg/bg1.jpg);">
    <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url(/customer/images/shape8.png);"></div>
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center">
                <h1 class="mb-3">{{ $room['hotel']['hotelName'] }}</h1>
                <nav aria-label="breadcrumb" class="d-block">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $room['type'] }}</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="dot-overlay"></div>
</section>
<!-- BreadCrumb Ends --> 
<!-- top Destination starts -->
<section class="trending pt-6 pb-0 bg-lgrey">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="single-content">
                    <div class="single-full-title border-b mb-2 pb-2">
                        <div class="single-title">
                            <h2 class="theme mb-1">{{ $room['hotel']['hotelName'] }}</h2>
                            <h3 class="mb-1">{{ $room['type'] }}</h3>
                            <div class="rating-main d-lg-flex align-items-center text-lg-start text-center">
                                <p class="mb-0 me-2"><i class="icon-location-pin"></i> {{ $room['hotel']['city'] }}, {{ $room['hotel']['country'] }}</p>
                                <div class="rating me-2">
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                </div>
                                <span>(1,186 Reviews)</span>
                            </div>
                        </div>
                    </div>
                    <div class="description-images mb-4 overflow-hidden">
                        <div class="thumbnail-images position-relative">
                            <div class="slider-store rounded overflow-hidden">
                                @foreach ($room['room_image'] as $image)
                                <div>
                                    <img src="{{ Storage::url($image['imagePath']) }}" alt="1" style="height: 500px">
                                </div>   
                                @endforeach
                            </div>
                            <div class="slider-thumbs">
                                @foreach ($room['room_image'] as $image)
                                <div>
                                    <img src="{{ Storage::url($image['imagePath']) }}" alt="1" style="height: 100px">
                                 </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="description mb-3 offset-9" style="text-align: right">
                        @if($room['room'][0]['date'] == date('Y-m-d') && $room['room'][0]['discountRateId'] > 0)
                            @php
                                $discountedPrice = $room['room'][0]['sellingPrice'] - ($room['room'][0]['sellingPrice'] * ($room['room'][0]['discount_rate']['rate']/100));
                            @endphp
                            <p class="mb-0">For as low as</p>
                            <p class="mb-0"><strike>₱ {{ number_format($room['room'][0]['sellingPrice'], 2, '.', ',') }}</strike></p>
                            <small> {{$room['room'][0]['discount_rate']['rate']}}% OFF TODAY</small>
                            <h3 class="theme mb-0">₱ {{ number_format($discountedPrice, 2, '.', ',') }}</h3>
                        @else
                            <p class="mb-0">For as low as</p>
                            <h3 class="theme mb-0">₱ {{ number_format($room['room'][0]['sellingPrice'], 2, '.', ',') }}</h3>
                        @endif
                    </div>

                    <div class="description mb-2">
                        <h4>Description</h4>
                        <p class="mb-0">{{ $room['description'] }}</p>
                    </div>

                    <div class="tour-includes mb-4">
                        <table>
                            <tbody>
                                <tr>
                                    {{-- @if(!empty($room['room_amenity']))<td><i class="{{ $room['room_amenity'][0]['amenity']['icon'] }} pink mr-1"></i> {{ $room['room_amenity'][0]['amenity']['amenity'] }}</td> @endif --}}
                                    <td><i class="fa fa-group pink mr-1" aria-hidden="true"></i> Max People : {{ $room['maximumOccupants'] }}</td>
                                </tr>
                                <tr>
                                    <td><i class="fa fa-plane pink mr-1" aria-hidden="true"></i> 2.9km from Airport</td>
                                    <td><i class="fa fa-file-alt pink mr-1" aria-hidden="true"></i> Langauge - English, Filipino</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="description mb-2">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Address</h5>
                                    <p class="mb-0">{{ $room['hotel']['address'] }} {{ $room['hotel']['city'] }}, {{ $room['hotel']['country'] }}</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Bedroom</h5>
                                    <p class="mb-0">{{ $room['bedConfiguration'] }}</p>
                                </div>
                            </div>
                            {{-- <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Price Includes</h5>
                                    <ul>
                                        @foreach ($room['room_amenity'] as $amenity)
                                        <li class="d-block pb-1"><i class="{{ $amenity['amenity']['icon'] }} pink mr-1"></i> {{ $amenity['amenity']['amenity'] }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div> --}}
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Facilities and Amenities</h5>
                                    <ul>
                                        @foreach ($room['hotel']['hotel_facility'] as $facility)
                                        <li class="d-block pb-1"> {{ $facility['facility']['facility'] }}</li>
                                        {{-- <li class="d-block pb-1"><i class="{{ $facility['facility']['icon'] }} pink mr-1"></i> {{ $facility['facility']['facility'] }}</li> --}}
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Check In and Out Time</h5>
                                    <p class="mb-0">11 AM - 9 AM</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Contact Information</h5>
                                    <p class="mb-0">{{ $room['hotel']['email'] }}</p>
                                    <p class="mb-0">{{ $room['hotel']['contactNumber'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="single-map mb-4">
                        <h4>Map</h4>
                        <div class="map rounded overflow-hidden">
                            <div style="width: 100%">
                                <iframe class=" rounded overflow-hidden" height="400" src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=+(mangal%20bazar)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
                            </div>
                        </div>
                    </div>

                    <div class="single-review mb-4">
                        <h4>Average Reviews</h4>
                        <div class="row d-flex align-items-center">
                            <div class="col-lg-4 col-md-4">
                                <div class="review-box bg-title text-center py-4 p-2 rounded">
                                    <h2 class="mb-1 white"><span>4.8</span>/5</h2>
                                    <h4 class="white mb-1"></h4>
                                    <p class="mb-0 white font-italic">From 40 Reviews</p>
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-8">
                                <div class="review-progress">
                                    <div class="progress-item mb-1">
                                        <p class="mb-0">Cleanliness</p>
                                        <div class="progress rounded">
                                            <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width:100%">
                                                <span class="sr-only">100% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="progress-item mb-1">
                                        <p class="mb-0">Facilities</p>
                                        <div class="progress rounded">
                                            <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" style="width:80%">
                                                <span class="sr-only">80% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="progress-item mb-1">
                                        <p class="mb-0">Value for money</p>
                                        <div class="progress rounded">
                                            <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width:100%">
                                                <span class="sr-only">100% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="progress-item mb-1">
                                        <p class="mb-0">Service</p>
                                        <div class="progress rounded">
                                            <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width:100%">
                                                <span class="sr-only">100% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="progress-item">
                                        <p class="mb-0">Location</p>
                                        <div class="progress rounded">
                                            <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" style="width:80%">
                                                <span class="sr-only">80% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- blog comment list -->
                    <div class="single-comments single-box mb-4">
                        <h5 class="border-b pb-2 mb-2">Showing 16 guest comments</h5>
                        <div class="comment-box">
                            <div class="comment-image">
                                <img src="/customer/images/reviewer/1.jpg" alt="image">
                            </div>
                            <div class="comment-content rounded">
                                <h5 class="mb-1">Helena</h5>
                                <p class="comment-date">April 25, 2022 at 10:46 am</p>
                                <div class="comment-rate">
                                    <div class="rating mar-right-15">
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                    </div>
                                    <span class="comment-title">The best hotel ever</span>
                                </div>    
                                
                                <p class="comment">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                {{-- <div class="comment-like">
                                    <div class="like-title">
                                        <a href="#" class="nir-btn">Reply</a>
                                    </div>
                                    <div class="like-btn pull-right">
                                        <a href="#" class="like"><i class="fa fa-thumbs-up"></i></a>
                                        <a href="#" class="disike"><i class="fa fa-thumbs-down"></i></a>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        <div class="comment-box">
                            <div class="comment-image">
                                <img src="/customer/images/reviewer/2.jpg" alt="image">
                            </div>
                            <div class="comment-content rounded">
                                <h5 class="mb-1">Patrick</h5>
                                <p class="comment-date">April 25, 2022 at 10:46 am</p>
                                <div class="comment-rate">
                                    <div class="rating mar-right-15">
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                    </div>
                                    <span class="comment-title">Accommodating and friendly staffs</span>
                                </div> 
                                
                                <p class="comment">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                {{-- <div class="comment-like">
                                    <div class="like-title">
                                        <a href="#" class="nir-btn">Reply</a>
                                    </div>
                                    <div class="like-btn pull-right">
                                        <a href="#" class="like"><i class="fa fa-thumbs-up"></i></a>
                                        <a href="#" class="disike"><i class="fa fa-thumbs-down"></i></a>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>

                    <!-- blog review -->
                    <div class="single-add-review">
                        <h4>Write a Review</h4>
                        <form>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <input type="text" placeholder="Name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <input type="email" placeholder="Email">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group mb-2">
                                        <textarea>Comment</textarea>
                                    </div>
                                </div>
                                <div class="col-md-3 offset-md-9">
                                    <div class="form-btn">
                                        <a href="#" class="nir-btn">Submit Review</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 ps-lg-4">
                <div class="sidebar-sticky">
                    <div class="list-sidebar">
                        <div class="sidebar-item">
                            <form class="form-content rounded overflow-hidden bg-title" id="bookingForm" action="/book/{{ Crypt::encryptString($room['id']) }}" method="POST">
                                @csrf
                                <h4 class="white text-center border-b pb-2">MAKE A BOOKING</h4>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group mb-2">
                                            <span class="white pb-1">Desired Date</span>
                                            {{-- <h4 class="choosen-date white mb-0 border-0"><i class="fa fa-calendar"></i> 10 - 15 March, 2020 <small class="d-flex justify-content-between fw-normal w-100 my-2">(5 days) <a href="#" class="white text-decoration-underline">Change</a></small></h4> --}}
                                            <input type="text" name="date" id="date" required>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group mb-2">
                                            <label class="white">No. Of Rooms</label>
                                            <input type="number" name="noOfRooms" id="noOfRooms" min="1" max="9" value="1" placeholder="{{ date('Y-m-d') }}" onchange="computeTotal()" required>
                                            <small class="mb-2">Want to book more rooms? Email us <a href="">here</a>.</small>
                                        </div>
                                        
                                    </div>
                                    {{-- <div class="col-lg-6">
                                        <div class="form-group mb-2">
                                            <label class="white">No. of Adult</label>
                                            <input type="number" name="noOfAdult" id="noOfAdult" min="{{ $room['adultMin'] }}" value="{{ $room['adultMin'] }}" required>                           
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group mb-2">
                                            <label class="white">No. of Children</label>
                                            <input type="number" name="noOfChildren" id="noOfChildren" min="{{ $room['childMin'] }}" value="{{ $room['childMin'] }}" required>      
                                        </div>
                                    </div> --}}
                                    <div class="col-lg-12">
                                        <div class="form-group bg-white p-3 rounded mb-2">
                                            <ul>
                                                <li class="d-block pb-1">₱ <span id="price">{{ number_format($room['room'][0]['sellingPrice'], 2, '.', ',') }}</span> x <span id="rooms">1</span> Rooms<span class="float-end fw-bold">₱ <span id="subTotal">{{ number_format($room['room'][0]['sellingPrice'], 2, '.', ',') }}</span></span></li>
                                                @if($room['room'][0]['date'] == date('Y-m-d') && $room['room'][0]['discountRateId'] > 0)
                                                    @php
                                                        $discount = ($room['room'][0]['sellingPrice'] * ($room['room'][0]['discount_rate']['rate']/100));
                                                        $total = $discountedPrice;
                                                    @endphp
                                                <li class="d-block  pb-1">Book now &amp; Save<span class="float-end fw-bold">- ₱ <span id="discountVal">{{ number_format($discount, 2, '.', ',') }}</span></span></li>
                                                @else
                                                    @php
                                                        $total = $room['room'][0]['sellingPrice'];
                                                    @endphp
                                                @endif
                                                <input type="hidden" name="sellingPrice" id="sellingPrice">
                                                <input type="hidden" name="discount" id="discount">
                                                <li class="d-block border-t">
                                                    <div class="pt-1">
                                                        <span class="fw-bold">Total</span><span class="float-end  fw-bold">₱ <span id="total">{{ number_format($total, 2, '.', ',') }}</span></span>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group mb-0">
                                            <a href="#" class="nir-btn w-100">{{ __('messages.book_now') }}</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group mb-0">
                                            @if (Auth::user())
                                            <button type="button" class="nir-btn-black w-100" onclick="addToCart()">Add to Cart</button>
                                            @else
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="nir-btn-black w-100">Add to Cart</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- <div class="sidebar-item">
                            <div class="map-box rounded p-5 text-center">
                                <i class="fa fa-map-marker fs-1 theme d-block mb-1"></i>
                                <a href="#">Show on Map</a>
                            </div>
                            <div class="location-rating mb-2 mt-2">
                                <div class="row d-flex align-items-center">
                                    <div class="col-lg-2 col-md-2">
                                        <span class="location-box bg-theme1 white p-3 rounded">4.5</span>
                                    </div>
                                    <div class="col-lg-10 col-md-10">
                                        <p class="mb-0">Exceptional</p>
                                        <span>Location rating score</span>
                                    </div>
                                </div>
                            </div>
                            <div class="location-features">
                                <ul>
                                    <li class="mb-2"><i class="fa fa-map-marker theme me-2"></i> Better than 99% of properties in London</li>
                                    <li class="mb-2"><i class="fa fa-map-marker theme me-2"></i> Exceptional Location - Inside city center</li>
                                    <li><i class="fa fa-map-marker theme me-2"></i> Popular Neighbourhood</li>
                                </ul>
                            </div>
                        </div>

                        <div class="sidebar-item">
                            <h3>Related Destinations</h3>
                            <div class="sidebar-destination">
                                <div class="row about-slider">
                                    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                                        <div class="trend-item1">
                                            <div class="trend-image position-relative rounded">
                                                <img src="images/destination/destination17.jpg" alt="image">
                                                <div class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                                    <div class="trend-content-title">
                                                        <h5 class="mb-0"><a href="grid-leftfilter.html" class="theme1">Italy</a></h5>
                                                        <h4 class="mb-0 white">Caspian Valley</h4>
                                                    </div>
                                                    <span class="white bg-theme p-1 px-2 rounded">18 Tours</span>
                                                </div>
                                                <div class="color-overlay"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                                        <div class="trend-item1">
                                            <div class="trend-image position-relative rounded">
                                                <img src="images/destination/destination14.jpg" alt="image">
                                                <div class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                                    <div class="trend-content-title">
                                                        <h5 class="mb-0"><a href="grid-leftfilter.html" class="theme1">Tokyo</a></h5>
                                                        <h4 class="mb-0 white">Japan</h4>
                                                    </div>
                                                    <span class="white bg-theme p-1 px-2 rounded">21 Tours</span>
                                                </div>
                                                <div class="color-overlay"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- top Destination ends -->
@endsection

@section('customPageJS')

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script>
        var enabledDates = <?php echo json_encode($dates['dates']); ?>;
        $(document).ready(function() {
        $("#date").datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            startDate: enabledDates[0],
            autoclose: true,
            beforeShowDay: function(date) {
            var sdate = moment(date).format('YYYY-MM-DD');
            if ($.inArray(sdate, enabledDates) !== -1) {
                return {
                enabled: true
                }
            } else {
                return {
                enabled: false
                }
            }
            }
        });
        });

        $('#date, #noOfRooms, #noOfAdult, #noOfChildren').on('keydown', function(e){
            e.preventDefault()
        })
        $('#date').on('change', function(){
            var id = <?php echo $room['id']; ?>;
            $.ajax({
            type: 'GET',
            url: '/room/availability/'+ id,
            data: {
                date: $('#date').val()
            },
            success: function(data) {
                console.log(data['details']['availability']);
                if(data['details']['availability'] < 10)
                {
                    $('#noOfRooms').attr('max', data['details']['availability'])
                }
                $('#sellingPrice').val(data['details']['sellingPrice'])
                if(data['details']['discountRateId'] > 0)
                {
                    $('#discount').val(data['details']['discount_rate']['rate'])
                }
                else
                {
                    $('#discount').val(0)
                }
                
                computeTotal();
            }
            });
        })

        function computeTotal()
        {
            var sellingPrice = parseFloat($('#sellingPrice').val())
            var noOfRooms = parseFloat($('#noOfRooms').val())
            var discountRate = parseFloat($('#discount').val())
            if(sellingPrice > 0)
            {
                var price = noOfRooms * sellingPrice;
                var discount = price * (discountRate / 100)
                var total = price - discount;
                $('#price').html(sellingPrice)
                $('#rooms').html(noOfRooms)
                $('#discountVal').html(discount)
                $('#subTotal').html(price)
                $('#total').html(total)
                console.log(total)
            }
        }

        function addToCart()
        {
            let id = "<?php echo Crypt::encryptString($room['id']); ?>";
            $('#bookingForm').attr('action', '/cart/add/'+id)
            document.getElementById('bookingForm').submit()
        }
    </script>
@endsection