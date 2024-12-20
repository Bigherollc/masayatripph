<div class="card">
    <div class="card-header">
        <h5>{{ $masaya->translate('Cart') }}</h5>
    </div>
    <div class="card-body">
        <!-- top Destination starts -->
        <section class="trending pt-6 pb-0 bg-lgrey">
            <div class="container">
                <div class="row flex-row">
                    <div class="col-lg-8">
                        <div class="list-results d-flex align-items-center justify-content-between">
                            <div class="list-results-sort">
                                <p class="m-0">{{ $masaya->translate('Showing') }} 1-5 {{ $masaya->translate('of') }} 80 {{ $masaya->translate('results') }}</p>
                            </div>
                            <div class="click-menu d-flex align-items-center justify-content-between">
                                {{-- <div class="change-list f-active me-2"><a href="tour-list.html"><i class="fa fa-bars rounded"></i></a></div>
                                <div class="change-grid me-2"><a href="tour-grid.html"><i class="fa fa-th rounded"></i></a></div> --}}
                                <div class="sortby d-flex align-items-center justify-content-between ml-2">
                                    <select class="niceSelect">
                                        <option value="1" >{{ $masaya->translate('Sort By') }}</option>
                                        <option value="2">{{ $masaya->translate('Average rating') }}</option>
                                        <option value="3">{{ $masaya->translate('Price: low to high') }}</option>
                                        <option value="4">{{ $masaya->translate('Price: high to low') }}</option>
                                    </select> 
                                </div>
                            </div>
                        </div>

                        <div class="destination-list">
                            @foreach ($hotelCarts as $hotelCart)
                            @php $roomCart = $hotelCart['transaction_deal'][0]['transaction_hotel_detail'][0]['room']; @endphp
                            @if ($roomCart['date'] >= date('Y-m-d'))
                            <div class="trend-full bg-white rounded box-shadow overflow-hidden p-4 mb-4 cart-item-{{$hotelCart['id']}}">
                                <div class="row mb-2">
                                    <div class="col-md-2 cart-container">
                                        <input type="hidden" name="date" id="date{{$hotelCart['id']}}" value="{{ $roomCart['date'] }}">
                                        <input type="hidden" name="count" id="count{{$hotelCart['id']}}" value="{{$hotelCart['transaction_deal'][0]['transaction_hotel_detail'][0]['count']}}">
                                        <input type="checkbox" name="checkout[]" value="{{ $hotelCart['id'] }}" id="checkout{{$hotelCart['id']}}" class="checkout">
                                        <span class="checkmark" onclick="checkout({{$hotelCart['id']}}, {{ $roomCart['roomTypeId'] }})"></span>
                                    </div>
                                    <div class="col-md-2 offset-md-8 text-md-end">
                                        <a href="#" onclick="removeFromCart('{{Crypt::encryptString($hotelCart['id'])}}')"><small><i class="fa fa-trash"></i> {{ $masaya->translate('') }}Remove</small></a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-md-3 mt-4">
                                        <div class="trend-item2 rounded" style="height: 150px; width: 240px">
                                            <a href="/hotelRooms/details/{{Crypt::encryptString($roomCart['roomTypeId'])}}">
                                                <img src="{{ Storage::url($roomCart['room_type']['room_image'][0]['imagePath']) }}" alt="" style="height: 100%; width:100%">
                                                <div class="color-overlay"></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-md-6">
                                        <div class="trend-content position-relative text-md-start text-center">
                                            <small>{{ $roomCart['room_type']['type'] }} | {{ $roomCart['room_type']['bedConfiguration'] }}</small>
                                            <h3 class="mb-1"><a href="/hotelRooms/{{Crypt::encryptString($roomCart['hotelId'])}}">{{ $roomCart['room_type']['hotel']['hotelName'] }}</a></h3>
                                            <h6 class="theme mb-6"><i class="icon-location-pin"></i> <a href="/hotelRooms/{{Crypt::encryptString($roomCart['hotelId'])}}">{{ $roomCart['room_type']['hotel']['city'] }}</a></h6>
                                            <small class="mt-4 mb-0"><span><i class="fa fa-home"></i> {{$hotelCart['transaction_deal'][0]['transaction_hotel_detail'][0]['count']}} x room(s)</span></small><br>
                                            <small class="mt-4 mb-0"><span class="theme"><i class="fa fa-calendar"></i> {{ date('F j, Y', strtotime($roomCart['date'])) }}</span></small>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="trend-content text-md-end text-center">
                                            <div class="rating">
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                                <span class="fa fa-star checked"></span>
                                            </div>
                                            <small>4.8 Reviews</small>
                                            <div class="trend-price my-2">
                                                {{-- <span class="mb-0">From</span><br> --}}
                                                @if ($roomCart['discount_rate']==null)
                                                <h5 class="mb-0">₱{{ number_format($roomCart['sellingPrice'], 2, '.', ',') }}</h5>
                                                @else
                                                <small><strike>₱{{ number_format($roomCart['sellingPrice'], 2, '.', ',') }}</strike> <span class="theme">{{ $roomCart['discount_rate']['rate'] }}% OFF</span></small>
                                                <h5 class="mb-0">₱ {{ number_format($hotelCart['discountedPrice'], 2, '.', ',') }}</h5>
                                                @endif
                                                <small>{{ $masaya->translate('Per Night') }}</small>
                                            </div>
                                            {{-- <button type="button" class="nir-btn white" onclick="checkout({{$hotelCart['id']}})">Checkout <i class="fa fa-arrow-right"></i></button> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-4 pe-lg-4">
                        <div class="sidebar-sticky">
                            <div class="list-sidebar">
                                <form action="/cart/checkout" method="POST" id="checkoutForm">
                                    @csrf
                                    <div class="sidebar-item mb-4">
                                        <h3 class="">{{ $masaya->translate('Total Price') }}</h3>
                                        <div class="row">
                                            <div class="col-md-6">
                                                {{-- <p><span>Unit Price</span></p>
                                                <p><span>Quantity</span></p> --}}
                                                <p><span>{{ $masaya->translate('Price') }}</span></p>
                                                <p><span>{{ $masaya->translate('Discount') }}</span></p>
                                                <p><span class="theme">{{ $masaya->translate('Total Price') }}</span></p>
                                                <p><small>{{ $masaya->translate('Masaya Points') }}</small></p>
                                            </div>
                                            <div class="col-md-6" style="text-align: right">
                                                {{-- <p><span id="unitPrice"></span></p>
                                                <p><span id="quantity"></span></p> --}}
                                                <p>{{ $masaya->convert(0) }}</span></p>
                                                <p>- {{ $masaya->convert(0) }}</span></p>
                                                <p class="theme">{{ $masaya->convert(0) }}</span></p>
                                                <p><small id="masayaPoints">0</small></p>
                                            </div>
                                            <input type="hidden" name="priceVal" id="priceVal" value="0">
                                            <input type="hidden" name="discountVal" id="discountVal" value="0">
                                            <input type="hidden" name="totalPriceVal" id="totalPriceVal" value="0">
                                            <input type="hidden" name="masayaPointsVal" id="masayaPointsVal" value="0">
                                            <button type="submit" class="nir-btn white mt-4 mb-4" onclick="submitCheckout()">{{ $masaya->translate('Checkout') }} <i class="fa fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> <!-- top Destination ends -->
    </div>
</div>

<script>
    function submitCheckout()
    {
        document.getElementById('checkoutForm').submit()
    }
</script>
