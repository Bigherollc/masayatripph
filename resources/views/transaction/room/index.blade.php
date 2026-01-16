@extends('layout')

@section('title', 'Transactions')

@section('customPageCSS')

    <!-- DataTables -->
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    {{-- <!-- <link href={{asset('plugins/datatables/buttons.dataTables.min.css')}} rel="stylesheet" type="text/css" /> --> --}}
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

    {{-- Selectize Email Tags Plugin --}}
    <link href={{ asset('plugins/selectize/css/selectize.default.css') }} rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />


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

        .short-select {
            width: 200px;
        }

        .disabled-link {
            pointer-events: none !important;
            cursor: default !important;
            opacity: .5;
        }
    </style>

@endsection
@php
    $status = [
        'Confirmed' => 'success',
        'Cancelled' => 'danger',
        'Added to Cart' => 'warning',
        'Paid' => 'success',
        'Forfeited' => 'danger',
        'Forfeited' => 'secondary',
        'Used' => 'dark',
        'Checkout / Unpaid' => 'warning',
        'Added to Cart / Unpaid' => 'light',
        'Masaya Point Earned' => 'light',
        'Cancelled By Masaya Team' => 'danger',
    ];
@endphp
@section('content')
    {{-- @include('transaction.room.create') --}}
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
                                    <li class="breadcrumb-item active"><a href="javascript:void(0);">Transactions</a>
                                    </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Transactions</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="header-title mt-0">Filter Transactions</h4>
                                <small class="mt-3">Please click filter button to view results.</small>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="/transaction/room">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group">
                                                <label for="filterBy">Filter By</label>
                                                <select name="filterBy" id="filterBy" class="form-control">
                                                    <option value="" hidden>Select Filter</option>
                                                    <option value="all"
                                                        @if (Request::get('filterBy') == 'all') {{ 'selected' }} @endif>All
                                                    </option>
                                                    <option value="bookingDate"
                                                        @if (Request::get('filterBy') == 'bookingDate') {{ 'selected' }} @endif>Booking
                                                        Date
                                                    </option>
                                                    <option value="stayDate"
                                                        @if (Request::get('filterBy') == 'stayDate') {{ 'selected' }} @endif>Stay
                                                        Date
                                                    </option>
                                                    <option value="cancelationDate"
                                                        @if (Request::get('filterBy') == 'cancelationDate') {{ 'selected' }} @endif>
                                                        Cancelation Date
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group w-100">
                                                <label for="dates">Select Date</label>
                                                <input type="text" name="dates" id="dates" class="form-control"
                                                    value="{{ $dateRange }}">
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group w-100">
                                                <label for="paymentStatus">Payment Status</label>
                                                <select name="paymentStatus" id="paymentStatus" class="form-control">
                                                    <option value="">All</option>
                                                    <option @if (Request::get('paymentStatus') == '2') selected @endif
                                                        value="2">Unpaid
                                                    </option>
                                                    <option @if (Request::get('paymentStatus') == '3') selected @endif
                                                        value="3">Paid
                                                    </option>
                                                    <option @if (Request::get('paymentStatus') == '4') selected @endif
                                                        value="4">Cancelled
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <button type="submit" class="btn btn-primary mt-4" style="width: 100%">
                                                Filter
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5>List of Room Transactions</h5>
                                @if (Auth::user()->hasRole(['Super Admin', 'Admin']))
                                    <small>Below are the list of transactions for all hotels.</small>
                                @else
                                    <small>Below are the list of transactions
                                        {{-- under {{ Auth::user()->hotelDetails()->hotel->hotelName }}.</small> --}}
                                @endif
                            </div>

                            <div class="card-body">

                                {{-- RESPONSE MESSAGE STARTS HERE --}}
                                @if (session('response') !== null)
                                    @if (session('response')['message'] != 'Error' && session('response')['message'] != 'DB Error')
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            {{ session('response')['message'] }}
                                        </div>
                                    @elseif(session('response')['message'] == 'DB Error')
                                        <div class="alert alert-danger" role="alert"><i data-feather="info"
                                                class="align-self-center menu-icon "></i>
                                            <span class="font-weight-bold">Can't submit, please check the following error(s)
                                                first:</span><br>
                                            <ul>
                                                @foreach (session('response')['errors'] as $error)
                                                    <li> {{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @else
                                        <div class="alert alert-danger" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i> <span
                                                class="font-weight-bold">Can't submit, please check the following error(s)
                                                first:</span><br>
                                            <ul>
                                                @foreach (session('response')['errors'] as $error)
                                                    <li> {{ $error[0] }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif

                                <div class="d-flex justify-content-end mb-3">
                                    <!-- Export Transaction Button -->
                                    <a href="/transaction/hotel/transaction-export" class="btn btn-secondary px-4">
                                        <i class="mdi mdi-export mr-2"></i>Export Transaction
                                    </a>
                                </div>
                                <div style="overflow-x: auto" class="table-responsive dash-social">
                                    <table id="hotelTable" class="table" style="width: 100%">
                                        <thead class="thead-light">
                                            <tr>
                                                {{-- <th>Transaction Date</th>
                                                <th>Guest Name</th>
                                                <th>Property Hotel</th>
                                                <th>Stay Date</th>
                                                <th>Mode of Payment</th>
                                                <th>Room Type</th>
                                                <th>Total Price</th>
                                                <th>Contract Price</th>
                                                <th>Selling Price</th>
                                                <th>Transaction Status</th>
                                                <th>Remarks for the Special Request</th>
                                                <th class="text-right">Action</th> --}}
                                                <th>Booking Date</th>
                                                <th>Booking Number</th>
                                                <th>Customer Name</th>
                                                <th>Merchant Name (Hotel)</th>
                                                <th>Room Type</th>
                                                <th>Arrival</th>
                                                <th>Departure</th>
                                                <th>Total Night</th>
                                                <th>Quantity</th>
                                                <th>Unit Price (Rate/Night)</th>
                                                <th>Currently Total Price</th>
                                                <th>Contract Price</th>
                                                <th>Currency or PTS</th>
                                                <th>Total Price</th>
                                                <th>Currently Selling Price</th>
                                                <th>Status</th>
                                                <th class="text-right">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($transactions as $transaction)
                                                <tr class="border-danger">
                                                    <td>
                                                        {{ \Carbon\Carbon::parse($transaction->created_at)->format('m/d/y') }}
                                                    </td>
                                                    <td>{{ $transaction->transactionNumber }}</td>
                                                    <td>{{ $transaction->guestName }}</td>
                                                    <td>{{ $transaction->hotelName }}</td>
                                                    <td>{{ $transaction->roomType }}</td>
                                                    <td>
                                                        {{ \Carbon\Carbon::parse($transaction->checkIn)->format('M d') }}
                                                    </td>
                                                    <td>
                                                        {{ \Carbon\Carbon::parse($transaction->checkOut)->format('M d') }}
                                                    </td>
                                                    <td>
                                                        {{ \Carbon\Carbon::parse($transaction->checkIn)->diffInDays(\Carbon\Carbon::parse($transaction->checkOut)) }}
                                                    </td>
                                                    <td>{{ $transaction->quantity }}</td>
                                                    <td>{{ $transaction->unitPrice }}</td>
                                                    <td>{{ $transaction->totalPrice }}</td>
                                                    <td>{{ $transaction->contractPrice }}</td>
                                                    <td>{{ $transaction->paymentMethod == 'Masaya Points' ? 'PTS' : $transaction->currency ?? '-' }}
                                                    </td>
                                                    <td>{{ $transaction->amountPaid }}</td>
                                                    <td>{{ $transaction->sellingPrice }}</td>
                                                    {{-- <td>
                                                        {{ $transaction->paymentMethod === 'Masaya Points' ? $transaction->totalPrice . ' pts' : number_format($transaction->totalPrice, 2) }}
                                                    </td>
                                                    <td>
                                                        {{ $transaction->paymentMethod === 'Masaya Points' ? $transaction->contractPrice . ' pts' : number_format($transaction->contractPrice, 2) }}
                                                    </td>
                                                    <td>
                                                        {{ $transaction->paymentMethod === 'Masaya Points' ? $transaction->sellingPrice . ' pts' : number_format($transaction->sellingPrice, 2) }}
                                                    </td> --}}
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $status[$transaction->status] }}">{{ $transaction->status }}</span>
                                                    </td>
                                                    <td class="text-right">
                                                        <span class="btn-group" role="group">
                                                            @if (\Carbon\Carbon::parse($transaction->created_at)->isToday())
                                                                <div class="mr-2">
                                                                    <span class="badge  badge-success">New</span>
                                                                </div>
                                                            @endif
                                                            <a href="{{ route('transaction-action.confirm', $transaction->id) }}"
                                                                class="mr-2 {{ in_array($transaction->transactionStatusId, [34, 4, 8, 1, 2]) ? 'disabled-link' : '' }}"
                                                                onclick="return confirm('Are you sure you want to confirm this transaction?')">
                                                                <i class="fas fa-check-circle text-success font-16"
                                                                    title="Confirm"></i>
                                                            </a>
                                                            <a href="/transaction/room/view/{{ \Illuminate\Support\Facades\Crypt::encryptString($transaction->id) }}"
                                                                class="mr-2">
                                                                <i class="fas fa-eye text-primary font-16"
                                                                    title="View"></i>
                                                            </a>
                                                            <a href="{{ route('transaction-action.cancel', $transaction->id) }}"
                                                                class="mr-2 {{ in_array($transaction->transactionStatusId, [4, 8, 33, 34]) ? 'disabled-link' : '' }}"
                                                                onclick="return confirm('Are you sure you want to cancel this transaction?')">
                                                                <i class="fas fa-times-circle text-danger font-16"
                                                                    title="Cancel"></i>
                                                            </a>
                                                        </span>
                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-muted">Showing {{ $transactions->firstItem() }} to
                                                {{ $transactions->lastItem() }} of {{ $transactions->total() }}
                                                results</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <label for="perPage" class="mb-0 text-muted"
                                                    style="white-space: nowrap;">Per page:</label>
                                                <select id="perPage" class="form-control form-control-sm"
                                                    style="width: auto;" onchange="changePerPage(this.value)">
                                                    <option value="5"
                                                        {{ request('perPage') == 5 ? 'selected' : '' }}>5</option>
                                                    <option value="10"
                                                        {{ request('perPage', 10) == 10 ? 'selected' : '' }}>10</option>
                                                    <option value="20"
                                                        {{ request('perPage') == 20 ? 'selected' : '' }}>20</option>
                                                    <option value="50"
                                                        {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                                                    <option value="100"
                                                        {{ request('perPage') == 100 ? 'selected' : '' }}>100</option>
                                                </select>
                                            </div>
                                            {{ $transactions->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            </div><!--end card-body-->
                        </div><!--end card-->

                        {{--                        <div class="card"> --}}
                        {{--                            <div class="card-header"> --}}
                        {{--                                <h5>List of Paid Room Transactions</h5> --}}
                        {{--                                @if (Auth::user()->isSuperAdmin()) --}}
                        {{--                                    <small>Below are the list of transactions for all hotels that can be --}}
                        {{--                                        cancelled.</small> --}}
                        {{--                                @else --}}
                        {{--                                    <small>Below are the list of transactions --}}
                        {{--                                        under {{ Auth::user()->hotelDetails()->hotel->hotelName }}.</small> --}}
                        {{--                                @endif --}}
                        {{--                            </div> --}}

                        {{--                            <div class="card-body"> --}}
                        {{--                                <div class="table-responsive dash-social"> --}}
                        {{--                                    <table id="paidHotelTable" class="table" style="width: 100%"> --}}
                        {{--                                        <thead class="thead-light"> --}}
                        {{--                                        <tr> --}}
                        {{--                                            <th>ID</th> --}}
                        {{--                                            <th>Transaction No.</th> --}}
                        {{--                                            <th>Property</th> --}}
                        {{--                                            <th>Guest Name</th> --}}
                        {{--                                            <th>Check In Date</th> --}}
                        {{--                                            <th>Check Out Date</th> --}}
                        {{--                                            <th>Rate Plan</th> --}}
                        {{--                                            <th>Room Type</th> --}}
                        {{--                                            <th>Status</th> --}}
                        {{--                                            @if (Auth::user()->userPermission[0]->transactionDelete == 1 || Auth::user()->userPermission[0]->transactionUpdate == 1) --}}
                        {{--                                                <th width="10%">Actions</th> --}}
                        {{--                                            @endif --}}
                        {{--                                        </tr> --}}
                        {{--                                        </thead> --}}

                        {{--                                        <tbody> --}}
                        {{--                                        @foreach ($transactions['transactions'] as $transaction) --}}
                        {{--                                            @php --}}
                        {{--                                                $count = count($transaction['transaction_deal'][0]['transaction_hotel_detail']); --}}
                        {{--                                            @endphp --}}
                        {{--                                            @if ($transaction['transactionStatusId'] == 3) --}}
                        {{--                                                <tr> --}}
                        {{--                                                    <td>{{ $transaction['id'] }}</td> --}}
                        {{--                                                    <td>{{ $transaction['transactionNumber'] }}</td> --}}
                        {{--                                                    <td>{{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['room_type']['hotel']['hotelName'] }}</td> --}}
                        {{--                                                    <td> --}}
                        {{--                                                        {{-- }}
                        {{--                                                            !empty($transaction['guest_information']) --}}
                        {{--                                                            ? optional($transaction['guest_information'][0])->firstName . ' ' . optional($transaction['guest_information'][0])->lastName --}}
                        {{--                                                            : 'N/A' --}}
                        {{--                                                        }} --}}
                        {{--                                                    </td>                                                    <td>{{ date('F j, Y', strtotime($transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['checkIn'])) }}</td> --}}
                        {{--                                                    <td>{{ date('F j, Y', strtotime($transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['checkOut'])) }}</td> --}}
                        {{--                                                    <td>{{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['rate_plan']['planName'] }}</td> --}}
                        {{--                                                    <td>{{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['room_type']['type'] }}</td> --}}
                        {{--                                                    <td> --}}
                        {{--                                                        @if (!empty($transaction['transaction_status'])) --}}
                        {{--                                                            {{$transaction['transaction_status']['transactionStatus']}} --}}
                        {{--                                                        @endif --}}
                        {{--                                                    </td> --}}

                        {{--                                                    @if (Auth::user()->userPermission[0]->transactionDelete == 1 || Auth::user()->userPermission[0]->transactionUpdate == 1) --}}
                        {{--                                                        <td> --}}
                        {{--                                                            @if (Auth::user()->userPermission[0]->transactionUpdate == 1) --}}
                        {{--                                                                <div class="btn-group" role="group"> --}}
                        {{--                                                                    <a href="#" data-toggle="modal" --}}
                        {{--                                                                       data-target="#cancelModal{{ $transaction['id'] }}" --}}
                        {{--                                                                       type="button" class="mr-2"><i --}}
                        {{--                                                                                class="fas fa-times-circle text-danger font-16" --}}
                        {{--                                                                                title="Cancel"></i></a> --}}
                        {{--                                                                </div> --}}
                        {{--                                                            @endif --}}
                        {{--                                                        </td> --}}
                        {{--                                                    @endif --}}
                        {{--                                                </tr><!--end tr--> --}}

                        @if (isset($transaction))
                            @include('modals.cancel', [
                                'id' => $transaction['id'],
                                'name' => $transaction['transactionNumber'],
                                'type' => 'Transaction',
                                'action' => '/transaction/room/cancel/' . Crypt::encryptString($transaction['id']),
                            ])
                        @endif
                        {{--                                            @endif --}}
                        {{--                                        @endforeach --}}
                        {{--                                        </tbody> --}}
                        {{--                                    </table> --}}
                        {{--                                </div> --}}
                        {{--                            </div><!--end card-body--> --}}
                        {{--                        </div><!--end card--> --}}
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

    {{-- Selectize Email Tags Plugin --}}
    <script src={{ asset('plugins/selectize/js/standalone/selectize.min.js') }}></script>
    {{-- Datatable Script --}}
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                }
            });

            var table = $('#hotelTable').DataTable({
                dom: 'Brt',
                buttons: ['csv', 'excel', 'pdf'],
                paging: false,
                searching: false,
                info: false
            });
        });

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                }
            });

            var table = $('#paidHotelTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']

            });
        });

        $('#hotelId').on('change', function() {
            var id = $(this).val()
            $.ajax({
                type: 'GET',
                url: '/transaction/getRooms/' + id,
                success: function(data) {
                    console.log(data[0])
                    $('.room-dropdown').show()
                    var str = '';
                    for (var room of data) {
                        str += '<option value=' + room['id'] + '>' + room['room_type']['type'] + ' - ' +
                            room['date'] + '</option>'
                    }
                    $('#roomId').append(str)
                }
            });
        })
        $('input[name="dates"]').daterangepicker();

        // $('#filterBy').on('change', function () {
        //     var value = $(this).val();
        //     if (value == 'all' || value == '') {
        //         $('#dates').attr('disabled', false);
        //     } else {
        //         $('#dates').attr('disabled', false);
        //     }
        // });

        function changePerPage(value) {
            const url = new URL(window.location.href);
            url.searchParams.set('perPage', value);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }
    </script>
@endsection
