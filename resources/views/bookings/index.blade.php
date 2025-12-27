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
                                    <li class="breadcrumb-item">
                                        @if ($hotel)
                                            <a href="/hotel">{{ $hotel['hotelName'] }}</a>
                                        @else
                                            <a href="javascript:void(0);">All Hotels</a>
                                        @endif
                                    </li>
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
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span
                                class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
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
                            @if (request('status') == 'today' || request('status') == null)
                                <div class="card-header">
                                    <h5>Arriving Today</h5>
                                    <small>Below are the list of bookings expected today for
                                        {{ $hotel ? $hotel['hotelName'] : 'all hotels' }}.</small>
                                </div>
                            @elseif(request('status') == 'future')
                                <div class="card-header">
                                    <h5>Future Bookings</h5>
                                    <small>Below are the list of future bookings for
                                        {{ $hotel ? $hotel['hotelName'] : 'all hotels' }}.</small>
                                </div>
                            @elseif(request('status') == 'past')
                                <div class="card-header">
                                    <h5>Past Bookings</h5>
                                    <small>Below are the list of pst bookings for
                                        {{ $hotel ? $hotel['hotelName'] : 'all hotels' }}.</small>
                                </div>
                            @endif

                            @php
                                $action = $hotel ? \Illuminate\Support\Facades\Crypt::encryptString($hotel['id']) : '';
                            @endphp

                            <div class="card-body">
                                <div class=" d-flex">
                                    <form method="get" action="/hotel/bookings/{{ $action }}"
                                        class="form-group d-flex mr-2">
                                        <input type="hidden" name="status" value="all">
                                        <button type="submit"
                                            class="btn  {{ request('status') == 'all' || request('status') == null ? 'btn-primary' : 'btn-outline-primary' }} ml-2">All</button>
                                    </form>
                                    <form method="get" action="/hotel/bookings/{{ $action }}"
                                        class="form-group d-flex mr-2">
                                        <input type="hidden" name="status" value="today">
                                        <button type="submit"
                                            class="btn  {{ request('status') == 'today' ? 'btn-primary' : 'btn-outline-primary' }} ml-2">Arriving
                                            Today</button>
                                    </form>
                                    <form method="get" action="/hotel/bookings/{{ $action }}"
                                        class="form-group d-flex mr-2">
                                        <input type="hidden" name="status" value="future">
                                        <button type="submit"
                                            class="btn  {{ request('status') == 'future' ? 'btn-primary' : 'btn-outline-primary' }}  ml-2">Future
                                            Booking</button>
                                    </form>
                                    <form method="get" action="/hotel/bookings/{{ $action }}"
                                        class="form-group d-flex mr-2">
                                        <input type="hidden" name="status" value="past">
                                        <button type="submit"
                                            class="btn {{ request('status') == 'past' ? 'btn-primary' : 'btn-outline-primary' }} ml-2">Past
                                            Booking</button>
                                    </form>
                                </div>
                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Transaction No.</th>
                                                @if (!$hotel)
                                                    <th>Hotel</th>
                                                @endif
                                                <th>Guest Name</th>
                                                <th>Room</th>
                                                <th>Booked For</th>
                                                <th>Rate Plan</th>
                                                <th width="10%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (count($bookings))
                                                @foreach ($bookings as $booking)
                                                    <tr>
                                                        <td>{{ $booking->transactionNumber }}</td>
                                                        @if (!$hotel)
                                                            <td>{{ $booking->hotelName }}</td>
                                                        @endif
                                                        <td>{{ $booking->guestName }}</td>
                                                        <td>{{ $booking->roomType }}, {{ $booking->bedConfiguration }}
                                                        </td>
                                                        <td>{{ \Carbon\Carbon::parse($booking->checkIn)->format('M d, Y') }}
                                                            to
                                                            {{ \Carbon\Carbon::parse($booking->checkOut)->format('M d, Y') }}
                                                        </td>
                                                        <td>{{ $booking->roomPlanName }}</td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="/transaction/room/view/{{ \Illuminate\Support\Facades\Crypt::encryptString($booking->id) }}"
                                                                    class="mr-2"><i class="fas fa-edit text-info font-16"
                                                                        title="Edit Details"></i></a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @include('modals.updateBooking', [
                                                        'id' => $booking->id,
                                                    ])
                                                    @include('modals.cancel', [
                                                        'id' => $booking->id,
                                                        'name' => $booking->transactionNumber,
                                                        'type' => 'Transaction',
                                                        'action' =>
                                                            '/transaction/room/cancel/' .
                                                            Crypt::encryptString($booking->id),
                                                    ])
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="99" class="pt-2 pb-2 text-center">No data</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                    <div>
                                        {{ $bookings->links() }}
                                    </div>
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
        $(document).ready(function() {
            var table = $('#hotelTable, #futureTable, #pastTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });
        })
    </script>
@endsection
