@extends('layout')

@section('title', 'Hotel - Room')

@section('customPageCSS')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('content')
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item"><a href="/hotel"></a>{{ $hotel['hotelName'] }}</li>
                                    <li class="breadcrumb-item active current-tab">Room Rates</li>
                                </ol>
                            </div>
                            <h4 class="page-title current-tab">Room Rates</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            {{-- <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-discount-tab" data-bs-toggle="pill" data-bs-target="#pills-discount" type="button" role="tab" aria-controls="pills-discount" aria-selected="true">Discount Rate Plans</button>
                            </li> --}}
                            {{-- <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-roomType-tab" data-bs-toggle="pill" data-bs-target="#pills-roomType" type="button" role="tab" aria-controls="pills-roomType" aria-selected="false">Room Type</button>
                            </li> --}}
                            <li class="nav-item" role="presentation">
                              <button class="nav-link active show" id="pills-rates-tab" data-bs-toggle="pill" data-bs-target="#pills-rates" type="button" role="tab" aria-controls="pills-rates" aria-selected="false">Room Rates</button>
                            </li>
                            @if (Auth::user()->isSuperAdmin())
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-masaya-tab" data-bs-toggle="pill" data-bs-target="#pills-masaya" type="button" role="tab" aria-controls="pills-masaya" aria-selected="false">Masaya Points</button>
                            </li>
                            @endif
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-availability-tab" data-bs-toggle="pill" data-bs-target="#pills-availability" type="button" role="tab" aria-controls="pills-availability" aria-selected="false">Room Availability</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-close-tab" data-bs-toggle="pill" data-bs-target="#pills-close" type="button" role="tab" aria-controls="pills-close" aria-selected="false">Closed Out</button>
                            </li>
                          </ul>
                          <div class="tab-content" id="pills-tabContent">
                                {{-- <div class="tab-pane fade" id="pills-discount" role="tabpanel" aria-labelledby="pills-discount-tab">
                                    @include('roomDetails.discountRates')
                                </div> --}}
                                {{-- <div class="tab-pane fade" id="pills-roomType" role="tabpanel" aria-labelledby="pills-roomType-tab">
                                    @include('roomDetails.roomType')
                                </div> --}}
                                <div class="tab-pane fade show active" id="pills-rates" role="tabpanel" aria-labelledby="pills-rates-tab">
{{--                                    @include('roomDetails.rates')--}}
                                    <livewire:room::room-rate :hotelId="$hotel['id']"/>
                                </div>
                                <div class="tab-pane fade" id="pills-masaya" role="tabpanel" aria-labelledby="pills-masaya-tab">
                                    @include('roomDetails.masaya')
                                </div>
                                <div class="tab-pane fade" id="pills-availability" role="tabpanel" aria-labelledby="pills-availability-tab">
                                    @include('roomDetails.availability')
                                </div>
                                <div class="tab-pane fade" id="pills-close" role="tabpanel" aria-labelledby="pills-close-tab">
                                    @include('roomDetails.closedOut')
                                </div>
                            </div>
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    {{-- Required datatable js --}}
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>

        $(document).ready(function () {
            var date = $('input[name="rateDate"]').val().toString().split(',')

            var dates = date[0]+' - '+date[1];
            $('input[name="rateDate"]').val(dates)
        });

        $('input[name="rateDate"]').daterangepicker();
        $('input[name="rateDate"]').on('change', function () {
            Livewire.dispatch('changeDateRange', [$('input[name="rateDate"]').val()]);
        });

    </script>
@endsection
