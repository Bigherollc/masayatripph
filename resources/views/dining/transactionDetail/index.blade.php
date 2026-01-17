@extends('layout')

@section('title', 'Dining Transactions')
@section('customPageCSS')

    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dining Management</a></li>

                                    <li class="breadcrumb-item active">Dining Transactions </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Dining Transactions</h4>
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
                                <form method="GET" action="/diningTransactionDetail">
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
                                                    <option value="consumedDate"
                                                        @if (Request::get('filterBy') == 'consumedDate') {{ 'selected' }} @endif>
                                                        Consumed Date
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
                                <h5>List of Dining Transactions</h5>
                                <small>Below are the list of dining Transactions</small>
                            </div>
                            <div class="card-body">
                                <!-- Placeholder for success alert -->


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
                                <div class="d-flex justify-content-end mb-3">
                                    <!-- Export Transaction Button -->
                                    <a href="/diningTransactionDetail/export" class="btn btn-secondary px-4">
                                        <i class="mdi mdi-export mr-2"></i>Export Transaction
                                    </a>

                                    <!-- Add Dining Transaction Button -->
                                    <a href="/diningTransactionDetail/create" class="btn btn-primary px-4 ml-2">
                                        <i class="mdi mdi-plus-circle-outline mr-2"></i>Add Dining Transaction
                                    </a>
                                </div>


                                <div class="table-responsive dash-social">
                                    <table id="diningTransactionTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                {{-- <th>ID</th> --}}
                                                <th>BOOKING DATE</th>
                                                <th>BOOKING NUMBER</th>
                                                <th>CUSTOMER NAME </th>
                                                <th>MERCHANT NAME (RETAURANT)</th>
                                                <th>Voucher Name</th>
                                                <th>VALIDITY DATE</th>
                                                <th>NO OF VOUCHER OR QUANTITY </th>
                                                <th>UNIT PRICE </th>
                                                <th>CURRENCY OR PTS </th>
                                                <th>TOTAL PRICE</th>
                                                <th>REDEEMPTION DATE </th>
                                                <th>STATUS </th>
                                                <th width="10%">Actions</th>
                                            </tr>

                                        </thead>

                                        <tbody>
                                            @foreach ($transactionDiningDetails as $transactionDiningDetail)
                                                {{-- @php
                                                    if ($transactionDiningDetail['id'] == 73) {
                                                        dd($transactionDiningDetail);
                                                    }
                                                    $consumedAt = $transactionDiningDetail['consumedAt'] ?? null;
                                                    $voucher = $transactionDiningDetail['voucher'] ?? null;
                                                    $validityTo = $voucher['validity_to'] ?? null;
                                                @endphp --}}
                                                <tr>
                                                    {{-- <td>{{ $transactionDiningDetail['id'] ?? '' }}</td> --}}
                                                    <td>
                                                        @if (!empty($transactionDiningDetail['created_at']))
                                                            {{ date('M d, Y', strtotime($transactionDiningDetail['created_at'])) }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $transactionDiningDetail['transactionDeals']['transaction']['transactionNumber'] ?? 'N/A' }}
                                                    </td>
                                                    <td>
                                                        {{ ($transactionDiningDetail['transactionDeals']['transaction']['user']['firstName'] ?? 'N/A') . ' ' . ($transactionDiningDetail['transactionDeals']['transaction']['user']['lastName'] ?? 'N/A') }}
                                                    </td>
                                                    <td>{{ $transactionDiningDetail['voucher']['restaurant']['name'] ?? 'N/A' }}
                                                    </td>
                                                    <td>{{ $transactionDiningDetail['voucher']['name'] ?? 'N/A' }}</td>
                                                    <td>{{ $transactionDiningDetail['voucher']['validity_to'] ?? 'N/A' }}
                                                    </td>
                                                    <td>{{ $transactionDiningDetail['count'] ?? 'N/A' }}</td>
                                                    <td>{{ $transactionDiningDetail['voucher']['selling_price'] ?? 'N/A' }}
                                                    </td>
                                                    <td>
                                                        {{ ($transactionDiningDetail['transactionDeals']['transaction']['paymentMethod'] ?? null) === 'Masaya Points'
                                                            ? 'PTS'
                                                            : $transactionDiningDetail['transactionDeals']['transaction']['currency'] ?? '-' }}
                                                    </td>
                                                    <td>{{ $transactionDiningDetail['transactionDeals']['transaction']['amountPaid'] ?? 'N/A' }}
                                                    </td>
                                                    <td>{{ $transactionDiningDetail['consumedAt'] == '0000-00-00' ? 'Not Consumed' : $transactionDiningDetail['consumedAt'] }}
                                                    </td>
                                                    <td>
                                                        @php
                                                            $consumedAt =
                                                                $transactionDiningDetail['consumedAt'] ?? null;
                                                            $voucher = $transactionDiningDetail['voucher'] ?? null;
                                                            $validityTo = $voucher['validity_to'] ?? null;
                                                        @endphp

                                                        @if ($consumedAt && $consumedAt != '0000-00-00')
                                                            Redeemed
                                                        @elseif ($consumedAt == '0000-00-00' && $validityTo && $validityTo >= $today)
                                                            Active
                                                        @else
                                                            Cancelled
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="/diningTransactionDetail/edit/{{ Crypt::encryptString($transactionDiningDetail['id']) }}"
                                                                type="button" class="mr-2">
                                                                <i class="fas fa-edit text-primary font-16"
                                                                    title="Edit"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>

                                    </table>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-muted">Showing {{ $transactionDiningDetails->firstItem() }}
                                                to {{ $transactionDiningDetails->lastItem() }} of
                                                {{ $transactionDiningDetails->total() }} results</span>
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
                                            {{ $transactionDiningDetails->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
    <script>
        $(document).ready(function() {
            var table = $('#diningTransactionTable').DataTable({
                dom: 'Brt',
                buttons: ['csv', 'excel', 'pdf'],
                paging: false,
                searching: false,
                responsive: true,
                order: [
                    [0, 'desc']
                ],
                info: false
            });
        });


        $('input[name="dates"]').daterangepicker();

        // $('#filterBy').on('change', function () {
        //     if ($(this).val() == 'all') {
        //         $('#dates').attr('disabled', true)
        //     } else {
        //         $('#dates').attr('disabled', false)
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
