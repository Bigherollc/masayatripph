@extends('layout')

@section('title', 'Hotel - Bookings')

@section('customPageCSS')
    <!-- DataTables -->
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

    <style>
        th {
            vertical-align: middle !important;
        }

        .dt-button {
            color: #fff;
            background-color: #506ee4;
            border-color: #506ee4;
            font-weight: 400;
            text-align: center;
            vertical-align: middle;
            display: inline-block;
            padding: 0.375rem 0.75rem;
            font-size: 0.845rem;
            border-radius: 0.25rem;
            border: 1px solid transparent;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        button {
            border: none;
            background-color: transparent;
        }
    </style>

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
                                    <li class="breadcrumb-item active">Bookings</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Bookings</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                {{-- RESPONSE MESSAGE STARTS HERE --}}
                @if (session('response') !== null)
                    @if (session('response')['message'] != 'Error')
                        <div class="alert alert-success mb-5" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            {{ session('response')['message'] }}
                        </div>
                    @else
                        <div class="alert alert-danger" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                            <ul>
                                @foreach (session('response')['errors'] as $error)
                                    <li> {{ $error[0] }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif
                {{-- ENDS HERE --}}

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Arriving Today</h5>
                                <small>Below are the list of bookings expected today for {{ $hotel['hotelName'] }}.</small>
                            </div>
                            <div class="card-body">
                                {{-- <div class="float-right">
                                    <a href="/hotel/ratePlan/create/{{Crypt::encryptString($hotel['id'])}}" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Rate Plan</a>
                                </div> --}}
                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Transaction No.</th>
                                                <th>Guest Name</th>
                                                <th>Room</th>
                                                <th>Booked For</th>
                                                <th>Rate Plan</th>
                                                @if (Auth::user()->userPermission[0]->transactionUpdate == 1)
                                                <th width="10%">Actions</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @for ($x=0; $x<count($bookings);$x++)
                                            <tr>
                                                <td>{{ $bookings[$x]['transaction_deal']['transaction']['transactionNumber'] }}</td>
                                                <td>{{ !empty($bookings[$x]['transaction_deal']['transaction']['guest_information']) ? $bookings[$x]['transaction_deal']['transaction']['guest_information'][0]['firstName'] : '' }} {{ !empty($bookings[$x]['transaction_deal']['transaction']['guest_information']) ? $bookings[$x]['transaction_deal']['transaction']['guest_information'][0]['lastName'] : '' }}</td>
                                                <td>{{ $bookings[$x]['room']['room_type']['type'] }}</td>
                                                <td>{{ date('F j, Y', strtotime($dates[$x][0])) }} @if(count($dates[$x]) > 1) to {{ date('F j, Y', strtotime($dates[$x][count($dates[$x])-1])) }} @endif</td>
                                                <td>{{ !empty($bookings[$x]['room']['rate_plan']) ? $bookings[$x]['room']['rate_plan']['planName'] : '' }}</td>
                                                @if (Auth::user()->userPermission[0]->transactionUpdate == 1)
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="#" data-toggle="modal" data-target="#updateBooking{{$bookings[$x]['transaction_deal']['transaction']['id']}}" type="button" class="mr-2"><i class="fas fa-check text-primary font-16" title="Edit"></i></a>
                                                    </div>
                                                    <div class="btn-group" role="group">
                                                        <a href="#" data-toggle="modal" data-target="#cancelModal{{$bookings[$x]['transaction_deal']['transaction']['id']}}" type="button" class="mr-2"><i class="fas fa-times-circle text-danger font-16" title="Cancel"></i></a>
                                                    </div>
                                                </td>
                                                @endif
                                            </tr><!--end tr-->
                                            @include('modals.updateBooking')
                                            @include('modals.cancel', [
                                                'id' => $bookings[$x]['transaction_deal']['transaction']['id'],
                                                'name' => $bookings[$x]['transaction_deal']['transaction']['transactionNumber'],
                                                'type' => 'Transaction',
                                                'action' => '/transaction/room/cancel/' . Crypt::encryptString($bookings[$x]['transaction_deal']['transaction']['id']),
                                            ])
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div> <!--end col-->

                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Future Bookings</h5>
                                <small>Below are the list of future bookings for {{ $hotel['hotelName'] }}.</small>
                            </div>
                            <div class="card-body">
                                {{-- <div class="float-right">
                                    <a href="/hotel/ratePlan/create/{{Crypt::encryptString($hotel['id'])}}" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Rate Plan</a>
                                </div> --}}
                                <div class="table-responsive dash-social">
                                    <table id="futureTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Transaction No.</th>
                                                <th>Guest Name</th>
                                                <th>Room</th>
                                                <th>Booked For</th>
                                                <th>Rate Plan</th>
                                                <th width="10%">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @for ($x=0; $x<count($futureBookings);$x++)
                                            <tr>
                                                <td>{{ $futureBookings[$x]['transaction_deal']['transaction']['transactionNumber'] }}</td>
                                                <td>{{ !empty($futureBookings[$x]['transaction_deal']['transaction']['guest_information']) ? $futureBookings[$x]['transaction_deal']['transaction']['guest_information'][0]['firstName'] : '' }} {{ !empty($futureBookings[$x]['transaction_deal']['transaction']['guest_information']) ? $futureBookings[$x]['transaction_deal']['transaction']['guest_information'][0]['lastName'] : '' }}</td>
                                                <td>{{ $futureBookings[$x]['room']['room_type']['type'] }}</td>
                                                <td>{{ date('F j, Y', strtotime($futureDates[$x][0])) }} @if(count($futureDates[$x]) > 1) to {{ date('F j, Y', strtotime($futureDates[$x][count($futureDates[$x])-1])) }} @endif</td>
                                                <td>{{ !empty($futureBookings[$x]['room']['rate_plan']) ? $futureBookings[$x]['room']['rate_plan']['planName'] : '' }}</td>
                                                <td>{{ $futureBookings[$x]['transaction_deal']['transaction']['transaction_status']['transactionStatus'] }}  </td>
                                            </tr><!--end tr-->
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div> <!--end col-->

                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Past Bookings</h5>
                                <small>Below are the list of pst bookings for {{ $hotel['hotelName'] }}.</small>
                            </div>
                            <div class="card-body">
                                {{-- <div class="float-right">
                                    <a href="/hotel/ratePlan/create/{{Crypt::encryptString($hotel['id'])}}" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Rate Plan</a>
                                </div> --}}
                                <div class="table-responsive dash-social">
                                    <table id="pastTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Transaction No.</th>
                                                <th>Guest Name</th>
                                                <th>Room</th>
                                                <th>Booked For</th>
                                                <th>Rate Plan</th>
                                                <th width="10%">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @for ($x = 0; $x < count($pastBookings ?? []); $x++)
                                            <tr>
                                                <td>{{ optional($pastBookings[$x]['transaction_deal']['transaction'] ?? null)->transactionNumber ?? '' }}</td>
                                                <td>
                                                    {{ optional($pastBookings[$x]['transaction_deal']['transaction']['guest_information'][0] ?? null)->firstName ?? '' }}
                                                    {{ optional($pastBookings[$x]['transaction_deal']['transaction']['guest_information'][0] ?? null)->lastName ?? '' }}
                                                </td>
                                                <td>{{ optional($pastBookings[$x]['room']['room_type'] ?? null)->type ?? '' }}</td>
                                                <td>
                                                    @if (!empty($pastDates[$x] ?? []))
                                                        {{ date('F j, Y', strtotime($pastDates[$x][0] ?? '')) }}
                                                        @if(count($pastDates[$x] ?? []) > 1)
                                                            to {{ date('F j, Y', strtotime($pastDates[$x][count($pastDates[$x]) - 1] ?? '')) }}
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>{{ optional($pastBookings[$x]['room']['rate_plan'] ?? null)->planName ?? '' }}</td>
                                                <td>{{ optional($pastBookings[$x]['transaction_deal']['transaction']['transaction_status'] ?? null)->transactionStatus ?? '' }}</td>
                                            </tr>
                                        @endfor
                                        </tbody>
                                    </table>
                                </div>
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div> <!--end col-->

                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
{{-- Required datatable js --}}
<script src={{ asset('plugins/datatables/jquery.dataTables.min.js') }}></script>
<script src={{ asset('plugins/datatables/dataTables.select.min.js') }}></script>
<script src={{ asset('plugins/datatables/dataTables.bootstrap4.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.bootstrap4.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.print.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.html5.min.js') }}></script>
<script src={{ asset('plugins/datatables/dataTables.buttons.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.colVis.min.js') }}></script>
<script src={{ asset('plugins/datatables/jszip.min.js') }}></script>

{{-- Responsive Datatable --}}
<script src={{ asset('plugins/datatables/responsive.bootstrap4.min.js') }}></script>
<script>
    $(document).ready(function(){
        var table = $('#hotelTable, #futureTable, #pastTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });
        })
</script>
@endsection
