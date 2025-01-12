@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Hotel Checkout')
@section('customPageCSS')
    <style>
        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }
         .cover-image-main {
            height: 10rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .cover-image {
            height: 100%;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }
    </style>
  {{ module_vite('build-hotel', 'resources/assets/sass/app.scss') }}
@endsection
@section('content')

<section class="trending pt-4 pb-0 bg-lgrey">
  <div class="container">
      <nav aria-label="breadcrumb" class="d-block mt-4">
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="/hotels/{{ Crypt::encryptString($hotel['id']) }}">{{ $hotel['hotelName'] }}</a></li>
            <li class="breadcrumb-item"><a href="/hotels/room/{{ Crypt::encryptString($room['id']) }}">{{ $room['room_type']['type'] }}</a></li>
            <li class="breadcrumb-item active text-muted" aria-current="page"> {{ $masaya->translate('Checkout') }}</li>
        </ul>
      </nav>
      <div class="row">
          <div class="col-lg-7 mb-4" id="app-hotels">
             <checkout :hotel="{{ json_encode($hotel) }}" :transaction="{{ json_encode($transaction) }}" :total_rooms="{{ $noOfRooms }}" :total_adults="{{ $adults }}" :total_children="{{ $children }}" :room_type="{{ json_encode($room['room_type']) }}" :user_masaya_points="{{  !empty($profile['masaya_points']) ? $profile['masaya_points'][0]['masayaPoints'] : 0 }}" :masaya_points_payment="{{ $masayaPoints }}" :payment_gateways="{{ json_encode($payment_gateways) }}" />
          </div>

          <div class="col-lg-5 mb-4 ps-ld-4">
              <div class="sidebar-sticky">
                  <div class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4">
                      <h4>Your Booking Details</h4>
                      <div class="trend-full border-b pb-2 mb-2">
                          <div class="row">
                              <div class="col-lg-5 col-md-4">
                                <div id="hotelroomCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                                  <div class="carousel-inner">
                                      @for ($x = 0; $x < count($room['room_type']['room_image']); $x++)
                                          <div class="carousel-item @if ($x == 0) {{ 'active' }} @endif">
                                              <div class="cover-image-main" style="background-image: url('{{ Storage::url($room['room_type']['room_image'][$x]['imagePath']) }}');"></div>
                                          </div>
                                      @endfor
                                  </div>
                                  <button class="carousel-control-prev" type="button" data-bs-target="#hotelroomCarousel" data-bs-slide="prev">
                                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                      <span class="visually-hidden">Previous</span>
                                  </button>
                                  <button class="carousel-control-next" type="button" data-bs-target="#hotelroomCarousel" data-bs-slide="next">
                                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                      <span class="visually-hidden">Next</span>
                                  </button>
                              </div>
                              </div>
                              <div class="col-lg-7 col-md-8 ps-0">
                                  <div class="trend-content position-relative">
                                      <h5 class="mb-0"><a href="grid-leftfilter.html">{{ $hotel['hotelName'] }}</a></h5>
                                     
                                      <div class="rating mb-1">
                                        <span class="fa fa-star @if ($reviews['average'] >= 1) {{ 'checked' }} @endif"></span>
                                        <span class="fa fa-star @if ($reviews['average'] >= 2) {{ 'checked' }} @endif"></span>
                                        <span class="fa fa-star @if ($reviews['average'] >= 3) {{ 'checked' }} @endif"></span>
                                        <span class="fa fa-star @if ($reviews['average'] >= 4) {{ 'checked' }} @endif"></span>
                                        <span class="fa fa-star @if ($reviews['average'] >= 5) {{ 'checked' }} @endif"></span>
                                        <small>({{ $noOfReviews > 0 ? $noOfReviews . ' Reviews' : 'No Reviews Yet' }})</small>
                                      </div>
                                      <div class="d-flex align-items-center gap-2">
                                        <img src="{{ asset('images/hotelsvg/single bed.svg') }}" style="height: 14px" alt="single bed">
                                        <small class="text-dark">{{ $room['room_type']['bedConfiguration'] }}</small>
                                      </div>
                                      <div class="d-flex gap-2 text-dark">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="25">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        <small>{{ $hotel['address'] }} {{ $hotel['city'] }}, {{ $hotel['country'] }}</small>
                                    </div>
                                    <div class="d-flex gap-2 text-dark">
                                        
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="14">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                       
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <small>{{ $hotel['contactNumber'] }}</class="custom-font-h6 text-break pt-1" id="contact-number">
                                        </div>
                                    </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="trend-check border-b pb-1">
                          <div class="row">

                            
                              <div class="col-lg-6">
                                  <div class="trend-check-item bg-grey rounded p-3 mb-2 text-center">
                                      <p class="mb-0">Check In</p>
                                      <h6 class="mb-0">{{ date('D M d Y', strtotime($room['date'])) }}</h6>
                                      <small>{{ date('g:i A', strtotime($hotel['checkIn'])) }}</small>
                                  </div>
                              </div>
                              <div class="col-lg-6">
                                  <div class="trend-check-item bg-grey rounded p-3 mb-2 text-center">
                                      <p class="mb-0">Check Out</p>
                                      <h6 class="mb-0">{{ date('D M d Y', strtotime('+' . $nights . ' day' . $room['date'])) }}</h6>
                                      <small>{{ date('g:i A', strtotime($hotel['checkOut'])) }}</small>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="trend-check border-b  my-1">
                          <h6 class="mb-1">Total Length of Stay:  <span class="float-end fw-normal">{{ $nights + 1 }} {{ \Str::plural('Day', $nights + 1) }}, {{ $nights }} {{ \Str::plural('Night', $nights) }}</span></h6>
                      </div>
                      <div class="trend-check mt-1">
                          <p class="mb-0">You Selected:</p>
                          <h6 class="mb-0">{{ $room['room_type']['type'] }}  <span class="float-end fw-normal"> 
                            {{ $noOfRooms }} {{ \Str::plural('Room', $noOfRooms) }}, 
                            {{ $adults }} {{ \Str::plural('Adult', $adults) }}@if($children > 0), {{ $children }} {{ \Str::plural('Children', $children) }}@endif
                          </span> </h6>
                          {{-- <small><a href="#" class="theme text-decoration-underline">Change your selection</a></small> --}}
                      </div>

                  </div>  
                  <div class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4">
                        <h4>Your Price Summary</h4>

                        <div class="mb-1 text-dark custom-font-h2 pb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46"></path>
                            </svg>
                            You can book this using <b class="theme">{{ $masayaPoints }} Masaya
                                Points</b>.
                        
                        </div>

                      <table>
                          <tbody>
                              <tr>
                                  <td>{{ $noOfRooms }} X {{ $room['room_type']['type'] }}</td>
                                  <td class="theme2">{{ $masaya->convert($room['sellingPrice'] * $noOfRooms) }}</td>
                              </tr>
                              <tr>
                                <td>Number of Nights</td>
                                <td class="theme2">{{ $nights }}</td>
                            </tr>
                          </tbody>
                          <tfoot class="bg-title">
                              <tr>
                                  <th class="font-weight-bold white">Total</th>
                                  <th class="font-weight-bold white">{{ $masaya->convert($transaction['totalPrice']) }}</th>
                              </tr>
                          </tfoot>
                      </table>
                  </div>
                  
              </div>
          </div>
      </div>
  </div>
</section>

<div class="modal fade" id="masayaPointsConfirmation" tabindex="-1" aria-labelledby="masayaPointsConfirmationLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="masayaPointsConfirmationLabel">{{ $masaya->translate('Insufficient Masaya Points') }}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-dark">
                    {{ $masaya->translate('You don’t have enough points to complete this booking. Your current balance is') }} <b
                        class="theme">{{ !empty($profile['masaya_points']) ? $profile['masaya_points'][0]['masayaPoints'] : 0 }} Masaya {{ $masaya->translate('Points') }}</b>.
                    <br>
                    <br>
                    {{ $masaya->translate('To continue, please click the button below to buy more points in the Masaya Store, or you may choose to go back and explore other options.') }}
                </p>
            </div>
            <div class="modal-footer">
                <a href="/masayaPoints?tid={{ Crypt::encryptString($transaction['id']) }}&type=hotel" target="_blank" class="nir-btn-black">{{ $masaya->translate('Visit Masaya Store') }}</a>
            </div>
        </div>
    </div>
</div>

@endsection


@section('customPageJS')
{{ module_vite('build-hotel', 'resources/assets/js/app.js') }}
@endsection

