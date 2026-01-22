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
    {{-- @include('transaction.travelPackage.create') --}}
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
                                    <li class="breadcrumb-item active"><a href="javascript:void(0);">Transactions</a></li>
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
                                <h4>Filter By Month</h4>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="/transaction/travelPackage">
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
                                                    <option value="tour"
                                                        @if (Request::get('filterBy') == 'tour') {{ 'selected' }} @endif>Tour
                                                        Date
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
                                                <label for="paymentStatus">Filter By</label>
                                                <select name="paymentStatus" id="paymentStatus" class="form-control">
                                                    <option value="">All</option>
                                                    <option @if (\Illuminate\Support\Facades\Request::get('paymentStatus')) selected @endif
                                                        value="2">Unpaid
                                                    </option>
                                                    <option value="3">Paid</option>
                                                    <option value="4">Cancelled</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-2">
                                            <button type="submit" class="btn btn-primary mt-4"
                                                style="width: 100%">Filter</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="header-title mt-0">List of Travel Package Transactions</h4>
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
                                        <div class="alert alert-danger" role="alert">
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
                                {{-- ENDS HERE --}}

                                {{-- <div class="float-right">
                                    <a href="#" class="btn btn-primary px-4 mt-0 mb-3" data-toggle="modal" data-target="#addHotelModal"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Transaction</a>
                                </div> --}}

                                <div class="d-flex justify-content-end mb-3">
                                    <!-- Export Transaction Button -->
                                    <a href="/transaction/travelPackage/transaction-export" class="btn btn-secondary px-4">
                                        <i class="mdi mdi-export mr-2"></i>Export Transaction
                                    </a>
                                </div>
                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                {{-- <th>ID</th> --}}
                                                <th>BOOKING DATE</th>
                                                <th>BOOKING NUMBER</th>
                                                <th>CUSTOMER NAME </th>
                                                <th>MERCHANT NAME</th>
                                                <th>PRODUCT DESCRIPTION</th>
                                                <th>DESIRED DATE</th>
                                                <th>QUANTITY</th>
                                                <th>UNIT PRICE </th>
                                                <th>CURRENCY OR PTS </th>
                                                <th>TOTAL PRICE</th>
                                                <th>Status</th>
                                                @if (Auth::user()->hasPermissionTo('tour transactions update'))
                                                    <th width="10%">Actions</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($transactions as $transaction)
                                                <tr>
                                                    {{-- <td>{{ $transaction['id'] }}</td> --}}
                                                    <td>{{ $transaction['order_date'] != null ? date('M j, Y', strtotime($transaction['order_date'])) : date('M j, Y', strtotime($transaction['created_at'])) }}
                                                    </td>
                                                    <td>{{ $transaction['transactionNumber'] }}</td>
                                                    <td>{{ $transaction['guest_name'] ?? '-' }}</td>
                                                    <td>{{ $transaction['merchant_name'] }}</td>
                                                    <td>{{ $transaction['voucher_name'] }}</td>
                                                    <td>{{ $transaction['desired_date'] != null ? date('M d, Y', strtotime($transaction['desired_date'])) : '--' }}
                                                    </td>
                                                    <td>{{ $transaction['quantity'] }}</td>
                                                    <td>{{ number_format($transaction['unitPrice'], 2) ?? '' }}
                                                    </td>
                                                    <td>{{ $transaction['payment_method'] === 'Masaya Points' ? 'PTS' : $transaction['currency'] ?? 'N/A' }}
                                                    </td>
                                                    <td>{{ number_format($transaction['amount_paid'], 2) }}
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $status[$transaction['status']] }}">{{ $transaction['status'] }}</span>
                                                    </td>
                                                    @if (Auth::user()->hasPermissionTo('tour transactions update'))
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="/transaction/travelPackage/edit/{{ Crypt::encryptString($transaction['id']) }}"
                                                                    type="button" class="mr-2"><i
                                                                        class="fas fa-edit text-primary font-16"
                                                                        title="Edit"></i></a>
                                                            </div>
                                                            {{-- <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#deleteModal{{ $transaction['id'] }}" ype="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete"></i></a>
                                                        </div> --}}
                                                        </td>
                                                    @endif
                                                </tr><!--end tr-->

                                                @include('modals.delete', [
                                                    'id' => $transaction['id'],
                                                    'name' => $transaction['transactionNumber'],
                                                    'type' => 'Transaction',
                                                    'action' =>
                                                        '/transaction/travelPackage/delete/' .
                                                        Crypt::encryptString($transaction['id']),
                                                ])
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
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    {{-- Daterange picker --}}
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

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
        $('input[name="dates"]').daterangepicker();

        function changePerPage(value) {
            const url = new URL(window.location.href);
            url.searchParams.set('perPage', value);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }
    </script>
@endsection
